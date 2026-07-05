<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Models\SpecialNeedType;
use Illuminate\Http\Request;

class SpecialNeedController extends Controller
{
    public function index()
    {
        $specialNeeds = SpecialNeedType::orderBy('name')->get();
        return view('supervisor.special_needs', compact('specialNeeds'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50|unique:special_needs_types',
        ]);

        SpecialNeedType::create([
            'name' => $request->name,
            'isActive' => true,
        ]);

        return redirect()->back()->with('success', 'Special need type added successfully!');
    }

    public function update(Request $request, $id)
    {
        $specialNeed = SpecialNeedType::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:50|unique:special_needs_types,name,' . $id,
            'isActive' => 'sometimes|boolean',
        ]);

        $specialNeed->update([
            'name' => $request->name,
            'isActive' => $request->has('isActive'),
        ]);

        return redirect()->back()->with('success', 'Special need type updated successfully!');
    }

    public function destroy($id)
    {
        $specialNeed = SpecialNeedType::findOrFail($id);
        
        // Check if any students use this special need
        $studentsCount = \App\Models\Student::where('specialNeedType', $specialNeed->name)->count();
        if ($studentsCount > 0) {
            return redirect()->back()->with('error', 'Cannot delete. ' . $studentsCount . ' student(s) have this special need.');
        }
        
        // Check if any behaviour options use this special need
        $optionsCount = \App\Models\BehaviourOption::where('special_need_type_id', $id)->count();
        if ($optionsCount > 0) {
            return redirect()->back()->with('error', 'Cannot delete. ' . $optionsCount . ' behaviour option(s) use this special need.');
        }
        
        $specialNeed->delete();
        return redirect()->back()->with('success', 'Special need type deleted successfully!');
    }
}