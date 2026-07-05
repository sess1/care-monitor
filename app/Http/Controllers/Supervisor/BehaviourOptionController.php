<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Models\BehaviourOption;
use App\Models\SpecialNeedType;
use Illuminate\Http\Request;

class BehaviourOptionController extends Controller
{
    public function index()
    {
        $options = BehaviourOption::with('specialNeedType')->orderBy('behaviourType')->get();
        $specialNeeds = SpecialNeedType::where('isActive', true)->orderBy('name')->get();
        return view('supervisor.behaviour_options', compact('options', 'specialNeeds'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'behaviourType' => 'required|string|max:50|unique:behaviour_options',
            'severityLevel' => 'required|in:Low,Medium,High',
            'special_need_type_id' => 'required|exists:special_needs_types,id',
        ]);

        BehaviourOption::create([
            'behaviourType' => $request->behaviourType,
            'severityLevel' => $request->severityLevel,
            'special_need_type_id' => $request->special_need_type_id,
            'isActive' => true,
        ]);

        return redirect()->back()->with('success', 'Behaviour option added successfully!');
    }

    public function update(Request $request, $id)
    {
        $option = BehaviourOption::findOrFail($id);

        $request->validate([
            'behaviourType' => 'required|string|max:50|unique:behaviour_options,behaviourType,' . $id,
            'severityLevel' => 'required|in:Low,Medium,High',
            'special_need_type_id' => 'required|exists:special_needs_types,id',
            'isActive' => 'sometimes|boolean',
        ]);

        $option->update([
            'behaviourType' => $request->behaviourType,
            'severityLevel' => $request->severityLevel,
            'special_need_type_id' => $request->special_need_type_id,
            'isActive' => $request->has('isActive'),
        ]);

        return redirect()->back()->with('success', 'Behaviour option updated successfully!');
    }

    public function destroy($id)
    {
        $option = BehaviourOption::findOrFail($id);
        $option->delete();

        return redirect()->back()->with('success', 'Behaviour option deleted successfully!');
    }
}