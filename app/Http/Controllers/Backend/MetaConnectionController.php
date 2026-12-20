<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\MetaConnectionRequest;
use App\Models\MetaConnection;

class MetaConnectionController extends Controller
{
    public function index()
    {
        $connections = MetaConnection::latest()->paginate(15);

        return view('backend.pages.meta_connections.index', compact('connections'));
    }

    public function create()
    {
        return view('backend.pages.meta_connections.form', ['connection' => new MetaConnection]);
    }

    public function store(MetaConnectionRequest $request)
    {
        MetaConnection::create($this->data($request));

        return redirect()->route('admin.meta-connections.index')->with('success', 'Connection saved.');
    }

    public function edit(MetaConnection $metaConnection)
    {
        return view('backend.pages.meta_connections.form', ['connection' => $metaConnection]);
    }

    public function update(MetaConnectionRequest $request, MetaConnection $metaConnection)
    {
        $metaConnection->update($this->data($request));

        return redirect()->route('admin.meta-connections.index')->with('success', 'Connection updated.');
    }

    public function destroy(MetaConnection $metaConnection)
    {
        $metaConnection->delete();

        return redirect()->route('admin.meta-connections.index')->with('success', 'Connection deleted.');
    }

    private function data(MetaConnectionRequest $request): array
    {
        $data = $request->validated();
        $data['active'] = $request->boolean('active');

        if (empty($data['access_token'])) {
            unset($data['access_token']);
        }

        return $data;
    }
}
