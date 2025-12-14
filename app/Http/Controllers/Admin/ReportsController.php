<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\DocumentRequest;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ReportsController extends Controller
{
    public function index(Request $request)
    {
        $year = $request->get('year', date('Y'));
        $month = $request->get('month', date('m'));

        // Stats for cards
        $stats = [
            'totalUsers' => User::count(),
            'totalResidents' => User::where('role', 'user')->count(),
            'totalStaff' => User::whereIn('role', ['admin', 'superadmin'])->count(),
            'archivedAccounts' => User::onlyTrashed()->count(),
        ];

        // Population by Gender
        $populationByGender = [
            'male' => User::where('gender', 'Male')->count(),
            'female' => User::where('gender', 'Female')->count(),
        ];

        // Total Requests & Complaints for the selected month/year
        $startOfMonth = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $endOfMonth = Carbon::createFromDate($year, $month, 1)->endOfMonth();

        $requestsComplaints = [
            'documents' => DocumentRequest::whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
            'complaints' => Complaint::whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
        ];

        // Most Requested Document
        $documentTypes = [
            'Barangay Clearance' => DocumentRequest::where('document_type', 'Barangay Clearance')->whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
            'Barangay Certificate' => DocumentRequest::where('document_type', 'Barangay Certificate')->whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
            'Indigency' => DocumentRequest::where('document_type', 'Certificate of Indigency')->whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
            'Certificate of Residency' => DocumentRequest::where('document_type', 'Certificate of Residency')->whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
        ];

        // Request Status Summary
        $requestStatusSummary = [
            'pending' => DocumentRequest::where('status', 'pending')->whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
            'processing' => DocumentRequest::where('status', 'in progress')->whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
            'approved' => DocumentRequest::where('status', 'completed')->whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
        ];

        // Most Reported Complaints
        $complaintTypes = [
            'Noise Disturbances' => Complaint::where('complaint_type', 'Noise Disturbances')->whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
            'Illegal Parking' => Complaint::where('complaint_type', 'Illegal Parking')->whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
            'Improper Garbage Disposal' => Complaint::where('complaint_type', 'Improper Garbage Disposal')->whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
            'Others' => Complaint::where('complaint_type', 'Others')->whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
        ];

        // Complaints Status Summary
        $complaintsStatusSummary = [
            'pending' => Complaint::where('status', 'pending')->whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
            'investigating' => Complaint::where('status', 'in progress')->whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
            'resolved' => Complaint::where('status', 'completed')->whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
        ];

        $monthName = Carbon::createFromDate($year, $month, 1)->format('F');

        return view('admin.reports.index', compact(
            'stats',
            'populationByGender',
            'requestsComplaints',
            'documentTypes',
            'requestStatusSummary',
            'complaintTypes',
            'complaintsStatusSummary',
            'year',
            'monthName'
        ));
    }

    public function export(Request $request)
    {
        $year = $request->get('year', date('Y'));
        $month = $request->get('month', date('m'));
        $format = $request->get('format', 'pdf'); // pdf or excel, but for now pdf

        // Gather data similar to index
        $stats = [
            'totalUsers' => User::count(),
            'totalResidents' => User::where('role', 'user')->count(),
            'totalStaff' => User::whereIn('role', ['admin', 'superadmin'])->count(),
            'archivedAccounts' => User::onlyTrashed()->count(),
        ];

        $populationByGender = [
            'male' => User::where('gender', 'Male')->count(),
            'female' => User::where('gender', 'Female')->count(),
        ];

        $startOfMonth = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $endOfMonth = Carbon::createFromDate($year, $month, 1)->endOfMonth();

        $requestsComplaints = [
            'documents' => DocumentRequest::whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
            'complaints' => Complaint::whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
        ];

        $documentTypes = [
            'Barangay Clearance' => DocumentRequest::where('document_type', 'Barangay Clearance')->whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
            'Barangay Certificate' => DocumentRequest::where('document_type', 'Barangay Certificate')->whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
            'Indigency' => DocumentRequest::where('document_type', 'Certificate of Indigency')->whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
            'Certificate of Residency' => DocumentRequest::where('document_type', 'Certificate of Residency')->whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
        ];

        $requestStatusSummary = [
            'pending' => DocumentRequest::where('status', 'pending')->whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
            'processing' => DocumentRequest::where('status', 'in progress')->whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
            'approved' => DocumentRequest::where('status', 'completed')->whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
        ];

        $complaintTypes = [
            'Noise Disturbances' => Complaint::where('complaint_type', 'Noise Disturbances')->whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
            'Illegal Parking' => Complaint::where('complaint_type', 'Illegal Parking')->whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
            'Improper Garbage Disposal' => Complaint::where('complaint_type', 'Improper Garbage Disposal')->whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
            'Others' => Complaint::where('complaint_type', 'Others')->whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
        ];

        $complaintsStatusSummary = [
            'pending' => Complaint::where('status', 'pending')->whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
            'investigating' => Complaint::where('status', 'in progress')->whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
            'resolved' => Complaint::where('status', 'completed')->whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
        ];

        $monthName = Carbon::createFromDate($year, $month, 1)->format('F');

        $data = compact(
            'stats',
            'populationByGender',
            'requestsComplaints',
            'documentTypes',
            'requestStatusSummary',
            'complaintTypes',
            'complaintsStatusSummary',
            'year',
            'monthName'
        );

        if ($format == 'pdf') {
            $pdf = Pdf::loadView('admin.reports.pdf', $data);
            return $pdf->download('BARIS_Report_' . $year . '_' . $monthName . '.pdf');
        }

        // For excel, not implemented yet
        return response()->json(['message' => 'Excel export not implemented.']);
    }
}