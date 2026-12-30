<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * Agent management helpers referenced by the admin agents screen and legacy routes.
 */
class LogicController extends Controller
{
    /**
     * Add (or update) an agent record for a user.
     */
    public function addagent(Request $request)
    {
        $validated = $request->validate([
            'user' => 'required|integer|exists:users,id',
            'referred_users' => 'nullable|integer|min:0',
        ]);

        $referred = (int) ($validated['referred_users'] ?? 0);

        $agent = Agent::firstOrNew(['agent' => $validated['user']]);
        $agent->total_refered = $referred;
        $agent->total_activated = $agent->total_activated ?? 0;
        $agent->earnings = $agent->earnings ?? 0;
        $agent->save();

        return redirect()->back()->with('success', 'Agent added successfully.');
    }

    /**
     * View the clients assigned to an agent.
     */
    public function viewagent($agent)
    {
        $agentUser = User::find($agent);

        if (!$agentUser) {
            return redirect()->route('agents')->with('message', 'Agent not found.');
        }

        return view('admin.viewagent', [
            'title' => 'Agent record',
            'agent' => $agentUser,
            'ag_r' => User::where('ref_by', $agent)->get(),
        ]);
    }

    /**
     * Remove an agent record.
     */
    public function delagent($id)
    {
        $agent = Agent::find($id);

        if ($agent) {
            $agent->delete();
            return redirect()->back()->with('success', 'Agent removed successfully.');
        }

        return redirect()->back()->with('message', 'Agent not found.');
    }
}
