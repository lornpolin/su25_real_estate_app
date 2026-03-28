<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Viewing;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class AgentWorkflowController extends Controller
{
    public function inquiries()
    {
        $inquiries = Inquiry::with(['property', 'viewings'])
            ->where('agent_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('Backend.agent_workflow.inquiries', compact('inquiries'));
    }

    public function scheduleViewings()
    {
        $viewings = Viewing::with(['property', 'inquiry'])
            ->where('agent_id', auth()->id())
            ->latest('scheduled_at')
            ->paginate(10);

        $openInquiries = Inquiry::with('property')
            ->where('agent_id', auth()->id())
            ->whereIn('status', ['pending', 'replied'])
            ->latest()
            ->get();

        return view('Backend.agent_workflow.viewings', compact('viewings', 'openInquiries'));
    }

    public function storeViewing(Request $request)
    {
        $data = $request->validate([
            'inquiry_id' => ['required', 'exists:inquiries,id'],
            'scheduled_at' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $inquiry = Inquiry::with('property')->where('agent_id', auth()->id())->findOrFail($data['inquiry_id']);

        Viewing::create([
            'inquiry_id' => $inquiry->id,
            'property_id' => $inquiry->property_id,
            'agent_id' => auth()->id(),
            'scheduled_at' => $data['scheduled_at'],
            'notes' => $data['notes'] ?? null,
            'status' => 'scheduled',
        ]);

        $inquiry->update([
            'status' => 'replied',
        ]);

        return redirect()->route('agent.viewings.index')->with('success', 'Viewing scheduled successfully.');
    }

    public function deals()
    {
        $inquiries = Inquiry::with(['property', 'viewings'])
            ->where('agent_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('Backend.agent_workflow.deals', compact('inquiries'));
    }

    public function updateInquiryStatus(Request $request, Inquiry $inquiry)
    {
        abort_unless($inquiry->agent_id === auth()->id(), 403, 'Unauthorized action.');

        $data = $request->validate([
            'status' => ['required', 'in:pending,replied,closed'],
            'agent_reply' => ['nullable', 'string'],
        ]);

        $updates = [
            'status' => $data['status'],
        ];

        if (array_key_exists('agent_reply', $data) && filled($data['agent_reply'])) {
            $updates['agent_reply'] = $data['agent_reply'];
        }

        if ($data['status'] === 'replied') {
            $updates['replied_at'] = now();
            $updates['closed_at'] = null;
        }

        if ($data['status'] === 'closed') {
            $updates['closed_at'] = now();
        }

        if ($data['status'] === 'pending') {
            $updates = Arr::except($updates, ['closed_at']);
        }

        $inquiry->update($updates);

        return back()->with('success', 'Inquiry status updated.');
    }
}
