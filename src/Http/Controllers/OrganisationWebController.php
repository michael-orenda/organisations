<?php 

namespace Rminchrist\Organisations\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Rminchrist\Organisations\Models\Organisation;

class OrganisationWebController extends Controller
{
    public function index()
    {
        $organisations = Organisation::all();
        return view('organisations::organisations.index', compact('organisations'));
    }

    public function create()
    {
        return view('organisations::organisations.create');
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        Organisation::create($request->only('name', 'parent_id'));
        return redirect()->route('organisations.index')->with('success', __('organisations::messages.created'));
    }

    public function show(Organisation $organisation)
    {
        return view('organisations::organisations.show', compact('organisation'));
    }

    public function edit(Organisation $organisation)
    {
        return view('organisations::organisations.edit', compact('organisation'));
    }

    public function update(Request $request, Organisation $organisation)
    {
        $request->validate(['name' => 'required|string|max:255']);
        $organisation->update($request->only('name', 'parent_id'));
        return redirect()->route('organisations.index')->with('success', __('organisations::messages.updated'));
    }

    public function destroy(Organisation $organisation)
    {
        $organisation->delete();
        return redirect()->route('organisations.index')->with('success', __('organisations::messages.deleted'));
    }
}
