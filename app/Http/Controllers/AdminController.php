<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Fine;
use App\Models\Order;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    // ---------------------------------------------------------------
    // Dashboard
    // ---------------------------------------------------------------

    public function dashboard()
    {
        $stats = [
            'total_books'     => Book::count(),
            'active_rentals'  => Rental::where('status', 'active')->count(),
            'overdue_rentals' => Rental::where('status', 'overdue')->count(),
            'total_orders'    => Order::count(),
            'unpaid_fines'    => Fine::where('status', 'unpaid')->count(),
        ];

        $recentRentals = Rental::with(['book', 'user'])
            ->latest()
            ->take(5)
            ->get()
            ->map(fn($r) => [
                'id'          => $r->id,
                'student'     => $r->user?->name ?? '—',
                'email'       => $r->user?->email ?? '—',
                'book'        => $r->book?->title ?? '—',
                'rented_at'   => $r->rented_at?->toDateString(),
                'due_at'      => $r->due_at?->toDateString(),
                'status'      => $r->status,
            ]);

        $recentOrders = Order::with(['user', 'items.book'])
            ->latest()
            ->take(4)
            ->get()
            ->map(fn($o) => [
                'id'          => $o->id,
                'student'     => $o->user?->name ?? '—',
                'email'       => $o->user?->email ?? '—',
                'total'       => $o->total,
                'status'      => $o->status,
                'order_date'  => $o->created_at->toDateString(),
            ]);

        return view('admin.dashboard', compact('stats', 'recentRentals', 'recentOrders'));
    }

    // ---------------------------------------------------------------
    // Books
    // ---------------------------------------------------------------

    public function booksIndex(Request $request)
    {
        $query = Book::query();

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title',   'like', "%{$search}%")
                  ->orWhere('isbn_13', 'like', "%{$search}%");
            });
        }

        $books = $query->latest()->get();

        return view('admin.books.index', compact('books'));
    }

    public function booksCreate()
    {
        return view('admin.books.create');
    }

    public function booksStore(Request $request)
    {
        $validated = $request->validate([
            'google_books_id' => 'required|string|unique:books,google_books_id',
            'title'           => 'required|string|max:255',
            'authors'         => 'nullable|string',          // comma-separated, converted to array
            'isbn_13'         => 'nullable|string|max:20',
            'publisher'       => 'nullable|string|max:255',
            'description'     => 'nullable|string',
            'thumbnail_url'   => 'nullable|url',
            'price'           => 'required|numeric|min:0',
        ]);

        Book::create([
            'google_books_id' => $validated['google_books_id'],
            'title'           => $validated['title'],
            'authors'         => $validated['authors']
                                    ? array_map('trim', explode(',', $validated['authors']))
                                    : [],
            'isbn_13'         => $validated['isbn_13'] ?? null,
            'publisher'       => $validated['publisher'] ?? null,
            'description'     => $validated['description'] ?? null,
            'thumbnail_url'   => $validated['thumbnail_url'] ?? null,
            'price'           => $validated['price'],
            'is_active'       => true,
            'updated_by'      => auth()->id(),
        ]);

        return redirect()->route('admin.books.index')
            ->with('success', 'Book "' . $validated['title'] . '" added successfully.');
    }

    public function booksEdit(int $id)
    {
        $book = Book::findOrFail($id);
        return view('admin.books.edit', compact('book'));
    }

    public function booksUpdate(Request $request, int $id)
    {
        $book = Book::findOrFail($id);

        $validated = $request->validate([
            'google_books_id' => ['required', 'string', Rule::unique('books', 'google_books_id')->ignore($id)],
            'title'           => 'required|string|max:255',
            'authors'         => 'nullable|string',
            'isbn_13'         => 'nullable|string|max:20',
            'publisher'       => 'nullable|string|max:255',
            'description'     => 'nullable|string',
            'thumbnail_url'   => 'nullable|url',
            'price'           => 'required|numeric|min:0',
            'is_active'       => 'nullable|boolean',
        ]);

        $book->update([
            'google_books_id' => $validated['google_books_id'],
            'title'           => $validated['title'],
            'authors'         => $validated['authors']
                                    ? array_map('trim', explode(',', $validated['authors']))
                                    : $book->authors,
            'isbn_13'         => $validated['isbn_13'] ?? $book->isbn_13,
            'publisher'       => $validated['publisher'] ?? $book->publisher,
            'description'     => $validated['description'] ?? $book->description,
            'thumbnail_url'   => $validated['thumbnail_url'] ?? $book->thumbnail_url,
            'price'           => $validated['price'],
            'is_active'       => $request->has('is_active') ? (bool) $request->is_active : $book->is_active,
            'updated_by'      => auth()->id(),
        ]);

        return redirect()->route('admin.books.index')
            ->with('success', 'Book "' . $book->title . '" updated successfully.');
    }

    public function booksDestroy(int $id)
    {
        $book = Book::findOrFail($id);
        $book->delete();

        return redirect()->route('admin.books.index')
            ->with('success', 'Book "' . $book->title . '" deleted successfully.');
    }

    // ---------------------------------------------------------------
    // Rentals
    // ---------------------------------------------------------------

    public function rentalsIndex(Request $request)
    {
        $query = Rental::with(['book', 'user']);

        if ($status = $request->query('status')) {
            if ($status !== 'all') {
                $query->where('status', $status);
            }
        }

        if ($search = $request->query('search')) {
            $s = $search;
            $query->where(function ($q) use ($s) {
                $q->whereHas('user', fn($u) => $u->where('name', 'like', "%{$s}%"))
                  ->orWhereHas('book', fn($b) => $b->where('title', 'like', "%{$s}%"));
            });
        }

        $rentals = $query->latest()->get()->map(fn($r) => [
            'id'          => $r->id,
            'student'     => $r->user?->name ?? '—',
            'email'       => $r->user?->email ?? '—',
            'book'        => $r->book?->title ?? '—',
            'rented_at'   => $r->rented_at?->toDateString(),
            'due_at'      => $r->due_at?->toDateString(),
            'returned_at' => $r->returned_at?->toDateString(),
            'status'      => $r->status,
        ]);

        return view('admin.rentals.index', compact('rentals'));
    }

    // ---------------------------------------------------------------
    // Returns & Fines
    // ---------------------------------------------------------------

    public function returns(Request $request)
    {
        $activeRentals = Rental::with(['book', 'user'])
            ->whereIn('status', ['active', 'overdue'])
            ->latest()
            ->get()
            ->map(fn($r) => [
                'id'          => $r->id,
                'student'     => $r->user?->name ?? '—',
                'email'       => $r->user?->email ?? '—',
                'book'        => $r->book?->title ?? '—',
                'rented_at'   => $r->rented_at?->toDateString(),
                'due_at'      => $r->due_at?->toDateString(),
                'status'      => $r->status,
                'days_overdue'=> $r->isOverdue() ? now()->diffInDays($r->due_at) : 0,
                'fine'        => $r->isOverdue() ? now()->diffInDays($r->due_at) * 10 : 0,
            ]);

        return view('admin.returns', compact('activeRentals'));
    }

    // ---------------------------------------------------------------
    // Orders
    // ---------------------------------------------------------------

    public function ordersIndex(Request $request)
    {
        $query = Order::with(['user', 'items.book']);

        if ($status = $request->query('status')) {
            if ($status !== 'all') {
                $query->where('status', $status);
            }
        }

        $orders = $query->latest()->get()->map(fn($o) => [
            'id'              => $o->id,
            'student'         => $o->user?->name ?? '—',
            'email'           => $o->user?->email ?? '—',
            'books'           => $o->items->map(fn($i) => [
                'title' => $i->title_snapshot,
                'qty'   => $i->quantity,
                'price' => $i->unit_price,
            ])->toArray(),
            'subtotal'        => $o->subtotal,
            'shipping_charge' => $o->shipping_charge,
            'total'           => $o->total,
            'status'          => $o->status,
            'order_date'      => $o->created_at->toDateString(),
        ]);

        return view('admin.orders.index', compact('orders'));
    }

    public function ordersUpdate(Request $request, int $id)
    {
        $order = \App\Models\Order::findOrFail($id);

        $validated = $request->validate([
            'status' => ['required', Rule::in([
                'pending_payment','paid','processing','shipped','delivered','cancelled','payment_failed'
            ])],
        ]);

        $order->update(['status' => $validated['status']]);

        return redirect()->route('admin.orders.show', $id)
            ->with('success', 'Order #' . $id . ' status updated to "' . ucfirst(str_replace('_', ' ', $validated['status'])) . '".');
    }

    public function ordersShow(int $id)    {
        $o = Order::with(['user', 'items.book', 'payments', 'shipment'])->findOrFail($id);

        $order = [
            'id'              => $o->id,
            'student'         => $o->user?->name ?? '—',
            'email'           => $o->user?->email ?? '—',
            'books'           => $o->items->map(fn($i) => [
                'title' => $i->title_snapshot,
                'qty'   => $i->quantity,
                'price' => $i->unit_price,
            ])->toArray(),
            'subtotal'        => $o->subtotal,
            'shipping_charge' => $o->shipping_charge,
            'total'           => $o->total,
            'status'          => $o->status,
            'ship_name'       => $o->ship_name,
            'ship_phone'      => $o->ship_phone,
            'ship_address'    => $o->ship_address,
            'order_date'      => $o->created_at->toDateString(),
            'tracking_number' => $o->shipment?->tracking_number,
        ];

        return view('admin.orders.show', compact('order'));
    }

    // ---------------------------------------------------------------
    // Copies (removed — no BookCopy in new schema)
    // Keeping route stub to avoid 404, redirects to rentals
    // ---------------------------------------------------------------

    public function copiesIndex(Request $request)
    {
        return redirect()->route('admin.rentals.index')
            ->with('info', 'Physical copy tracking has been replaced by direct rental management.');
    }
}
