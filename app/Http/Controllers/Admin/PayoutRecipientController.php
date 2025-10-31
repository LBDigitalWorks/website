<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PayoutRecipient;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PayoutRecipientController extends Controller
{
    /**
     * Display a listing of payout recipients
     */
    public function index()
    {
        $recipients = PayoutRecipient::orderBy('created_at', 'desc')->get();
        $totalPercentage = PayoutRecipient::active()->sum('percentage');
        $isValid = PayoutRecipient::validateTotalPercentage();

        return view('admin.payout-recipients.index', compact('recipients', 'totalPercentage', 'isValid'));
    }

    /**
     * Show the form for creating a new payout recipient (handled by modal on index page)
     */
    public function create()
    {
        return redirect()->route('admin.payout-recipients.index');
    }

    /**
     * Store a newly created payout recipient
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:payout_recipients,email',
            'percentage' => 'required|numeric|min:0.01|max:100',
            'stripe_account_id' => 'required|string|unique:payout_recipients,stripe_account_id',
            'notes' => 'nullable|string',
        ]);

        $validated['active'] = $request->has('active');

        PayoutRecipient::create($validated);

        return redirect()
            ->route('admin.payout-recipients.index')
            ->with('success', 'Payout recipient created successfully!');
    }

    /**
     * Display the specified payout recipient with their payout history
     */
    public function show(PayoutRecipient $payoutRecipient)
    {
        $payouts = $payoutRecipient->orderPayouts()
            ->with('order')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.payout-recipients.show', compact('payoutRecipient', 'payouts'));
    }

    /**
     * Show the form for editing the specified payout recipient (handled by modal on index page)
     */
    public function edit(PayoutRecipient $payoutRecipient)
    {
        return redirect()->route('admin.payout-recipients.index');
    }

    /**
     * Update the specified payout recipient
     */
    public function update(Request $request, PayoutRecipient $payoutRecipient)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('payout_recipients')->ignore($payoutRecipient->id),
            ],
            'percentage' => 'required|numeric|min:0.01|max:100',
            'stripe_account_id' => [
                'required',
                'string',
                Rule::unique('payout_recipients')->ignore($payoutRecipient->id),
            ],
            'notes' => 'nullable|string',
        ]);

        $validated['active'] = $request->has('active');

        $payoutRecipient->update($validated);

        return redirect()
            ->route('admin.payout-recipients.index')
            ->with('success', 'Payout recipient updated successfully!');
    }

    /**
     * Remove the specified payout recipient
     */
    public function destroy(PayoutRecipient $payoutRecipient)
    {
        // Check if recipient has payouts
        if ($payoutRecipient->orderPayouts()->exists()) {
            return redirect()
                ->route('admin.payout-recipients.index')
                ->with('error', 'Cannot delete recipient with existing payouts.');
        }

        $payoutRecipient->delete();

        return redirect()
            ->route('admin.payout-recipients.index')
            ->with('success', 'Payout recipient deleted successfully!');
    }

    /**
     * Toggle recipient active status
     */
    public function toggleActive(PayoutRecipient $payoutRecipient)
    {
        $payoutRecipient->update(['active' => !$payoutRecipient->active]);

        $status = $payoutRecipient->active ? 'activated' : 'deactivated';

        return redirect()
            ->route('admin.payout-recipients.index')
            ->with('success', "Payout recipient {$status} successfully!");
    }
}
