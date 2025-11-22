<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AttendeeResource;
use App\Http\Traits\CanLoadRelationships;
use App\Models\Attendee;
use App\Models\Event;
use Illuminate\Http\Request;

class AttendeeController extends Controller
{
    use CanLoadRelationships;
    private $relations = ['user'];

    public function __construct()
    {
        $this->middleware('auth:sanctum')->except(['index','show', 'update']);
        $this->middleware('throttle:60, 1')
            ->only('stor', 'destroy');
        $this->authorizeResource(Attendee::class, 'attendee');
    }
    
    public function index(Event $event)
    {
        $query = $this->loadRelationships(
            // Attendee::query()
            $event->attendees()->latest()
        );

        return AttendeeResource::collection(
            $query->latest()->paginate(10)
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Event $event)
    {
        $attendee = $event->attendees()->create([
            'user_id' => $request->user()->user_id,
        ]);

        return new AttendeeResource($this->LoadRelationships($attendee));
    }

    /**
     * Display the specified resource.
     */
    public function show(Event $event, Attendee $attendee)
    {
        return new AttendeeResource($this->LoadRelationships($attendee));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Event $event, Attendee $attendee)
    {
        $attendee->delete();

        return response(status: 204);
    }
}
