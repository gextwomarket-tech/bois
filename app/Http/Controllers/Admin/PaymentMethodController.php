<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PaymentMethodController extends Controller
{
    public function index()
    {
        return view('admin.payment-methods.index', ['methods' => PaymentMethod::orderBy('sort_order')->orderBy('id')->get()]);
    }

    public function create()
    {
        return view('admin.payment-methods.create');
    }

    public function store(Request $request)
    {
        $method = PaymentMethod::create($this->validated($request));
        ActivityLog::log('payment_method_created', "Moyen de paiement créé : {$method->code}");

        return redirect()->route('admin.payment-methods.index')->with('success', 'Moyen de paiement créé.');
    }

    public function edit(PaymentMethod $paymentMethod)
    {
        return view('admin.payment-methods.edit', ['method' => $paymentMethod]);
    }

    public function update(Request $request, PaymentMethod $paymentMethod)
    {
        $data = $this->validated($request, $paymentMethod);
        unset($data['code']);
        $paymentMethod->update($data);
        ActivityLog::log('payment_method_updated', "Moyen de paiement modifié : {$paymentMethod->code}");

        return redirect()->route('admin.payment-methods.index')->with('success', 'Moyen de paiement mis à jour.');
    }

    public function destroy(PaymentMethod $paymentMethod)
    {
        ActivityLog::log('payment_method_deleted', "Moyen de paiement supprimé : {$paymentMethod->code}");
        $paymentMethod->delete();

        return back()->with('success', 'Moyen de paiement supprimé.');
    }

    public function toggle(PaymentMethod $paymentMethod)
    {
        $paymentMethod->update(['is_active' => ! $paymentMethod->is_active]);

        return back()->with('success', 'Statut mis à jour.');
    }

    private function validated(Request $request, ?PaymentMethod $current = null): array
    {
        $data = $request->validate([
            'code' => [$current ? 'nullable' : 'required', 'string', 'regex:/^[a-z0-9_]{2,50}$/', Rule::unique('payment_methods', 'code')->ignore($current?->id)],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:255'],
            'instructions' => ['nullable', 'string', 'max:2000'],
            'driver' => ['required', Rule::in(array_keys(PaymentMethod::DRIVERS))],
            'fee' => ['nullable', 'numeric', 'min:0', 'max:9999'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'translations' => ['nullable', 'array'],
        ]);
        $data['fee'] = $data['fee'] ?? 0;
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');
        $data['translations'] = clean_translations($request->input('translations'), ['name', 'description', 'instructions']);

        return $data;
    }
}
