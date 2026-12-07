<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePricingRuleRequest;
use App\Http\Requests\UpdatePricingRuleRequest;
use App\Models\AuditLog;
use App\Models\Machine;
use App\Models\MachineCategory;
use App\Models\PricingRule;
use Illuminate\Http\Request;

class PricingRuleController extends Controller
{
    public function index()
    {
        return view('admin.pricing-rules.index', [
            'rules' => PricingRule::with(['machine', 'category'])->orderByDesc('priority')->get(),
            'machines' => Machine::where('is_active', true)->orderBy('name')->get(),
            'categories' => MachineCategory::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(StorePricingRuleRequest $request)
    {
        $rule = PricingRule::create([
            ...$request->validated(),
            'is_active' => $request->boolean('is_active'),
        ]);
        $this->audit($request, 'pricing_rule.created', $rule);

        return to_route('admin.pricing-rules.index')->with('status', 'Tarif berhasil dibuat.');
    }

    public function update(UpdatePricingRuleRequest $request, PricingRule $pricing_rule)
    {
        $pricing_rule->update([
            ...$request->validated(),
            'is_active' => $request->boolean('is_active'),
        ]);
        $this->audit($request, 'pricing_rule.updated', $pricing_rule);

        return to_route('admin.pricing-rules.index')->with('status', 'Tarif berhasil diperbarui.');
    }

    public function destroy(Request $request, PricingRule $pricing_rule)
    {
        $pricing_rule->delete();
        $this->audit($request, 'pricing_rule.deleted', $pricing_rule);

        return to_route('admin.pricing-rules.index')->with('status', 'Tarif berhasil dihapus.');
    }

    private function audit(Request $request, string $action, PricingRule $rule): void
    {
        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => $action,
            'subject_type' => PricingRule::class,
            'subject_id' => $rule->id,
            'ip_address' => $request->ip(),
        ]);
    }
}
