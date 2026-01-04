<?php

namespace App\Http\Controllers;

use App\Models\OrderMaster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

/**
 * Order Summary Reports Controller
 * 
 * Handles order summary reports including LDD/RFI wise pending summaries
 * and buyer month wise pivot reports with export functionality.
 * 
 * @package App\Http\Controllers
 * @author Norban Group
 * @version 1.0
 */
class OrderSummaryReportsController extends Controller
{
    /**
     * Display the reports dashboard
     */
    public function index()
    {
        return view('order_summary.reports.index');
    }

    /**
     * LDD wise Summary Reports
     */
    public function lddSummary(Request $request)
    {
        $reportType = $request->get('type', 'fabric_booking_pending');
        $dateFrom = $request->get('date_from', Carbon::now()->toDateString());
        $dateTo = $request->get('date_to', Carbon::now()->addDays(30)->toDateString());
        
        $data = [];
        
        switch ($reportType) {
            case 'fabric_booking_pending':
                $data = $this->fabricBookingPendingLDD($dateFrom, $dateTo, $request);
                break;
            case 'trims_booking_pending':
                $data = $this->trimsBookingPendingLDD($dateFrom, $dateTo, $request);
                break;
            case 'base_hanger_pending':
                $data = $this->baseHangerPendingLDD($dateFrom, $dateTo, $request);
                break;
            case 'black_seal_pending':
                $data = $this->blackSealPendingLDD($dateFrom, $dateTo, $request);
                break;
            case 'ffp_gss_pending':
                $data = $this->ffpGssPendingLDD($dateFrom, $dateTo, $request);
                break;
        }

        if ($request->ajax()) {
            return response()->json($data);
        }

        return view('order_summary.reports.ldd_summary', compact('data', 'reportType', 'dateFrom', 'dateTo'));
    }

    /**
     * RFI wise Summary Reports
     */
    public function rfiSummary(Request $request)
    {
        $reportType = $request->get('type', 'trims_booking_pending');
        $dateFrom = $request->get('date_from', '2025-01-01');
        $dateTo = $request->get('date_to', '2027-12-31');
        
        $data = [];
        
        switch ($reportType) {
            case 'fabric_booking_pending':
                $data = $this->fabricBookingPendingRFI($dateFrom, $dateTo, $request);
                break;
            case 'trims_booking_pending':
                $data = $this->trimsBookingPendingRFI($dateFrom, $dateTo, $request);
                break;
            case 'base_hanger_pending':
                $data = $this->baseHangerPendingRFI($dateFrom, $dateTo, $request);
                break;
            case 'black_seal_pending':
                $data = $this->blackSealPendingRFI($dateFrom, $dateTo, $request);
                break;
            case 'ffp_gss_pending':
                $data = $this->ffpGssPendingRFI($dateFrom, $dateTo, $request);
                break;
        }

        if ($request->ajax()) {
            return response()->json($data);
        }

        return view('order_summary.reports.rfi_summary', compact('data', 'reportType', 'dateFrom', 'dateTo'));
    }

    /**
     * Buyer Month wise Pivot Report (LDD based)
     */
    public function buyerMonthWiseLDD(Request $request)
    {
        try {
            $dateFrom = $request->get('date_from', Carbon::now()->subYear()->startOfMonth()->toDateString());
            $dateTo = $request->get('date_to', Carbon::now()->addYear()->endOfMonth()->toDateString());
            
            $data = $this->generateBuyerMonthPivot('po_wise_ldd_etd', $dateFrom, $dateTo, $request);
            
            if ($request->ajax()) {
                return response()->json($data);
            }
            
            return view('order_summary.reports.buyer_month_wise', compact('data', 'dateFrom', 'dateTo'))->with([
                'reportType' => 'LDD',
                'dateField' => 'po_wise_ldd_etd'
            ]);
        } catch (\Exception $e) {
            \Log::error('LDD Pivot Error:', ['error' => $e->getMessage()]);
            
            if ($request->ajax()) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
            
            return back()->with('error', 'Failed to load report: ' . $e->getMessage());
        }
    }

    /**
     * Buyer Month wise Pivot Report (RFI based)
     */
    public function buyerMonthWiseRFI(Request $request)
    {
        try {
            $dateFrom = $request->get('date_from', Carbon::now()->subYear()->startOfMonth()->toDateString());
            $dateTo = $request->get('date_to', Carbon::now()->addYear()->endOfMonth()->toDateString());
            
            $data = $this->generateBuyerMonthPivot('po_wise_rfi_sd', $dateFrom, $dateTo, $request);
            
            if ($request->ajax()) {
                return response()->json($data);
            }
            
            return view('order_summary.reports.buyer_month_wise', compact('data', 'dateFrom', 'dateTo'))->with([
                'reportType' => 'RFI', 
                'dateField' => 'po_wise_rfi_sd'
            ]);
        } catch (\Exception $e) {
            \Log::error('RFI Pivot Error:', ['error' => $e->getMessage()]);
            
            if ($request->ajax()) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
            
            return back()->with('error', 'Failed to load report: ' . $e->getMessage());
        }
    }

    // ===============================
    // LDD wise Pending Methods
    // ===============================

    /**
     * Fabric Booking Pending Summary (LDD wise)
     */
    private function fabricBookingPendingLDD($dateFrom, $dateTo, $request)
    {
        $query = OrderMaster::select([
            'id', 'buyer', 'item', 'style_number_name', 'job_no', 'po_number',
            'po_wise_ldd_etd', 'fabric_booking_date', 'fabric_status', 'shipment_status',
            'quantity_pcs', 'fob_value'
        ])
        ->whereBetween('po_wise_ldd_etd', [$dateFrom, $dateTo])
        ->where(function($q) {
            // Include orders where fabric is either not booked yet or not in final status
            $q->whereNull('fabric_booking_date')
              ->orWhere('fabric_status', 'Required')
              ->orWhere('fabric_status', 'Pending')
              ->orWhere('fabric_status', 'In Progress')
              ->orWhere('fabric_status', 'Delayed');
        });

        // Apply additional filters
        if ($request->filled('buyer')) {
            $query->whereIn('buyer', $request->buyer);
        }
        if ($request->filled('item')) {
            $query->whereIn('item', $request->item);
        }

        $results = $query->orderBy('po_wise_ldd_etd', 'asc')->get();

        return $results->map(function($item) {
            $item->days_to_ldd = $this->calculateDays($item->po_wise_ldd_etd);
            $item->urgency_level = $this->getUrgencyLevel($item->days_to_ldd);
            $item->pending_type = $item->fabric_booking_date ? 'Status Pending' : 'Booking Pending';
            return $item;
        });
    }

    /**
     * Trims Booking Pending Summary (LDD wise)
     */
    private function trimsBookingPendingLDD($dateFrom, $dateTo, $request)
    {
        $query = OrderMaster::select([
            'id', 'buyer', 'item', 'style_number_name', 'job_no', 'po_number',
            'po_wise_ldd_etd', 'trims_booking_date', 'trims_status', 'shipment_status',
            'quantity_pcs', 'fob_value'
        ])
        ->whereBetween('po_wise_ldd_etd', [$dateFrom, $dateTo])
        ->where(function($q) {
            $q->whereNull('trims_booking_date')
              ->orWhereIn('trims_status', ['Pending', 'Required', 'In Progress', 'Delayed', 'Booked'])
              ->orWhere('trims_status', 'NOT LIKE', 'In Stock');
        })
        ->where(function($q) {
            // Only include pending shipments, exclude shipped out orders
            $q->where('shipment_status', 'Shipment Pending')
              ->orWhereNull('shipment_status');
        });

        // Apply additional filters
        if ($request->filled('buyer')) {
            $query->whereIn('buyer', $request->buyer);
        }
        if ($request->filled('item')) {
            $query->whereIn('item', $request->item);
        }

        $results = $query->orderBy('po_wise_ldd_etd', 'asc')->get();

        return $results->map(function($item) {
            $item->days_to_ldd = $this->calculateDays($item->po_wise_ldd_etd);
            $item->urgency_level = $this->getUrgencyLevel($item->days_to_ldd);
            $item->pending_type = $item->trims_booking_date ? 'Status Pending' : 'Booking Pending';
            return $item;
        });
    }

    /**
     * Base Hanger/Fabric Pending Summary (LDD wise)
     */
    private function baseHangerPendingLDD($dateFrom, $dateTo, $request)
    {
        $query = OrderMaster::select([
            'id', 'buyer', 'item', 'style_number_name', 'job_no', 'po_number',
            'po_wise_ldd_etd', 'base_hanger_submit_date', 'base_hanger_approv_date', 'base_hanger_status', 'shipment_status',
            'quantity_pcs', 'fob_value'
        ])
        ->whereBetween('po_wise_ldd_etd', [$dateFrom, $dateTo])
        ->where(function($q) {
            $q->whereNull('base_hanger_submit_date')
              ->orWhere(function($subQ) {
                  $subQ->whereNotNull('base_hanger_submit_date')
                       ->whereNull('base_hanger_approv_date');
              })
              ->orWhereIn('base_hanger_status', ['Pending', 'In Progress', 'Delayed', 'Required']);
        });

        // Apply additional filters
        if ($request->filled('buyer')) {
            $query->whereIn('buyer', $request->buyer);
        }

        $results = $query->orderBy('po_wise_ldd_etd', 'asc')->get();

        return $results->map(function($item) {
            $item->days_to_ldd = $this->calculateDays($item->po_wise_ldd_etd);
            $item->urgency_level = $this->getUrgencyLevel($item->days_to_ldd);
            
            if (!$item->base_hanger_submit_date) {
                $item->pending_type = 'Submission Pending';
            } elseif (!$item->base_hanger_approv_date) {
                $item->pending_type = 'Approval Pending';
            } else {
                $item->pending_type = 'Completed';
            }
            
            return $item;
        });
    }

    /**
     * Black Seal/Fit Sample Pending Summary (LDD wise)
     */
    private function blackSealPendingLDD($dateFrom, $dateTo, $request)
    {
        $query = OrderMaster::select([
            'id', 'buyer', 'item', 'style_number_name', 'job_no', 'po_number',
            'po_wise_ldd_etd', 'black_ss_fit_submit_date', 'black_ss_fit_approv_date', 'black_ss_fit_status', 'shipment_status',
            'quantity_pcs', 'fob_value'
        ])
        ->whereBetween('po_wise_ldd_etd', [$dateFrom, $dateTo])
        ->where(function($q) {
            $q->whereNull('black_ss_fit_submit_date')
              ->orWhere(function($subQ) {
                  $subQ->whereNotNull('black_ss_fit_submit_date')
                       ->whereNull('black_ss_fit_approv_date');
              })
              ->orWhereIn('black_ss_fit_status', ['Pending', 'Measurement Pending', 'In Progress', 'Delayed', 'Required']);
        });

        // Apply additional filters
        if ($request->filled('buyer')) {
            $query->whereIn('buyer', $request->buyer);
        }

        $results = $query->orderBy('po_wise_ldd_etd', 'asc')->get();

        return $results->map(function($item) {
            $item->days_to_ldd = $this->calculateDays($item->po_wise_ldd_etd);
            $item->urgency_level = $this->getUrgencyLevel($item->days_to_ldd);
            
            if (!$item->black_ss_fit_submit_date) {
                $item->pending_type = 'Submission Pending';
            } elseif (!$item->black_ss_fit_approv_date) {
                $item->pending_type = 'Approval Pending';
            } else {
                $item->pending_type = 'Completed';
            }
            
            return $item;
        });
    }

    /**
     * FFP/GSS Sample Pending Summary (LDD wise)
     */
    private function ffpGssPendingLDD($dateFrom, $dateTo, $request)
    {
        $query = OrderMaster::select([
            'id', 'buyer', 'item', 'style_number_name', 'job_no', 'po_number',
            'po_wise_ldd_etd', 'gss_pp_submit_date', 'gss_pp_comments_date', 'gss_pp_status', 'shipment_status',
            'ffp_date', 'ffp_status', 'quantity_pcs', 'fob_value'
        ])
        ->whereBetween('po_wise_ldd_etd', [$dateFrom, $dateTo])
        ->where(function($q) {
            $q->whereNull('gss_pp_submit_date')
              ->orWhere(function($subQ) {
                  $subQ->whereNotNull('gss_pp_submit_date')
                       ->whereNull('gss_pp_comments_date');
              })
              ->orWhereIn('ffp_status', ['Pending', 'Not Started', 'In Progress', 'Required', 'Delayed']);
        });

        // Apply additional filters
        if ($request->filled('buyer')) {
            $query->whereIn('buyer', $request->buyer);
        }

        $results = $query->orderBy('po_wise_ldd_etd', 'asc')->get();

        return $results->map(function($item) {
            $item->days_to_ldd = $this->calculateDays($item->po_wise_ldd_etd);
            $item->urgency_level = $this->getUrgencyLevel($item->days_to_ldd);
            
            if (!$item->gss_pp_submit_date) {
                $item->pending_type = 'GSS Submission Pending';
            } elseif (!$item->gss_pp_comments_date) {
                $item->pending_type = 'GSS Comments Pending';
            } elseif (in_array($item->ffp_status, ['Pending', 'In Progress'])) {
                $item->pending_type = 'FFP Pending';
            } else {
                $item->pending_type = 'Completed';
            }
            
            return $item;
        });
    }

    // ===============================
    // RFI wise Pending Methods
    // ===============================

    /**
     * Fabric Booking Pending Summary (RFI wise)
     */
    private function fabricBookingPendingRFI($dateFrom, $dateTo, $request)
    {
        $query = OrderMaster::select([
            'id', 'buyer', 'item', 'style_number_name', 'job_no', 'po_number',
            'po_wise_rfi_sd', 'fabric_booking_date', 'fabric_status', 'shipment_status',
            'quantity_pcs', 'fob_value'
        ])
        ->whereBetween('po_wise_rfi_sd', [$dateFrom, $dateTo])
        ->where(function($q) {
            $q->whereNull('fabric_booking_date')
              ->orWhereIn('fabric_status', ['Pending', 'Required', 'In Progress', 'Delayed', 'Booked'])
              ->orWhere('fabric_status', '!=', 'In Stock');
        })
        ->where(function($q) {
            // Only include pending shipments, exclude shipped out orders
            $q->where('shipment_status', 'Shipment Pending')
              ->orWhereNull('shipment_status');
        });

        // Apply additional filters
        if ($request->filled('buyer')) {
            $query->whereIn('buyer', $request->buyer);
        }

        $results = $query->orderBy('po_wise_rfi_sd', 'asc')->get();

        return $results->map(function($item) {
            $item->days_to_rfi = $this->calculateDays($item->po_wise_rfi_sd);
            $item->urgency_level = $this->getUrgencyLevel($item->days_to_rfi);
            $item->pending_type = $item->fabric_booking_date ? 'Status Pending' : 'Booking Pending';
            return $item;
        });
    }

    /**
     * Similar methods for other RFI reports...
     */
    /**
     * Trims Booking Pending Summary (RFI wise)
     */
    private function trimsBookingPendingRFI($dateFrom, $dateTo, $request)
    {
        $query = OrderMaster::select([
            'id', 'buyer', 'item', 'style_number_name', 'job_no', 'po_number',
            'po_wise_rfi_sd', 'trims_booking_date', 'trims_status', 'shipment_status',
            'quantity_pcs', 'fob_value'
        ])
        ->whereBetween('po_wise_rfi_sd', [$dateFrom, $dateTo])
        ->where(function($q) {
            $q->whereNull('trims_booking_date')
              ->orWhereIn('trims_status', ['Pending', 'Required', 'In Progress', 'Delayed', 'Booked'])
              ->orWhere('trims_status', 'NOT LIKE', 'In Stock');
        })
        ->where(function($q) {
            // Only include pending shipments, exclude shipped out orders
            $q->where('shipment_status', 'Shipment Pending')
              ->orWhereNull('shipment_status');
        });

        // Apply additional filters
        if ($request->filled('buyer')) {
            $query->whereIn('buyer', $request->buyer);
        }
        if ($request->filled('item')) {
            $query->whereIn('item', $request->item);
        }

        $results = $query->orderBy('po_wise_rfi_sd', 'asc')->get();

        return $results->map(function($item) {
            $item->days_to_rfi = $this->calculateDays($item->po_wise_rfi_sd);
            $item->urgency_level = $this->getUrgencyLevel($item->days_to_rfi);
            $item->pending_type = $item->trims_booking_date ? 'Status Pending' : 'Booking Pending';
            return $item;
        });
    }

    private function baseHangerPendingRFI($dateFrom, $dateTo, $request)
    {
        $query = OrderMaster::select([
            'id', 'buyer', 'item', 'style_number_name', 'job_no', 'po_number',
            'po_wise_rfi_sd', 'base_hanger_status', 'shipment_status',
            'quantity_pcs', 'fob_value'
        ])
        ->whereBetween('po_wise_rfi_sd', [$dateFrom, $dateTo])
        ->whereIn('base_hanger_status', ['Pending', 'Required', 'In Progress', 'Measurement Pending'])
        ->where(function($q) {
            // Only include pending shipments, exclude shipped out orders
            $q->where('shipment_status', 'Shipment Pending')
              ->orWhereNull('shipment_status');
        });

        // Apply additional filters
        if ($request->filled('buyer')) {
            $query->whereIn('buyer', $request->buyer);
        }
        if ($request->filled('item')) {
            $query->whereIn('item', $request->item);
        }

        $results = $query->orderBy('po_wise_rfi_sd', 'asc')->get();

        return $results->map(function($item) {
            $item->days_to_rfi = $this->calculateDays($item->po_wise_rfi_sd);
            $item->urgency_level = $this->getUrgencyLevel($item->days_to_rfi);
            $item->pending_type = 'Base Hanger Pending';
            return $item;
        });
    }

    private function blackSealPendingRFI($dateFrom, $dateTo, $request)
    {
        $query = OrderMaster::select([
            'id', 'buyer', 'item', 'style_number_name', 'job_no', 'po_number',
            'po_wise_rfi_sd', 'black_seal_status', 'shipment_status',
            'quantity_pcs', 'fob_value'
        ])
        ->whereBetween('po_wise_rfi_sd', [$dateFrom, $dateTo])
        ->whereIn('black_seal_status', ['Pending', 'Required', 'Measurement Pending', 'In Progress'])
        ->where(function($q) {
            // Only include pending shipments, exclude shipped out orders
            $q->where('shipment_status', 'Shipment Pending')
              ->orWhereNull('shipment_status');
        });

        // Apply additional filters
        if ($request->filled('buyer')) {
            $query->whereIn('buyer', $request->buyer);
        }
        if ($request->filled('item')) {
            $query->whereIn('item', $request->item);
        }

        $results = $query->orderBy('po_wise_rfi_sd', 'asc')->get();

        return $results->map(function($item) {
            $item->days_to_rfi = $this->calculateDays($item->po_wise_rfi_sd);
            $item->urgency_level = $this->getUrgencyLevel($item->days_to_rfi);
            $item->pending_type = 'Black Seal Pending';
            return $item;
        });
    }

    private function ffpGssPendingRFI($dateFrom, $dateTo, $request)
    {
        $query = OrderMaster::select([
            'id', 'buyer', 'item', 'style_number_name', 'job_no', 'po_number',
            'po_wise_rfi_sd', 'ffp_gss_status', 'shipment_status',
            'quantity_pcs', 'fob_value'
        ])
        ->whereBetween('po_wise_rfi_sd', [$dateFrom, $dateTo])
        ->whereIn('ffp_gss_status', ['Not Started', 'Pending', 'In Progress', 'Required'])
        ->where(function($q) {
            // Only include pending shipments, exclude shipped out orders
            $q->where('shipment_status', 'Shipment Pending')
              ->orWhereNull('shipment_status');
        });

        // Apply additional filters
        if ($request->filled('buyer')) {
            $query->whereIn('buyer', $request->buyer);
        }
        if ($request->filled('item')) {
            $query->whereIn('item', $request->item);
        }

        $results = $query->orderBy('po_wise_rfi_sd', 'asc')->get();

        return $results->map(function($item) {
            $item->days_to_rfi = $this->calculateDays($item->po_wise_rfi_sd);
            $item->urgency_level = $this->getUrgencyLevel($item->days_to_rfi);
            $item->pending_type = 'FFP/GSS Pending';
            return $item;
        });
    }

    // ===============================
    // Helper Methods
    // ===============================
    
    /**
     * Calculate days difference and return integer
     */
    private function calculateDays($targetDate)
    {
        if (!$targetDate) {
            return null;
        }
        
        try {
            $days = Carbon::parse($targetDate)->diffInDays(Carbon::now(), false);
            return (int) round($days);
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Generate Buyer Month wise Pivot Data
     */
    private function generateBuyerMonthPivot($dateField, $dateFrom, $dateTo, $request)
    {
        $query = OrderMaster::select([
            'buyer', 'department', 'brand', 'item',
            $dateField . ' as target_date',
            'quantity_pcs', 'fob_value', 'style_number_name', 'shipment_status'
        ])
        ->whereBetween($dateField, [$dateFrom, $dateTo])
        ->whereNotNull($dateField);

        // Apply filters using correct column names
        if ($request->filled('buyer') && $request->buyer !== 'All Buyers' && !empty($request->buyer)) {
            $buyers = is_array($request->buyer) ? $request->buyer : [$request->buyer];
            $query->whereIn('buyer', $buyers);
        }
        if ($request->filled('department') && $request->department !== 'All Departments' && !empty($request->department)) {
            $departments = is_array($request->department) ? $request->department : [$request->department];
            $query->whereIn('department', $departments);
        }

        $rawData = $query->get();

        // Calculate final totals with proper keys
        $totals = [
            'order_qty' => 0,
            'number_of_style' => 0,
            'order_value' => 0,
            // Add aliases for compatibility
            'total_orders' => 0,
            'total_quantity' => 0,
            'total_styles' => 0,
            'total_value' => 0
        ];

        foreach ($rawData as $row) {
            // Aggregate data
            $qty = (int)($row->quantity_pcs ?? 0);
            $value = (float)($row->fob_value ?? 0);
            
            $totals['order_qty'] += $qty;
            $totals['order_value'] += $value;
        }
        
        // Count total unique styles
        $allStyles = [];
        foreach ($rawData as $row) {
            if ($row->style_number_name && !in_array($row->style_number_name, $allStyles)) {
                $allStyles[] = $row->style_number_name;
            }
        }
        $totals['number_of_style'] = count($allStyles);
        
        // Set aliases
        $totals['total_orders'] = $totals['order_qty']; 
        $totals['total_quantity'] = $totals['order_qty'];
        $totals['total_styles'] = $totals['number_of_style'];
        $totals['total_value'] = $totals['order_value'];

        // Group data by buyer and department
        $pivotData = [];
        $months = [];

        foreach ($rawData as $row) {
            if (!$row->target_date) continue;
            
            $monthYear = Carbon::parse($row->target_date)->format('Y-m');
            $monthLabel = Carbon::parse($row->target_date)->format('M Y');
            
            // Track months
            if (!in_array($monthYear, $months)) {
                $months[] = $monthYear;
            }

            // Group by buyer and department
            $buyerKey = $row->buyer ?: 'Unknown';
            $deptKey = $row->department ?: 'No Dept';
            $groupKey = $buyerKey;
            
            if (!isset($pivotData[$groupKey])) {
                $pivotData[$groupKey] = [
                    'buyer' => $buyerKey,
                    'departments' => [],
                    'totals' => ['order_qty' => 0, 'number_of_style' => 0, 'order_value' => 0]
                ];
            }

            if (!isset($pivotData[$groupKey]['departments'][$deptKey])) {
                $pivotData[$groupKey]['departments'][$deptKey] = [
                    'department' => $deptKey,
                    'months' => [],
                    'totals' => ['order_qty' => 0, 'number_of_style' => 0, 'order_value' => 0]
                ];
            }

            if (!isset($pivotData[$groupKey]['departments'][$deptKey]['months'][$monthYear])) {
                $pivotData[$groupKey]['departments'][$deptKey]['months'][$monthYear] = [
                    'order_qty' => 0,
                    'number_of_style' => 0,
                    'order_value' => 0,
                    'styles' => []
                ];
            }

            // Aggregate data
            $qty = (int)($row->quantity_pcs ?? 0);
            $value = (float)($row->fob_value ?? 0);
            $style = $row->style_number_name;

            // Month level
            $pivotData[$groupKey]['departments'][$deptKey]['months'][$monthYear]['order_qty'] += $qty;
            $pivotData[$groupKey]['departments'][$deptKey]['months'][$monthYear]['order_value'] += $value;
            if ($style && !in_array($style, $pivotData[$groupKey]['departments'][$deptKey]['months'][$monthYear]['styles'])) {
                $pivotData[$groupKey]['departments'][$deptKey]['months'][$monthYear]['styles'][] = $style;
            }

            // Department level
            $pivotData[$groupKey]['departments'][$deptKey]['totals']['order_qty'] += $qty;
            $pivotData[$groupKey]['departments'][$deptKey]['totals']['order_value'] += $value;

            // Buyer level  
            $pivotData[$groupKey]['totals']['order_qty'] += $qty;
            $pivotData[$groupKey]['totals']['order_value'] += $value;
        }

        // Calculate number of styles for each month/dept/buyer
        foreach ($pivotData as &$buyerData) {
            $buyerStyles = [];
            foreach ($buyerData['departments'] as &$deptData) {
                $deptStyles = [];
                foreach ($deptData['months'] as &$monthData) {
                    $monthData['number_of_style'] = count($monthData['styles']);
                    $deptStyles = array_merge($deptStyles, $monthData['styles']);
                }
                $deptData['totals']['number_of_style'] = count(array_unique($deptStyles));
                $buyerStyles = array_merge($buyerStyles, $deptStyles);
            }
            $buyerData['totals']['number_of_style'] = count(array_unique($buyerStyles));
        }

        // Count total unique styles
        $allStyles = [];
        foreach ($rawData as $row) {
            if ($row->style_number_name && !in_array($row->style_number_name, $allStyles)) {
                $allStyles[] = $row->style_number_name;
            }
        }
        $totals['number_of_style'] = count($allStyles);

        // Sort months
        sort($months);
        
        // Convert to month labels
        $monthLabels = array_map(function($monthYear) {
            return Carbon::createFromFormat('Y-m', $monthYear)->format('M Y');
        }, $months);

        return [
            'pivot_data' => $pivotData,
            'months' => $months,
            'month_labels' => $monthLabels,
            'totals' => $totals
        ];
    }

    /**
     * Get urgency level based on days to deadline
     */
    private function getUrgencyLevel($days)
    {
        if ($days <= 0) {
            return 'overdue'; // 🔴 Overdue
        } elseif ($days <= 3) {
            return 'urgent'; // 🔴 Urgent
        } elseif ($days <= 7) {
            return 'warning'; // 🟡 Warning
        } else {
            return 'normal'; // 🟢 Normal
        }
    }

    /**
     * Export report data
     */
    public function export(Request $request, $type)
    {
        try {
            // Determine which report to export based on URL or request parameter
            $reportType = $request->get('report_type', 'ldd-summary');
            
            // Get the data and process based on report type
            switch ($reportType) {
                case 'ldd_wise':
                case 'ldd-summary':
                    // Call the main LDD summary method
                    $data = $this->getLDDData($request);
                    $filename = 'ldd_pending_summary';
                    $reportTypeKey = 'ldd';
                    break;
                    
                case 'rfi_wise':
                case 'rfi-summary':
                    // Call the main RFI summary method
                    $data = $this->getRFIData($request);
                    $filename = 'rfi_pending_summary';
                    $reportTypeKey = 'rfi';
                    break;
                    
                case 'buyer_month_wise':
                case 'buyer-month-wise':
                    return $this->exportBuyerMonthWise($request, $type);
                    break;
                    
                default:
                    return response()->json(['error' => 'Invalid report type: ' . $reportType], 400);
            }
            
            if (empty($data) || count($data) === 0) {
                return response()->json(['error' => 'No data found for export'], 404);
            }

            // Calculate urgency stats for PDF
            $urgencyStats = [
                'overdue' => 0,
                'urgent' => 0,  
                'warning' => 0,
                'normal' => 0
            ];
            
            foreach ($data as $row) {
                $targetDate = ($reportTypeKey === 'ldd') ? $row->po_wise_ldd_etd : $row->po_wise_rfi_sd;
                $days = $this->calculateDays($targetDate);
                if ($days > 365) {
                    $urgencyStats['overdue']++;
                } elseif ($days > 180) {
                    $urgencyStats['urgent']++;
                } elseif ($days > 90) {
                    $urgencyStats['warning']++;
                } else {
                    $urgencyStats['normal']++;
                }
            }
            
            if ($type === 'excel') {
                return $this->exportPendingToCSV($data, $filename, $reportTypeKey);
            } elseif ($type === 'pdf') {
                return $this->exportPendingToPDF($data, $filename, $reportTypeKey, $urgencyStats);
            }
            
            return response()->json(['error' => 'Invalid export type'], 400);
            
        } catch (\Exception $e) {
            \Log::error('Export Error: ' . $e->getMessage());
            \Log::error('Export Error Trace: ' . $e->getTraceAsString());
            return response()->json(['error' => 'Export failed: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Get LDD Data for export
     */
    private function getLDDData($request)
    {
        $reportType = $request->get('type', 'fabric_booking_pending');
        $dateFrom = $request->get('date_from', '2025-01-01');
        $dateTo = $request->get('date_to', '2027-12-31');
        
        switch ($reportType) {
            case 'fabric_booking_pending':
                return $this->fabricBookingPendingLDD($dateFrom, $dateTo, $request);
            case 'trims_booking_pending':
                return $this->trimsBookingPendingLDD($dateFrom, $dateTo, $request);
            case 'base_hanger_pending':
                return $this->baseHangerPendingLDD($dateFrom, $dateTo, $request);
            case 'black_seal_pending':
                return $this->blackSealPendingLDD($dateFrom, $dateTo, $request);
            case 'ffp_gss_pending':
                return $this->ffpGssPendingLDD($dateFrom, $dateTo, $request);
            default:
                return $this->trimsBookingPendingLDD($dateFrom, $dateTo, $request);
        }
    }

    /**
     * Get RFI Data for export
     */
    private function getRFIData($request)
    {
        $reportType = $request->get('type', 'trims_booking_pending');
        $dateFrom = $request->get('date_from', '2025-01-01');
        $dateTo = $request->get('date_to', '2027-12-31');
        
        switch ($reportType) {
            case 'fabric_booking_pending':
                return $this->fabricBookingPendingRFI($dateFrom, $dateTo, $request);
            case 'trims_booking_pending':
                return $this->trimsBookingPendingRFI($dateFrom, $dateTo, $request);
            case 'base_hanger_pending':
                return $this->baseHangerPendingRFI($dateFrom, $dateTo, $request);
            case 'black_seal_pending':
                return $this->blackSealPendingRFI($dateFrom, $dateTo, $request);
            case 'ffp_gss_pending':
                return $this->ffpGssPendingRFI($dateFrom, $dateTo, $request);
            default:
                return $this->trimsBookingPendingRFI($dateFrom, $dateTo, $request);
        }
    }

    /**
     * Export pending data to CSV
     */
    private function exportPendingToCSV($data, $filename, $reportType)
    {
        $dateColumn = ucfirst($reportType) . ' Date';
        $csvContent = "Buyer,Item,Style,Order Qty,Order Value,$dateColumn,Days,Urgency\n";
        
        foreach ($data as $row) {
            $targetDate = ($reportType === 'ldd') ? $row->po_wise_ldd_etd : $row->po_wise_rfi_sd;
            $days = $this->calculateDays($targetDate);
            $urgencyText = $this->getUrgencyText($days);
            
            $csvContent .= sprintf(
                '"%s","%s","%s",%s,%s,"%s",%s,"%s"' . "\n",
                $row->buyer ?? '',
                $row->item ?? '',
                $row->style_number_name ?? '',
                $row->quantity_pcs ?? 0,
                $row->fob_value ?? 0,
                $targetDate ?? '',
                $days,
                $urgencyText
            );
        }
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '_' . date('Y_m_d') . '.csv"',
        ];
        
        return response($csvContent, 200, $headers);
    }

    /**
     * Export pending data to PDF
     */
    private function exportPendingToPDF($data, $filename, $reportType, $urgencyStats)
    {
        $reportTitle = ucfirst($reportType) . ' wise Pending Summary';
        $dateColumn = ucfirst($reportType) . ' Date';
        
        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>' . $reportTitle . '</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; font-size: 11px; }
                .header { text-align: center; margin-bottom: 20px; }
                .header h1 { color: #333; margin: 0; font-size: 18px; }
                .header p { color: #666; margin: 5px 0; }
                .summary-cards { display: flex; justify-content: space-around; margin: 20px 0; }
                .card { text-align: center; padding: 10px; border: 1px solid #ddd; min-width: 100px; border-radius: 5px; }
                .card.red { background-color: #f8d7da; border-color: #f5c6cb; }
                .card.yellow { background-color: #fff3cd; border-color: #ffeaa7; }
                .card.blue { background-color: #d1ecf1; border-color: #bee5eb; }
                .card.green { background-color: #d4edda; border-color: #c3e6cb; }
                .card h3 { margin: 0; font-size: 14px; color: #333; }
                .card p { margin: 5px 0; font-size: 11px; color: #666; }
                table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 9px; }
                th, td { border: 1px solid #ddd; padding: 4px; text-align: center; }
                th { background-color: #343a40; color: white; font-weight: bold; }
                .status-overdue { background-color: #f8d7da; color: #721c24; }
                .status-urgent { background-color: #fff3cd; color: #856404; }
                .status-warning { background-color: #d1ecf1; color: #0c5460; }
                .status-normal { background-color: #d4edda; color: #155724; }
                .text-right { text-align: right; }
                .footer { margin-top: 20px; text-align: center; font-size: 10px; color: #666; }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>' . $reportTitle . '</h1>
                <p>Generated on: ' . date('F d, Y H:i:s') . '</p>
                <p>Total Records: ' . count($data) . '</p>
            </div>';

        // Add summary cards
        $html .= '
        <div class="summary-cards">
            <div class="card red">
                <h3>' . $urgencyStats['overdue'] . '</h3>
                <p>Overdue (>365 days)</p>
            </div>
            <div class="card yellow">
                <h3>' . $urgencyStats['urgent'] . '</h3>
                <p>Urgent (181-365 days)</p>
            </div>
            <div class="card blue">
                <h3>' . $urgencyStats['warning'] . '</h3>
                <p>Warning (91-180 days)</p>
            </div>
            <div class="card green">
                <h3>' . $urgencyStats['normal'] . '</h3>
                <p>Normal (≤90 days)</p>
            </div>
        </div>';

        // Check if data is empty
        if (empty($data) || count($data) === 0) {
            $html .= '<div style="text-align: center; margin: 50px 0; font-size: 16px; color: #666;">
                <p>No pending data available for the selected criteria.</p>
                <p>Please adjust your filters and try again.</p>
            </div>';
        } else {
            // Create table
            $html .= '
            <table>
                <thead>
                    <tr>
                        <th>Buyer</th>
                        <th>Item</th>
                        <th>Style</th>
                        <th>Order Qty</th>
                        <th>Order Value</th>
                        <th>' . $dateColumn . '</th>
                        <th>Days</th>
                        <th>Urgency</th>
                    </tr>
                </thead>
                <tbody>';

            foreach ($data as $row) {
                $targetDate = ($reportType === 'ldd') ? $row->po_wise_ldd_etd : $row->po_wise_rfi_sd;
                $days = $this->calculateDays($targetDate);
                $urgencyClass = $this->getUrgencyClass($days);
                $urgencyText = $this->getUrgencyText($days);
                
                $html .= '<tr class="' . $urgencyClass . '">
                    <td>' . htmlspecialchars($row->buyer ?? 'N/A') . '</td>
                    <td>' . htmlspecialchars($row->item ?? 'N/A') . '</td>
                    <td>' . htmlspecialchars($row->style_number_name ?? 'N/A') . '</td>
                    <td class="text-right">' . number_format($row->quantity_pcs ?? 0) . '</td>
                    <td class="text-right">$' . number_format($row->fob_value ?? 0, 2) . '</td>
                    <td>' . htmlspecialchars($targetDate ?? 'N/A') . '</td>
                    <td class="text-right">(' . $days . ' Days)</td>
                    <td>' . $urgencyText . '</td>
                </tr>';
            }

            $html .= '</tbody></table>';
        }

        $html .= '
            <div class="footer">
                <p>© ' . date('Y') . ' Norban Group - ' . $reportTitle . '</p>
            </div>
        </body>
        </html>';
        
        $headers = [
            'Content-Type' => 'text/html; charset=UTF-8',
            'Content-Disposition' => 'inline; filename="' . $filename . '_' . date('Y_m_d') . '.html"',
        ];
        
        return response($html, 200, $headers);
    }

    /**
     * Export Buyer Month Wise report
     */
    private function exportBuyerMonthWise($request, $type)
    {
        $reportTypeParam = $request->get('type', 'ldd');
        
        // Get data directly using generateBuyerMonthPivot
        $dateFrom = $request->get('date_from', '2025-01-01');
        $dateTo = $request->get('date_to', '2027-12-31');
        
        if ($reportTypeParam === 'ldd') {
            $pivotData = $this->generateBuyerMonthPivot('po_wise_ldd_etd', $dateFrom, $dateTo, $request);
        } else {
            $pivotData = $this->generateBuyerMonthPivot('po_wise_rfi_sd', $dateFrom, $dateTo, $request);
        }
        
        $filename = 'buyer_month_wise_' . $reportTypeParam . '_' . date('Y_m_d');
        
        if ($type === 'excel') {
            return $this->exportBuyerMonthWiseCSV($pivotData, $filename);
        } elseif ($type === 'pdf') {
            return $this->exportBuyerMonthWisePDF($pivotData, $filename, $reportTypeParam);
        }
        
        return response()->json(['error' => 'Invalid export type'], 400);
    }

    /**
     * Export Buyer Month Wise as CSV
     */
    private function exportBuyerMonthWiseCSV($pivotData, $filename)
    {
        $csvContent = "Buyer/Department,Month,Quantity,Styles,Value\n";
        
        if (isset($pivotData['pivot_data'])) {
            foreach ($pivotData['pivot_data'] as $buyerData) {
                foreach ($buyerData['departments'] as $deptData) {
                    foreach ($deptData['months'] as $month => $monthData) {
                        $csvContent .= sprintf(
                            '"%s - %s","%s",%s,%s,%s' . "\n",
                            $buyerData['buyer'],
                            $deptData['department'],
                            $month,
                            $monthData['order_qty'],
                            $monthData['number_of_style'],
                            $monthData['order_value']
                        );
                    }
                }
            }
        }
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '.csv"',
        ];
        
        return response($csvContent, 200, $headers);
    }

    /**
     * Export Buyer Month Wise as PDF
     */
    private function exportBuyerMonthWisePDF($pivotData, $filename, $reportType)
    {
        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Buyer Month Wise Report</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; font-size: 11px; }
                .header { text-align: center; margin-bottom: 20px; }
                .header h1 { color: #333; margin: 0; font-size: 18px; }
                .header p { color: #666; margin: 5px 0; }
                .summary-cards { display: flex; justify-content: space-around; margin: 20px 0; }
                .card { text-align: center; padding: 10px; border: 1px solid #ddd; min-width: 100px; border-radius: 5px; }
                .card h3 { margin: 0; font-size: 14px; color: #333; }
                .card p { margin: 5px 0; font-size: 11px; color: #666; }
                table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 9px; }
                th, td { border: 1px solid #ddd; padding: 4px; text-align: center; }
                th { background-color: #343a40; color: white; font-weight: bold; }
                .buyer-row { background-color: #f8f9fa; font-weight: bold; }
                .dept-row { background-color: #e9ecef; }
                .total-row { background-color: #d4edda; font-weight: bold; }
                .text-right { text-align: right; }
                .footer { margin-top: 20px; text-align: center; font-size: 10px; color: #666; }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>Buyer Month Wise Report (' . strtoupper($reportType) . ')</h1>
                <p>Generated on: ' . date('F d, Y H:i:s') . '</p>
            </div>';

        // Calculate simple totals from pivot data
        $totalOrders = isset($pivotData['totals']['total_orders']) ? $pivotData['totals']['total_orders'] : 0;
        $totalQuantity = isset($pivotData['totals']['total_quantity']) ? $pivotData['totals']['total_quantity'] : 0; 
        $totalValue = isset($pivotData['totals']['total_value']) ? $pivotData['totals']['total_value'] : 0;
        $totalStyles = isset($pivotData['totals']['total_styles']) ? $pivotData['totals']['total_styles'] : 0;
        
        $html .= '
        <div class="summary-cards">
            <div class="card">
                <h3>' . number_format($totalOrders) . '</h3>
                <p>Total Orders</p>
            </div>
            <div class="card">
                <h3>' . number_format($totalQuantity) . '</h3>
                <p>Total Quantity</p>
            </div>
            <div class="card">
                <h3>' . number_format($totalStyles) . '</h3>
                <p>Total Styles</p>
            </div>
            <div class="card">
                <h3>$' . number_format($totalValue, 2) . '</h3>
                <p>Total Value</p>
            </div>
        </div>';

        // Check if we have data
        if (!isset($pivotData['pivot_data']) || empty($pivotData['pivot_data'])) {
            $html .= '<div style="text-align: center; margin: 50px 0; font-size: 16px; color: #666;">
                <p>No data available for the selected criteria.</p>
                <p>Please adjust your filters and try again.</p>
            </div>';
        } else {
            // Create table header
            $html .= '<table><thead><tr><th rowspan="2" style="vertical-align: middle;">Buyer / Department</th>';
            
            // Month headers
            if (isset($pivotData['month_labels'])) {
                foreach ($pivotData['month_labels'] as $monthLabel) {
                    $html .= '<th colspan="3">' . htmlspecialchars($monthLabel) . '</th>';
                }
            }
            
            $html .= '<th colspan="3">Grand Total</th></tr>';
            
            // Sub headers
            $html .= '<tr>';
            if (isset($pivotData['month_labels'])) {
                foreach ($pivotData['month_labels'] as $monthLabel) {
                    $html .= '<th>Qty</th><th>Styles</th><th>Value</th>';
                }
            }
            $html .= '<th>Qty</th><th>Styles</th><th>Value</th></tr></thead><tbody>';

            // Add data rows
            foreach ($pivotData['pivot_data'] as $buyerKey => $buyerData) {
                // Buyer row (parent)
                $html .= '<tr class="buyer-row">
                    <td style="text-align: left;"><strong>' . htmlspecialchars($buyerData['buyer']) . '</strong></td>';
                
                // Calculate buyer totals for each month
                if (isset($pivotData['months'])) {
                    foreach ($pivotData['months'] as $month) {
                        $monthTotal = ['order_qty' => 0, 'number_of_style' => 0, 'order_value' => 0];
                        
                        // Sum all departments for this buyer and month
                        if (isset($buyerData['departments'])) {
                            foreach ($buyerData['departments'] as $deptData) {
                                if (isset($deptData['months'][$month])) {
                                    $monthTotal['order_qty'] += $deptData['months'][$month]['order_qty'];
                                    $monthTotal['number_of_style'] += $deptData['months'][$month]['number_of_style'];
                                    $monthTotal['order_value'] += $deptData['months'][$month]['order_value'];
                                }
                            }
                        }
                        
                        $html .= '<td>' . number_format($monthTotal['order_qty']) . '</td>';
                        $html .= '<td>' . number_format($monthTotal['number_of_style']) . '</td>';
                        $html .= '<td>$' . number_format($monthTotal['order_value'], 0) . '</td>';
                    }
                }
                
                // Grand total for buyer
                $html .= '<td>' . number_format($buyerData['totals']['order_qty'] ?? 0) . '</td>';
                $html .= '<td>' . number_format($buyerData['totals']['number_of_style'] ?? 0) . '</td>';
                $html .= '<td>$' . number_format($buyerData['totals']['order_value'] ?? 0, 0) . '</td>';
                $html .= '</tr>';
                
                // Department rows (children)
                if (isset($buyerData['departments'])) {
                    foreach ($buyerData['departments'] as $deptKey => $deptData) {
                        $html .= '<tr class="dept-row">
                            <td style="text-align: left; padding-left: 15px;">' . htmlspecialchars($deptData['department']) . '</td>';
                        
                        // Month data for department
                        if (isset($pivotData['months'])) {
                            foreach ($pivotData['months'] as $month) {
                                $monthData = $deptData['months'][$month] ?? ['order_qty' => 0, 'number_of_style' => 0, 'order_value' => 0];
                                $html .= '<td>' . number_format($monthData['order_qty']) . '</td>';
                                $html .= '<td>' . number_format($monthData['number_of_style']) . '</td>';
                                $html .= '<td>$' . number_format($monthData['order_value'], 0) . '</td>';
                            }
                        }
                        
                        // Department totals
                        $html .= '<td>' . number_format($deptData['totals']['order_qty'] ?? 0) . '</td>';
                        $html .= '<td>' . number_format($deptData['totals']['number_of_style'] ?? 0) . '</td>';
                        $html .= '<td>$' . number_format($deptData['totals']['order_value'] ?? 0, 0) . '</td>';
                        $html .= '</tr>';
                    }
                }
            }
            
            // Grand total row
            if (isset($pivotData['totals'])) {
                $html .= '<tr class="total-row">
                    <td style="text-align: left;"><strong>GRAND TOTAL</strong></td>';
                
                // Grand totals by month
                if (isset($pivotData['months'])) {
                    foreach ($pivotData['months'] as $month) {
                        $grandMonthTotal = ['order_qty' => 0, 'number_of_style' => 0, 'order_value' => 0];
                        
                        foreach ($pivotData['pivot_data'] as $buyerData) {
                            if (isset($buyerData['departments'])) {
                                foreach ($buyerData['departments'] as $deptData) {
                                    if (isset($deptData['months'][$month])) {
                                        $grandMonthTotal['order_qty'] += $deptData['months'][$month]['order_qty'];
                                        $grandMonthTotal['number_of_style'] += $deptData['months'][$month]['number_of_style'];
                                        $grandMonthTotal['order_value'] += $deptData['months'][$month]['order_value'];
                                    }
                                }
                            }
                        }
                        
                        $html .= '<td><strong>' . number_format($grandMonthTotal['order_qty']) . '</strong></td>';
                        $html .= '<td><strong>' . number_format($grandMonthTotal['number_of_style']) . '</strong></td>';
                        $html .= '<td><strong>$' . number_format($grandMonthTotal['order_value'], 0) . '</strong></td>';
                    }
                }
                
                $html .= '<td><strong>' . number_format($pivotData['totals']['total_orders'] ?? 0) . '</strong></td>';
                $html .= '<td><strong>' . number_format($pivotData['totals']['total_styles'] ?? 0) . '</strong></td>';
                $html .= '<td><strong>$' . number_format($pivotData['totals']['total_value'] ?? 0, 0) . '</strong></td>';
                $html .= '</tr>';
            }

            $html .= '</tbody></table>';
        }

        $html .= '
            <div class="footer">
                <p>© ' . date('Y') . ' Norban Group - Buyer Month Wise Report</p>
            </div>
        </body>
        </html>';
        
        $headers = [
            'Content-Type' => 'text/html; charset=UTF-8',
            'Content-Disposition' => 'inline; filename="' . $filename . '.html"',
        ];
        
        return response($html, 200, $headers);
    }

    /**
     * Get urgency text for export
     */
    private function getUrgencyText($days)
    {
        if (is_null($days)) return 'Unknown';
        
        if ($days > 365) {
            return 'Overdue';
        } elseif ($days > 180) {
            return 'Urgent';
        } elseif ($days > 90) {
            return 'Warning';
        } else {
            return 'Normal';
        }
    }

    /**
     * Get urgency class for styling
     */
    private function getUrgencyClass($days)
    {
        if (is_null($days)) return 'status-normal';
        
        if ($days > 365) {
            return 'status-overdue';
        } elseif ($days > 180) {
            return 'status-urgent';
        } elseif ($days > 90) {
            return 'status-warning';
        } else {
            return 'status-normal';
        }
    }

    /**
     * Get status text for export
     */
    private function getStatusText($item)
    {
        return $item->pending_type ?? 'Pending';
    }

    /**
     * Get filter options for dropdowns
     */
    public function getFilterOptions()
    {
        try {
            return response()->json([
                'buyers' => \App\Models\Buyer::where('is_active', true)->orderBy('name')->pluck('name'),
                'departments' => \App\Models\Dept::where('is_active', true)->orderBy('name')->pluck('name'),
                'items' => OrderMaster::distinct()->whereNotNull('item')->where('item', '!=', '')->pluck('item')->filter()->sort()->values(),
            ]);
        } catch (\Exception $e) {
            \Log::error('Filter Options Error:', ['error' => $e->getMessage()]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
