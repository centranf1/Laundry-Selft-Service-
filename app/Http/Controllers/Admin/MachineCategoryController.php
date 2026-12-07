<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMachineCategoryRequest;
use App\Models\AuditLog;
use App\Models\MachineCategory;
use Illuminate\Http\Request;

class MachineCategoryController extends Controller
{
    public function index()
    {
        return view('admin.machine-categories.index', [
            'categories' => MachineCategory::orderBy('name')->paginate(25),
        ]);
    }

    public function store(StoreMachineCategoryRequest $request)
    {
        $category = MachineCategory::create([
            ...$request->validated(),
            'is_active' => $request->boolean('is_active'),
        ]);
        $this->audit($request, 'machine_category.created', $category);

        return to_route('admin.machine-categories.index')->with('status', 'Kategori berhasil dibuat.');
    }

    public function update(StoreMachineCategoryRequest $request, MachineCategory $machine_category)
    {
        $category = $machine_category;
        $category->update([
            'name' => $request->string('name')->toString(),
            'slug' => $request->string('slug')->toString(),
            'is_active' => $request->boolean('is_active'),
        ]);
        $this->audit($request, 'machine_category.updated', $category);

        return to_route('admin.machine-categories.index')->with('status', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Request $request, MachineCategory $machine_category)
    {
        if ($machine_category->machines()->exists()) {
            return back()->withErrors(['category' => 'Kategori masih digunakan oleh mesin.']);
        }
        $machine_category->delete();
        $this->audit($request, 'machine_category.deleted', $machine_category);

        return to_route('admin.machine-categories.index')->with('status', 'Kategori berhasil dihapus.');
    }

    private function audit(Request $request, string $action, MachineCategory $category): void
    {
        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => $action,
            'subject_type' => MachineCategory::class,
            'subject_id' => $category->id,
            'ip_address' => $request->ip(),
        ]);
    }
}
