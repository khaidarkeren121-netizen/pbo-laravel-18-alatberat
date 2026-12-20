<?php
namespace App\Http\Controllers;

use App\Exceptions\RentalException;
use App\Models\{Customer, HeavyEquipment, Operator, Rental};
use App\Services\RentalService;
use Illuminate\Http\Request;

class RentalController extends Controller
{
    public function __construct(private RentalService $service) {}

    private function authorizeRental(Rental $r): void
    {
        abort_unless(auth()->user()->isAdmin() || $r->user_id === auth()->id(), 403);
    }

    public function index(Request $r)
    {
        $rentals = Rental::with(['customer', 'operator'])
            ->when(!auth()->user()->isAdmin(), fn ($q) => $q->where('user_id', auth()->id()))
            ->when($r->q, fn ($q, $s) => $q->whereHas('customer', fn ($c) => $c->where('name', 'like', "%$s%")))
            ->when($r->status, fn ($q, $s) => $q->where('status', $s))
            ->latest('id')->get();
        return view('rentals.index', compact('rentals'));
    }

    public function create()
    {
        return view('rentals.create', [
            'units' => HeavyEquipment::allUnits(true), 'customers' => Customer::orderBy('name')->get(),
            'operators' => Operator::where('status', 'tersedia')->get(),
        ]);
    }

    public function store(Request $r)
    {
        $d = $r->validate([
            'equipment_id' => 'required|integer', 'operator_id' => 'required|exists:operators,id',
            'customer_id' => 'required|exists:customers,id', 'project_location' => 'required|max:150',
            'start_date' => 'required|date', 'days' => 'required|integer|min:1|max:90', 'catatan' => 'nullable|string|max:500',
        ]);
        try {
            $rental = $this->service->create($d, auth()->id());
        } catch (RentalException $e) {
            return back()->withInput()->withErrors($e->getMessage());
        }
        return redirect()->route('rentals.show', $rental)->with('ok', 'Penyewaan dibuat.');
    }

    public function show(Rental $rental)
    {
        $this->authorizeRental($rental);
        return view('rentals.show', ['rental' => $rental->load(['customer', 'operator', 'inspections'])]);
    }

    public function return(Request $r, Rental $rental)
    {
        $this->authorizeRental($rental);
        $d = $r->validate([
            'returned_at' => 'required|date|after_or_equal:' . $rental->start_date->toDateString(),
            'kondisi' => 'required|in:baik,rusak ringan,rusak berat', 'catatan' => 'nullable|string|max:500',
        ]);
        try {
            $this->service->finish($rental, $d);
        } catch (RentalException $e) {
            return back()->withErrors($e->getMessage());
        }
        return redirect()->route('rentals.show', $rental)->with('ok', 'Alat dikembalikan, tagihan dihitung.');
    }

    public function destroy(Rental $rental)
    {
        if ($rental->status !== 'selesai') return back()->withErrors('Hanya penyewaan selesai yang bisa dihapus.');
        $rental->inspections()->delete();
        $rental->delete();
        return redirect()->route('rentals.index')->with('ok', 'Penyewaan dihapus.');
    }
}
