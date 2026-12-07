<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMachineRequest;
use App\Http\Requests\UpdateMachineRequest;
use App\Models\AuditLog;
use App\Models\Machine;
use App\Models\MachineCategory;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Http\Request;

class MachineController extends Controller
{
    public function index()
    {
        return view('admin.machines.index', [
            'categories' => MachineCategory::where('is_active', true)->orderBy('name')->get(),
            'allCategories' => MachineCategory::orderBy('name')->get(),
        ]);
    }

    public function datatable(Request $request)
    {
        $query = Machine::with('category');
        if ($search = $request->input('search.value')) {
            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $filteredQuery = clone $query;
        $recordsFiltered = $filteredQuery->count();
        $machines = $query
            ->skip((int) $request->input('start', 0))
            ->take((int) $request->input('length', 25))
            ->orderBy('name')
            ->get();

        return response()->json([
            'draw' => (int) $request->input('draw'),
            'recordsTotal' => Machine::count(),
            'recordsFiltered' => $recordsFiltered,
            'data' => $machines->map(fn (Machine $machine) => [
                'id' => $machine->id,
                'name' => $machine->name,
                'code' => $machine->code,
                'category' => $machine->category->name,
                'status' => $machine->status,
                'category_id' => $machine->category_id,
                'is_active' => $machine->is_active,
                'qr_url' => route('admin.machines.qr', $machine),
                'edit_url' => route('admin.machines.update', $machine),
                'delete_url' => route('admin.machines.destroy', $machine),
            ]),
        ]);
    }

    public function store(StoreMachineRequest $request)
    {
        $machine = Machine::create([
            ...$request->validated(),
            'is_active' => $request->boolean('is_active'),
        ]);
        $this->audit($request, 'machine.created', $machine);

        return to_route('admin.machines.index')->with('status', 'Mesin berhasil dibuat.');
    }

    public function update(UpdateMachineRequest $request, Machine $machine)
    {
        $machine->update([
            ...$request->validated(),
            'is_active' => $request->boolean('is_active'),
        ]);
        $this->audit($request, 'machine.updated', $machine);

        return to_route('admin.machines.index')->with('status', 'Mesin berhasil diperbarui.');
    }

    public function destroy(Request $request, Machine $machine)
    {
        $machine->delete();
        $this->audit($request, 'machine.deleted', $machine);

        return to_route('admin.machines.index')->with('status', 'Mesin berhasil dihapus.');
    }

    public function qr(Machine $machine)
    {
        $url = route('customer.machine.show', ['token' => $machine->qr_token]);
        $writer = new Writer(new ImageRenderer(new RendererStyle(320), new SvgImageBackEnd));

        return response($writer->writeString($url), 200, [
            'Content-Type' => 'image/svg+xml',
            'Content-Disposition' => 'inline; filename="mesin-'.$machine->code.'.svg"',
        ]);
    }

    private function audit(Request $request, string $action, Machine $machine): void
    {
        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => $action,
            'subject_type' => Machine::class,
            'subject_id' => $machine->id,
            'ip_address' => $request->ip(),
        ]);
    }
}
