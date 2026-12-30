<?php

namespace App\Http\Controllers;

use App\Enums\RoleEnum;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Http\Requests\AssignTicketRequest;
use App\Http\Requests\StoreTicketRequest;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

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
        $request->user()->tickets()->create($request->validated());

        return redirect()->route('tickets.index')->with('message', 'Ticket registrado exitosamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Ticket $ticket)
    {
        Gate::authorize('view', $ticket);

        $ticket->load(['creator', 'agent']);
        $agents = Gate::allows('assign', $ticket)
            ? User::byRole(RoleEnum::Agente)->get()
            : collect();

        return view('ticket.detail', ['ticket' => $ticket, 'agents' => $agents]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ticket $ticket)
    {
        Gate::authorize('delete', $ticket);
        $ticket->delete();

        return redirect()->route('tickets.index')->with('message', 'Ticket borrado exitosamente');
    }

    public function close(Ticket $ticket)
    {
        Gate::authorize('close', $ticket);

        if ($ticket->estado === TicketStatus::Cerrado) {
            return redirect()->route('tickets.show', $ticket)->with('message', 'El ticket ya estaba cerrado. Sin cambios');
        }

        $ticket->estado = TicketStatus::Cerrado;
        $ticket->save();

        return redirect()->route('tickets.show', $ticket)->with('message', 'Ticket cerrado exitosamente');
    }

    public function assign(AssignTicketRequest $request, Ticket $ticket)
    {
        if ($ticket->estado === TicketStatus::Cerrado) {
            return redirect()->route('tickets.show', $ticket)->with('message', 'No se puede asignar un agente a un ticket cerrado');
        }

        $agentId = $request->integer('agent_id');

        if ($ticket->agent_id === $agentId) {
            return redirect()->route('tickets.show', $ticket)->with('message', 'Sin cambios');
        }

        $ticket->agent_id = $agentId;
        $ticket->estado = TicketStatus::En_progreso;
        $ticket->save();

        return redirect()->route('tickets.show', $ticket)->with('message', 'Agente asignado correctamente');
    }
}
