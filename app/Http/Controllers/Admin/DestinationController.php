<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DestinationRequest;
use App\Models\Destination;
use App\Services\DestinationService;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    protected $destinationService;

    public function __construct(DestinationService $destinationService)
    {
        $this->destinationService = $destinationService;
    }

    /**
     * Display a listing of the destinations
     */
    public function index()
    {
        $destinations = Destination::orderBy('order')->get();
        return view('admin.home.destination.manageDestination', compact('destinations'));
    }

    /**
     * Show the form for creating a new destination
     */
    public function create()
    {
        return view('admin.home.destination.addDestination');
    }

    /**
     * Store a newly created destination
     */
    public function store(DestinationRequest $request)
    {
        try {
            $this->destinationService->create($request->validated());
            
            return redirect()
                ->route('admin.destination.index')
                ->with('success', 'Destination created successfully.');
                
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Failed to create destination. Please try again.');
        }
    }

    /**
     * Show the form for editing the specified destination
     */
    public function edit(Destination $destination)
    {
        return view('admin.home.editDestination', compact('destination'));
    }

    /**
     * Update the specified destination
     */
    public function update(DestinationRequest $request, Destination $destination)
    {
        try {
            $this->destinationService->update($destination, $request->validated());
            
            return redirect()
                ->route('admin.destination.index')
                ->with('success', 'Destination updated successfully.');
                
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Failed to update destination. Please try again.');
        }
    }

    /**
     * Remove the specified destination
     */
    public function destroy(Destination $destination)
    {
        try {
            $this->destinationService->delete($destination);
            
            return redirect()
                ->route('admin.destination.index')
                ->with('success', 'Destination deleted successfully.');
                
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete destination.');
        }
    }
}