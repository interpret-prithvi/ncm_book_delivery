<?php

namespace App\Http\Controllers;

use App\Models\Fine;
use App\Models\Order;
use App\Models\Rental;
use App\Services\GoogleBooksService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    public function __construct(private GoogleBooksService $books) {}

    // ---------------------------------------------------------------
    // Dashboard
    // ---------------------------------------------------------------

    public function dashboard()
    {
        $user = Auth::user();

        $activeRentals    = Rental::where('user_id', $user->id)->whereIn('status', ['active', 'overdue'])->count();
        $overdueRentals   = Rental::where('user_id', $user->id)->where('status', 'overdue')->count();
        $outstandingFines = Fine::where('user_id', $user->id)->where('status', 'unpaid')->sum('amount');
        $totalOrders      = Order::where('user_id', $user->id)->count();

        $stats = [
            'active_rentals'    => $activeRentals,
            'outstanding_fines' => (float) $outstandingFines,
            'total_orders'      => $totalOrders,
            'has_overdue'       => $overdueRentals > 0,
            'has_unpaid_fines'  => $outstandingFines > 0,
        ];

        $recentRentals = Rental::with('book')
            ->where('user_id', $user->id)
            ->latest()
            ->take(3)
            ->get();

        $featuredBooks = $this->books->featured(8);

        return view('student.dashboard', compact('stats', 'recentRentals', 'featuredBooks'));
    }

    // ---------------------------------------------------------------
    // Books — Google Books API catalog
    // ---------------------------------------------------------------

    public function booksIndex(Request $request)
    {
        $search  = trim($request->input('search', ''));
        $page    = max(1, (int) $request->input('page', 1));
        $perPage = 20;

        $query  = $search !== '' ? $search : 'subject:fiction';
        $result = $this->books->search($query, $page, $perPage);

        if (empty($result['books'])) {
            $all = $this->books->getFallback();
            if ($search !== '') {
                $q   = strtolower($search);
                $all = array_values(array_filter($all, fn($b) =>
                    str_contains(strtolower($b['title']),  $q) ||
                    str_contains(strtolower($b['author']), $q)
                ));
            }
            $result = [
                'books'       => array_slice($all, ($page - 1) * $perPage, $perPage),
                'total'       => count($all),
                'page'        => $page,
                'per_page'    => $perPage,
                'total_pages' => max(1, (int) ceil(count($all) / $perPage)),
                'source'      => 'fallback',
            ];
        }

        $stats = [
            'has_overdue'      => Rental::where('user_id', Auth::id())->where('status', 'overdue')->exists(),
            'has_unpaid_fines' => Fine::where('user_id', Auth::id())->where('status', 'unpaid')->exists(),
        ];

        return view('student.books.index', [
            'books'      => $result['books'],
            'total'      => $result['total'],
            'page'       => $result['page'],
            'perPage'    => $result['per_page'],
            'totalPages' => $result['total_pages'],
            'search'     => $search,
            'apiSource'  => $result['source'] ?? 'api',
            'stats'      => $stats,
        ]);
    }

    public function booksShow(string $id)
    {
        $book = $this->books->getById($id)
             ?? collect($this->books->getFallback())->firstWhere('id', $id);

        abort_if(!$book, 404);

        $stats = [
            'has_overdue'      => Rental::where('user_id', Auth::id())->where('status', 'overdue')->exists(),
            'has_unpaid_fines' => Fine::where('user_id', Auth::id())->where('status', 'unpaid')->exists(),
        ];

        return view('student.books.show', compact('book', 'stats'));
    }

    // ---------------------------------------------------------------
    // Rentals
    // ---------------------------------------------------------------

    public function rentals()
    {
        $rentals = Rental::with('book')
            ->where('user_id', Auth::id())
            ->latest()
            ->get()
            ->map(fn($r) => [
                'id'          => $r->id,
                'title'       => $r->book?->title ?? 'Unknown Book',
                'authors'     => implode(', ', $r->book?->authors ?? []),
                'rented_at'   => $r->rented_at,
                'due_at'      => $r->due_at,
                'returned_at' => $r->returned_at,
                'price'       => $r->price_snapshot,
                'status'      => $r->status,
                'is_overdue'  => $r->isOverdue(),
            ]);

        return view('student.rentals', compact('rentals'));
    }

    // ---------------------------------------------------------------
    // Fines
    // ---------------------------------------------------------------

    public function fines()
    {
        $fines = Fine::where('user_id', Auth::id())
            ->with('rental.book')
            ->latest()
            ->get()
            ->map(fn($f) => [
                'id'          => $f->id,
                'reason'      => 'Overdue Rental',
                'book_title'  => $f->rental?->book?->title ?? 'Unknown',
                'amount'      => $f->amount,
                'days_overdue'=> $f->days_overdue,
                'issued_date' => $f->assessed_at?->toDateString(),
                'status'      => $f->status,
            ]);

        $totalFines = $fines->where('status', 'unpaid')->sum('amount');

        return view('student.fines', compact('fines', 'totalFines'));
    }

    // ---------------------------------------------------------------
    // Payments
    // ---------------------------------------------------------------

    public function payments()
    {
        $payments = \App\Models\Payment::where('user_id', Auth::id())
            ->latest()
            ->get()
            ->map(fn($p) => [
                'id'          => $p->id,
                'provider'    => $p->provider,
                'amount'      => $p->amount,
                'status'      => $p->status,
                'ref_id'      => $p->ref_id,
                'date'        => $p->created_at->toDateString(),
            ]);

        return view('student.payments', compact('payments'));
    }

    // ---------------------------------------------------------------
    // Cart & Checkout (stubs — wired when eSewa is implemented)
    // ---------------------------------------------------------------

    public function cart()
    {
        $cart           = session()->get('cart', []);
        $cartItems      = array_values($cart);
        $subtotal       = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $cartItems));
        $deliveryCharge = count($cartItems) > 0 ? 150 : 0; // flat until NCM integration
        $total          = $subtotal + $deliveryCharge;
        $totalItems     = array_sum(array_column($cartItems, 'quantity'));

        return view('student.cart', compact('cartItems', 'totalItems', 'subtotal', 'deliveryCharge', 'total'));
    }

    public function checkout()
    {
        return view('student.checkout', [
            'cartItems'      => [],
            'subtotal'       => 0,
            'deliveryCharge' => 0,
            'total'          => 0,
        ]);
    }

    // ---------------------------------------------------------------
    // Profile
    // ---------------------------------------------------------------

    public function profile()
    {
        return view('student.profile', ['user' => Auth::user()]);
    }

    public function profileUpdate(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'phone'   => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:500'],
        ]);

        $user->update($validated);

        return redirect()->route('student.profile')
            ->with('success', 'Profile updated successfully.');
    }

    // ---------------------------------------------------------------
    // Cart — session backed
    // ---------------------------------------------------------------

    public function cartAdd(Request $request)
    {
        $request->validate([
            'book_id'    => ['required', 'string'],
            'title'      => ['required', 'string'],
            'price'      => ['required', 'numeric', 'min:0'],
            'thumbnail'  => ['nullable', 'string'],
        ]);

        $cart = session()->get('cart', []);

        $id = $request->book_id;

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += 1;
        } else {
            $cart[$id] = [
                'book_id'   => $id,
                'title'     => $request->title,
                'price'     => (float) $request->price,
                'thumbnail' => $request->thumbnail,
                'quantity'  => 1,
            ];
        }

        session()->put('cart', $cart);

        return back()->with('success', '"' . $request->title . '" added to cart.');
    }

    public function cartRemove(Request $request)
    {
        $request->validate(['book_id' => ['required', 'string']]);

        $cart = session()->get('cart', []);
        unset($cart[$request->book_id]);
        session()->put('cart', $cart);

        return back()->with('success', 'Item removed from cart.');
    }
}
