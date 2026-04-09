<?php
namespace App\Http\Controllers;

use App\Models\Recipient;
use Illuminate\Http\Request;

class RecipientController extends Controller
{
    public function index(Request $request)
    {
        $query = Recipient::query();

        if ($request->no_induk) {
    $query->where('no_induk', 'like', '%' . $request->no_induk . '%');
        }


        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        if ($request->filled('category')) {
            $query->where('category', 'like', '%' . $request->category . '%');
        }

        if ($request->filled('education_level')) {
            $query->where('education_level', 'like', '%' . $request->education_level . '%');
        }

        $recipients = $query->orderBy('id', 'desc')->paginate(10);

        return view('recipients.index', compact('recipients'));
    }

    public function create()
    {
        return view('recipients.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_induk'        => 'nullable',
            'name'            => 'required',
            'category'        => 'required',
            'education_level' => 'nullable',
        ]);

        Recipient::create($request->all());

        return redirect()->route('recipients.index')
            ->with('success', 'Data berhasil ditambahkan.');
    }

    public function show($id)
    {
        $recipient = Recipient::findOrFail($id);
        return view('recipients.show', compact('recipient'));
    }

    public function edit($id)
    {
        $recipient = Recipient::findOrFail($id);
        return view('recipients.edit', compact('recipient'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'no_induk'        => 'nullable',
            'name'            => 'required',
            'category'        => 'required',
            'education_level' => 'nullable',
        ]);

        $recipient = Recipient::findOrFail($id);
        $recipient->update($request->all());

        return redirect()->route('recipients.index')
            ->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $recipient = Recipient::findOrFail($id);
        $recipient->delete();

        return redirect()->route('recipients.index')
            ->with('success', 'Data berhasil dihapus.');
    }
}
