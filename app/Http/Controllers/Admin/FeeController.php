<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fee;
use App\Models\FeePayment;
use App\Models\Student;
use App\Models\Term;
use Illuminate\Http\Request;

class FeeController extends Controller
{
    public function index()
    {
        $school = config('app.current_school');
        $fees = Fee::whereHas('student.user', function($q) use ($school) {
            $q->where('school_id', $school->id);
        })->with('student.user', 'term')->paginate(20);
        
        return view('admin.fees.index', compact('fees'));
    }

    public function bulkCreate(Request $request)
    {
        $school = config('app.current_school');
        
        $validated = $request->validate([
            'term_id' => 'required|exists:terms,id',
            'fee_type' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'due_date' => 'nullable|date',
            'class_id' => 'nullable|exists:classes,id',
        ]);

        $query = Student::whereHas('user', function($q) use ($school) {
            $q->where('school_id', $school->id);
        });

        if ($validated['class_id']) {
            $query->where('class_id', $validated['class_id']);
        }

        $students = $query->get();

        foreach ($students as $student) {
            Fee::firstOrCreate(
                [
                    'student_id' => $student->id,
                    'term_id' => $validated['term_id'],
                    'fee_type' => $validated['fee_type'],
                ],
                [
                    'amount' => $validated['amount'],
                    'due_date' => $validated['due_date'],
                    'status' => 'pending',
                ]
            );
        }

        return back()->with('success', 'Fees created successfully for ' . count($students) . ' students');
    }

    public function recordPayment(Request $request, Fee $fee)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|string',
            'payment_date' => 'required|date',
            'remarks' => 'nullable|string',
        ]);

        $amount_paid = $fee->amount_paid + $validated['amount'];
        $status = $amount_paid >= $fee->amount ? 'paid' : ($amount_paid > 0 ? 'partial' : 'pending');

        $fee->update([
            'amount_paid' => $amount_paid,
            'status' => $status,
        ]);

        FeePayment::create([
            'fee_id' => $fee->id,
            'amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'],
            'payment_date' => $validated['payment_date'],
            'receipt_number' => 'RCP-' . date('YmdHis'),
            'remarks' => $validated['remarks'],
        ]);

        return back()->with('success', 'Payment recorded successfully');
    }
}
