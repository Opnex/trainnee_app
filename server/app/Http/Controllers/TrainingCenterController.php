<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trainee;
use App\Models\TrainingCenter;
use App\Models\User; // Added this import
use Illuminate\Support\Facades\Hash; // Added this import

class TrainingCenterController extends Controller
{
    public function index()
    {
        try {
            $user = auth()->user();
            $trainees = Trainee::with('training_center')->latest()->paginate(10);
            return response()->json([
                'success' => true,
                'data' => $trainees->items(),
                'current_page' => $trainees->currentPage(),
                'last_page' => $trainees->lastPage(),
                'per_page' => $trainees->perPage(),
                'total' => $trainees->total(),
            ], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        try {
            $user = auth()->user();
            $trainee = Trainee::with('training_center')->findOrFail($id);

            return response()->json(['success' => true, 'data' => $trainee], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 404);
        }
    }

    public function store(Request $request)
    {
        try {
            $user = auth()->user();
            
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'skill' => 'required|integer|min:0|max:100',
                'bio' => 'required|string|min:20|max:100',
                'training_center_id' => 'required|exists:training_centers,id',
            ]);

            // Create a new user account for the trainee
            $newUser = User::create([
                'name' => $validatedData['name'],
                'email' => $this->generateUniqueEmail($validatedData['name']),
                'password' => Hash::make('password123'), // Default password
            ]);

            // Create trainee profile linked to the new user
            $validatedData['user_id'] = $newUser->id;
            $trainee = Trainee::create($validatedData);

            \Log::info('New trainee created', [
                'user_id' => $newUser->id,
                'trainee_id' => $trainee->id,
                'created_by' => $user->id
            ]);

            return response()->json([
                'success' => true, 
                'data' => $trainee->load('training_center'),
                'message' => 'Trainee created successfully with user account'
            ], 201);
        } catch (\Exception $e) {
            \Log::error('Failed to create trainee', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }

    private function generateUniqueEmail($name)
    {
        $baseEmail = strtolower(str_replace(' ', '.', $name)) . '@trainee.com';
        $email = $baseEmail;
        $counter = 1;
        
        while (User::where('email', $email)->exists()) {
            $email = strtolower(str_replace(' ', '.', $name)) . '.' . $counter . '@trainee.com';
            $counter++;
        }
        
        return $email;
    }

    public function update(Request $request, $id)
    {
        try {
            $user = auth()->user();
            
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'skill' => 'required|integer|min:0|max:100',
                'bio' => 'required|string|min:20|max:100',
                'training_center_id' => 'required|exists:training_centers,id',
            ]);

            $trainee = Trainee::findOrFail($id);
            
            // Update trainee data
            $trainee->update($validatedData);
            
            // Update the corresponding user's name
            $trainee->user->update(['name' => $validatedData['name']]);

            return response()->json(['success' => true, 'message' => 'Trainee updated successfully.'], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update trainee: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $user = auth()->user();
            $trainee = Trainee::findOrFail($id);

            // Delete the associated user account
            $trainee->user->delete();
            
            // The trainee will be deleted automatically due to foreign key cascade

            return response()->json(['success' => true, 'message' => 'Trainee deleted successfully.'], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete trainee: ' . $e->getMessage()
            ], 500);
        }
    }

    public function listTrainingCenters()
    {
        try {
            \Log::info('Training centers API called');
            
            $trainingCenters = TrainingCenter::all();
            \Log::info('Training centers loaded:', ['count' => $trainingCenters->count(), 'data' => $trainingCenters->toArray()]);
            
            $response = [
                'success' => true,
                'data' => $trainingCenters
            ];
            
            \Log::info('Sending response:', $response);
            return response()->json($response);
        } catch (\Exception $e) {
            \Log::error('Error loading training centers:', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to load training centers: ' . $e->getMessage()
            ], 500);
        }
    }
}