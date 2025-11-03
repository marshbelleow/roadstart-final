<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SchoolPrice; // Make sure you are using your 'SchoolPrice' model

class SchoolPriceController extends Controller
{
    /**
     * Show all schools for the admin dropdown
     * This replaces your old 'index' and 'showPrices' methods.
     * * You must update your routes/web.php file to point to this method:
     * e.g., Route::get('/school-prices/{school?}', [SchoolPriceController::class, 'showPrices'])
     * ->name('admin.school-prices');
     */
    public function showPrices(SchoolPrice $school = null)
    {
        // 1. Get all schools for the navigation tabs
        $schools = SchoolPrice::orderBy('school_name')->get();
        
        // 2. Set the selected school
        $selectedSchool = $school; 
        
        // 3. If no school was passed in the URL (initial page load),
        //    and schools exist, default to the first one.
        if (!$selectedSchool && $schools->isNotEmpty()) {
            $selectedSchool = $schools->first();
        }
        
        // 4. Initialize summary data
        $summary = [
            'average' => 0,
            'lowest'  => 0,
            'highest' => 0,
        ];
        $packages_count = 0;

        // 5. If a school is selected, calculate its summary
        if ($selectedSchool) {
            // ✅ Include both car and motorcycle packages + theoretical + per hour
            $prices = [
                $selectedSchool->theoretical_car,
                $selectedSchool->theoretical_motorcycle,
                $selectedSchool->car_beginner,
                $selectedSchool->car_intermediate,
                $selectedSchool->car_advanced,
                $selectedSchool->car_defensive,
                $selectedSchool->car_per_hour,
                $selectedSchool->motor_beginner,
                $selectedSchool->motor_intermediate,
                $selectedSchool->motor_advanced,
                $selectedSchool->motor_defensive,
                $selectedSchool->motor_per_hour,
            ];

            // Filter out NULL or 0 values
            $validPrices = collect($prices)->filter(fn($price) => $price > 0);
            
            // Count *only* packages that have a price
            $packages_count = $validPrices->count();

            if ($validPrices->isNotEmpty()) {
                $summary['average'] = round($validPrices->avg(), 2);
                $summary['lowest']  = $validPrices->min();
                $summary['highest'] = $validPrices->max();
            }
        }

        // 6. Return the view with all necessary data
        return view('admin.school-prices', [
            'schools'        => $schools,
            'selectedSchool' => $selectedSchool,
            'summary'        => $summary,
            'packages_count' => $packages_count, // Pass count to the view
        ]);
    }

    /**
     * Fetch a single school's pricing details (AJAX)
     * This method is fine if you use it for something else.
     */
    public function show($id)
    {
        $school = SchoolPrice::find($id);

        if (!$school) {
            return response()->json(['error' => 'School not found'], 404);
        }

        return response()->json($school);
    }

    /**
     * Update pricing details
     * This method is fine.
     */
    public function update(Request $request, $id)
    {
        $school = SchoolPrice::find($id);

        if (!$school) {
            return redirect()->back()->with('error', 'School not found');
        }

        $school->update($request->all());

        return redirect()->back()->with('success', 'Prices updated successfully');
    }

    // This will be used by the user pricing page
    public function getPrices()
    {
        return response()->json(SchoolPrice::all());
    }

    public function updatePrice(Request $request)
{
    $school = SchoolPrice::find($request->school_id);

    if (!$school) {
        return response()->json(['error' => 'School not found'], 404);
    }

    // Map package name to column name
    $mapping = [
        'Theoretical (Car)' => 'theoretical_car',
        'Theoretical (Motorcycle)' => 'theoretical_motorcycle',
        'Beginner Package' => 'car_beginner',
        'Intermediate Package' => 'car_intermediate',
        'Advanced Package' => 'car_advanced',
        'Defensive Driving Package' => 'car_defensive',
        'Per Hour Lesson' => 'car_per_hour',
        'Beginner Motorcycle Package' => 'motor_beginner',
        'Intermediate Motorcycle Package' => 'motor_intermediate',
        'Advanced Motorcycle Package' => 'motor_advanced',
        'Defensive Riding Package' => 'motor_defensive',
        'Per Hour Ride' => 'motor_per_hour',
    ];

    $column = $mapping[$request->package_name] ?? null;
    if (!$column) {
        return response()->json(['error' => 'Invalid package name'], 400);
    }

    $school->update([$column => $request->price]);

    return response()->json(['success' => true]);
}

}
