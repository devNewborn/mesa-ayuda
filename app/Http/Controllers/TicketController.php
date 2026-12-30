<?php

namespace App\Http\Controllers;

use App\Enums\RoleEnum;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Http\Requests\StoreTicketRequest;
use App\Http\Requests\UpdateTicketRequest;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Ticket::class);

        $tickets = Ticket::visibleTo($request->user())->with(['creator', 'agent'])->latest()->get();

        return view('panel.index', ['tickets' => $tickets]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('create', Ticket::class);
        return view('ticket.create-form', ['priorities' => TicketPriority::cases()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTicketRequest $request)
    {
        Gate::authorize('create', Ticket::class);
        $validated = $request->validated();
        $validated['estado'] = TicketStatus::Abierto->value;
        $validated['user_id'] = Auth::id();
        // dd($validated);
        Ticket::create($validated);
        return redirect()->route('tickets.index')->with('message', 'Ticket registrado exitosamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Ticket $ticket)
    {
        Gate::authorize('view', $ticket);
        $agents = User::byRole(RoleEnum::Agente)->get();
        return view('ticket.detail', ['ticket' => $ticket, 'agents' => $agents]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ticket $ticket)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTicketRequest $request, Ticket $ticket)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ticket $ticket)
    {
        Gate::authorize('delete', $ticket);
        $ticket->delete();
        $message = 'Ticket borrado exitosamente';
        return redirect()->route('tickets.index', $ticket)->with('message', $message);
    }

    public function close(Ticket $ticket)
    {
        Gate::authorize('close', $ticket);
        $message = 'Ticket cerrado exitosamente';
        if ($ticket->estado->value !== TicketStatus::Cerrado->value) {
            $ticket->estado = TicketStatus::Cerrado->value;
            $ticket->save();
        } else {
            $message = 'Sin cambios';
        }
        return redirect()->route('tickets.show', $ticket)->with('message', $message);
    }

    public function assign(UpdateTicketRequest $request, Ticket $ticket)
    {
        Gate::authorize('assign', $ticket);
        $message = 'Agente asignado correctamente';
        $validated = $request->validated();
        if ($ticket->agent_id != $validated['agent_id']) {
            $ticket->agent_id = $validated['agent_id'];
            $ticket->estado = TicketStatus::En_progreso->value;
            $ticket->save();
        } else {
            $message = 'Sin cambios';
        }
        return redirect()->route('tickets.show', $ticket)->with('message', $message);
    }
}
