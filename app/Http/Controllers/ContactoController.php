<?php

namespace App\Http\Controllers;

use App\Models\Contacto;
use App\Models\User;
use App\Notifications\NuevoMensajeContacto;
use Illuminate\Http\Request;

class ContactoController extends Controller
{
    public function index()
    {
        $contactos = Contacto::latest()->paginate(10);
        return view('pages.contactos.index', compact('contactos'));
    }

    public function show($id)
    {
        $contacto = Contacto::findOrFail($id);
        
        if (!$contacto->is_read) {
            $contacto->is_read = true;
            $contacto->save();
        }

        return view('pages.contactos.show', compact('contacto'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        $contacto = Contacto::create($validated);

        $admins = User::whereHas('roles', function ($query) {
            $query->whereIn('nombre', ['Administrador', 'Super Admin']);
        })->get();

        foreach ($admins as $admin) {
            $admin->notify(new NuevoMensajeContacto($contacto));
        }

        return redirect('/#contacto')->with('success', '¡Gracias por contactarnos! Tu mensaje ha sido enviado correctamente y te responderemos a la brevedad.');
    }

    public function destroy(Contacto $contacto)
    {
        $contacto->delete();
        return redirect()->route('contactos.index')->with('success', 'Mensaje de contacto eliminado correctamente.');
    }
}

