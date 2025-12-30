const DEFAULT_SELECTED_COLUMNS = ["serial_no", "factory", "buyer", "department", "order_type", "tp_rcvd_date", "artwork", "item", "style_number_name", "job_no", "updated_at", "commercial_contract_number", "po_number", "colors", "quantity_ticket", "pac", "quantity_pcs", "delay_planning_inspection", "delay_rfi_proposed", "delay_ldd_proposed", "buyers_feedback_on_delay", "reprint_rfi_sd", "reprint_days_left", "reprint_shipment_mode", "discount_penalty_percent", "discount_value", "po_wise_ldd_etd", "po_wise_rfi_sd", "days_left_in_hand", "shipment_status", "fabric_type", "gsm", "composition", "sustainability", "fob", "fob_value", "yarn_status", "fabric_status", "trims_status", "ffp_status", "prod_file_status", "bulk_hangr_submit_date", "bulk_hangr_approv_date", "bulk_hangr_status", "garment_production_status", "rfi_plan_date", "rfi_diff_in_plan", "reason_of_discount_penalty", "remarks"];

// SweetAlert2 Helper Functions with Fallback
function showAlert(message, icon = 'info') {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            icon: icon,
            title: icon === 'success' ? 'Success!' : icon === 'error' ? 'Error' : icon === 'warning' ? 'Warning' : 'Info',
            text: message,
            confirmButtonColor: icon === 'success' ? '#198754' : icon === 'error' ? '#dc3545' : icon === 'warning' ? '#ffc107' : '#0d6efd',
            timer: icon === 'success' ? 3000 : undefined,
            showConfirmButton: true,
            timerProgressBar: icon === 'success'
        });
    } else {
        alert(message);
    }
}

async function showConfirm(message, title = 'Confirm', type = 'question') {
    if (typeof Swal !== 'undefined') {
        const result = await Swal.fire({
            icon: type,
            title: title,
            text: message,
            showCancelButton: true,
            confirmButtonColor: type === 'warning' ? '#dc3545' : '#198754',
            cancelButtonColor: '#6c757d',
            confirmButtonText: type === 'warning' ? 'Yes, Delete' : 'Yes, Confirm',
            cancelButtonText: 'Cancel'
        });
        return result.isConfirmed;
    } else {
        return confirm(message);
    }
}

// Global dropdown data storage
let DROPDOWN_DATA = {};

// Load dropdown data from server
async function loadDropdownData() {
    try {
        const response = await fetch(window.__ORDER_SUMMARY_DROPDOWN_URL__);
        if (!response.ok) {
            throw new Error('Failed to load dropdown data');
        }
        DROPDOWN_DATA = await response.json();
        console.log('Dropdown data loaded:', DROPDOWN_DATA);
    } catch (error) {
        console.error('Error loading dropdown data:', error);
        // Set empty data to prevent errors
        DROPDOWN_DATA = {};
    }
}

// Get dropdown options for a specific field
function getDropdownOptions(source) {
    if (!source || !DROPDOWN_DATA[source]) {
        return [];
    }
    
    const data = DROPDOWN_DATA[source];
    if (typeof data === 'object' && !Array.isArray(data)) {
        // Convert object {id: name} to array of options
        return Object.entries(data).map(([id, name]) => ({
            value: name,
            label: name
        }));
    }
    
    return Array.isArray(data) ? data.map(item => ({
        value: item,
        label: item
    })) : [];
}

function getSelectedColumns(){
  const raw = localStorage.getItem("os_selected_columns");
  if (!raw) return DEFAULT_SELECTED_COLUMNS;
  try{
    const arr = JSON.parse(raw);
    return Array.isArray(arr) && arr.length ? arr : DEFAULT_SELECTED_COLUMNS;
  }catch(e){
    return DEFAULT_SELECTED_COLUMNS;
  }
}

// Month names for date formatting
const MONTH_NAMES = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

function formatCell(val, col){
  if (val === null || typeof val === "undefined") return "";
  // Date formatting: D-Mon-YYYY format (e.g., 1-Jan-2025)
  if ((col.type === "date" || col.type === "datetime") && typeof val === "string") {
    // Fix the TB:00:00 format issue
    let cleanVal = val.replace(/TB?:/, 'T');
    if (cleanVal.includes("T")) {
      cleanVal = cleanVal.substring(0,10);
    }
    // Parse and format as D-Mon-YYYY
    try {
      const parts = cleanVal.split('-');
      if (parts.length === 3 && parts[0].length === 4) {
        const day = parseInt(parts[2]);
        const monthIdx = parseInt(parts[1]) - 1;
        const year = parts[0];
        if (monthIdx >= 0 && monthIdx < 12) {
          return `${day}-${MONTH_NAMES[monthIdx]}-${year}`;
        }
      }
    } catch (e) {
      // fallback
    }
    return cleanVal;
  }
  if (col.type === "days"){
    if (val === "") return "";
    return String(val).trim() === "" ? "" : `${val} Days`;
  }
  return val;
}

// Width utility function like create page
function cellWidthClass(label){
  if (!label) return "";
  if (label.includes("Remarks") || label.includes("Description")) return "w-220";
  if (label.includes("Date") || label.includes("LDD") || label.includes("RFI") || label.includes("ETD") || label.includes("ETA")) return "w-160";
  if (label === "PAC" || label === "SMV" || label === "FOB") return "w-120";
  return "";
}

// Column width function - match create page structure
function enforceColumnWidths(config) {
  const cols = (config.columns || []).filter(c => getSelectedColumns().includes(c.field));
  
  cols.forEach((c, index) => {
    let width = '140px'; // Default width like create page
    if (c.field === 'serial_no') width = '60px'; // Exact match with create page
    else if (c.label?.includes('Remarks') || c.label?.includes('Description')) width = '220px';
    else if (c.label?.includes('Date') || c.label?.includes('LDD') || c.label?.includes('RFI') || c.label?.includes('ETD')) width = '160px';
    else if (c.label === 'PAC' || c.label === 'SMV' || c.label === 'FOB') width = '120px';
    
    const cells = document.querySelectorAll(`#orderSummaryGrid .dt-cell[data-col="${index}"]`);
    cells.forEach(cell => {
      cell.style.width = width;
      cell.style.minWidth = width;
      cell.style.maxWidth = width;
    });
    
    const headerCells = document.querySelectorAll(`#orderSummaryGrid .dt-header .dt-cell[data-col="${index}"]`);
    headerCells.forEach(cell => {
      cell.style.width = width;
      cell.style.minWidth = width;
      cell.style.maxWidth = width;
    });
  });
}

// Unified column width function - used by both header and DataTable
function getColumnWidth(column) {
  const field = column.field || column.id || '';
  const label = column.label || column.name || '';
  // Style Detail
  if (field === 'tp_rcvd_date') return 120;
  if (field === 'updated_at') return 140;

  // Delay Summary
  if (field === 'delay_planning_inspection') return 170;
  if (field === 'delay_rfi_proposed') return 120;
  if (field === 'delay_ldd_proposed') return 120;
  if (field === 'buyers_feedback_on_delay') return 170;
  if (field === 'reprint_date') return 120;
  if (field === 'reprint_ldd_etd') return 120;
  if (field === 'reprint_rfi_sd') return 120;
  if (field === 'days_left_in_hand') return 90;

  // Shipment Date
  if (field === 'po_wise_ldd_etd') return 120;
  if (field === 'po_wise_rfi_sd') return 120;
  if (field === 'shipout_date') return 120;

  // Marketing Lead Time
  if (field === 'nego_order_confm_date') return 120;
  if (field === 'yarn_inhouse_req') return 120;
  if (field === 'fab_inhouse_req') return 120;
  if (field === 'proposed_ldd_etd') return 120;
  if (field === 'actual_order_confirm_date') return 120;
  if (field === 'po_need_date_vs_act_rfi') return 120;
  if (field === 'actual_po_issue_date') return 120;

  // Yarn Status
  if (field === 'yarn_booking_date') return 120;

  // Fabric Status
  if (field === 'woven_fab_booking_date') return 120;
  if (field === 'woven_fabric_mill_name') return 170;

  if (field === 'woven_inhouse_plan_date') return 120;
  if (field === 'woven_inhouse_actual_date') return 120;
  if (field === 'fabric_booking_date') return 120;
  if (field === 'fabric_closing_plan_date') return 120;
  if (field === 'fabric_delay_from_pcd_days') return 120;

  // Trims Status
  if (field === 'trims_booking_date') return 120;
  if (field === 'trims_status') return 120;

  // Sample Status
  if (field === 'base_hanger_submit_date') return 120;
  if (field === 'nis_submit_date') return 120;
  if (field === 'base_hanger_test_date') return 120;
  if (field === 'base_hanger_approv_date') return 120;
  if (field === 'first_sample_submit_date') return 120;
  if (field === 'first_sample_comnts_date') return 120;
  if (field === 'print_embr_soff_submit_date') return 120;
  if (field === 'print_embr_soff_comets_date') return 120;
  if (field === 'black_ss_fit_submit_date') return 120;
  if (field === 'black_ss_fit_approv_date') return 120;
  if (field === 'gss_pp_submit_date') return 120;
  if (field === 'gss_pp_comments_date') return 120;
  if (field === 'photo_press_send_date') return 120;
  if (field === 'shipping_sample_send_date') return 120;
  if (field === 'ffp_date') return 120;

  // Production File Status
  if (field === 'prod_file_target') return 120;
  if (field === 'prod_file_handover_date') return 120;

  // Bulk Hanger Status
  if (field === 'bulk_hangr_submit_date') return 120;
  if (field === 'bulk_hangr_approv_date') return 120;

  // Production Status
  if (field === 'pcd') return 120;
  if (field === 'psd') return 120;
  if (field === 'ped') return 120;
  if (field === 'rfi_plan_date') return 120;

  // Shipment Status
  if (field === 'eta_date') return 120;
  if (field === 'payment_rcvd_date') return 120;
  if (field === 'smv') return 60;
  if (field === 'fob') return 60;  
  if (field === 'fob_value') return 80;  
  if (field === 'serial_no') return 60;
  if (field === 'buyer') return 100;
  if (field === 'factory') return 100; 
  if (field === 'class') return 100; 
  if (field === 'department') return 120;
  if (field === 'item') return 100;
  if (field === 'season_quarter') return 110;
  if (field === "commercial_contract_number") return 160;
  if (field === 'pac') return 60;
  if (field === 'discount_penalty_percent') return 80;
  if (field === 'reprint_days_left') return 100;
  if (field === 'shipment_status') return 120;
  if (field === 'emballishments') return 110;
  if (field === 'zippers') return 110;
  if (field === 'buttons') return 110;
  if (field === 'woven_trims') return 110;
  if (field === 'import_items') return 110;
  if (field === 'fabric_type') return 110;
  if (field === 'gsm') return 80;
  if (field === 'composition') return 180;
  if (field === 'aop') return 110;
  if (field === 'sustainability') return 120;
  if (field === 'lead_time_days') return 120;
  if (field === 'yarn_lead_time_days') return 110;
  if (field === 'yarn_inhouse_req') return 110;
  if (field === 'textile_lead_time_days') return 110;
  if (field === 'print_embr_time_days') return 110;
  if (field === 'garment_lead_time_days') return 110;
  if (field === 'add_ldd_rfi_time_days') return 110;
  if (field === 'total_lead_time_days') return 110;
  if (field === 'proposed_ldd_etd') return 110;
  if (field === 'act_leadtime_vs_po') return 110;
  if (field === 'actual_leadtime_vs_confirm') return 120;
  if (field === 'retail_price') return 70;
  if (field === 'avg_yarn_price_per_kg') return 80;
  if (field === 'yarn_value_percent') return 80;
  if (field === 'trims_cost_per_pc') return 70;
  if (field === 'trims_value') return 80;
  if (field === 'trims_value_percent') return 80;
  if (field === 'gross_consump_kg_doz') return 120;
  if (field === 'cutting_percent') return 70;
  if (field === 'rfi_diff_in_plan') return 80;
  if (field === 'rfi_plan_remark') return 150;
  if (field === 'short_excess_ticket') return 110;
  if (field === 'short_excess_pcs') return 110;
  if (field === 'shipout_value_usd') return 110;
  if (field === 'final_discount_penalty_percent') return 100;
  if (field === 'discounted_fob_price') return 100;
  if (field === 'discounted_shipout_value') return 100;
  if (field === 'total_discounted_value') return 120;
  if (field === 'payment_rcvd_status') return 100;



  if (field === 'artwork') return 60; // Artwork column narrow width
  if (label.includes('Remarks') || label.includes('Description')) return 220;
  if (label.includes('Date') || label.includes('LDD') || label.includes('RFI') || label.includes('ETD') || label.includes('ETA')) return 160;
  if (label === 'PAC' || label === 'SMV' || label === 'FOB') return 120;
  return 140; // Default width
}

// Header building - now using DataTable's built-in header
function buildHeader(columns) {
  // DataTable manages its own header now
  // This function is kept for compatibility but does nothing
  console.log('Using DataTable built-in header for', columns.length, 'columns');
}

function buildGroupHeaderAligned(config, selected) {
  const cols = (config.columns || []).filter(c => selected.includes(c.field));
  buildHeader(cols);
}

function buildGroupHeaderWithConfigWidths(inner, cols) {
  // Fallback function using config widths
  let currentGroup = null;
  let currentWidth = 0;
  
  const flushGroup = () => {
    if (!currentGroup) return;
    
    const d = document.createElement("div");
    d.textContent = currentGroup;
    d.style.width = Math.floor(currentWidth) + "px";
    d.style.minWidth = Math.floor(currentWidth) + "px";
    d.style.borderRight = "1px solid #d1d5db";
    d.style.display = "flex";
    d.style.alignItems = "center";
    d.style.justifyContent = "center";
    d.style.height = "32px";
    d.style.backgroundColor = "#f1f5f9";
    d.style.color = "#1e293b";
    d.style.fontWeight = "700";
    d.style.fontSize = "8px";
    d.style.padding = "1px";
    d.style.whiteSpace = "nowrap";
    d.style.overflow = "hidden";
    d.style.textOverflow = "ellipsis";
    d.style.boxSizing = "border-box";
    inner.appendChild(d);
  };
  
  cols.forEach(c => {
    const grp = c.group || "01. Style Detail";
    
    // Use config width or calculate
    let colWidth;
    if (c.field.includes('style') || c.field.includes('item')) colWidth = 150;
    else if (c.field.includes('buyer') || c.field.includes('brand')) colWidth = 140;
    else if (c.field.includes('date')) colWidth = 150;
    else if (c.field.includes('remarks') || c.field.includes('description')) colWidth = 280;
    else if (c.field.includes('qty') || c.field.includes('quantity')) colWidth = 80;
    else if (c.field.includes('status') || c.field.includes('type')) colWidth = 160;
    else colWidth = Math.max((c.label || '').length * 8 + 40, 120);
    
    if (currentGroup === null) {
      currentGroup = grp;
      currentWidth = colWidth;
    } else if (grp === currentGroup) {
      currentWidth += colWidth;
    } else {
      flushGroup();
      currentGroup = grp;
      currentWidth = colWidth;
    }
  });
  
  flushGroup();
}
import DataTable from "frappe-datatable";
import "frappe-datatable/dist/frappe-datatable.min.css";

/**
 * Frappe DataTable column schema (this library expects `name` + `id`)
 * columns: [{ name: 'Serial No', id: 'serial_no', editable: true, width: 140 }]
 * data: array of objects with keys matching column `id`
 */

function num(v){
  const n = Number(v);
  return Number.isFinite(n) ? n : 0;
}

function isDate(v){
  return !!v;
}

/**
 * Parse date string safely (handles both MM/DD/YYYY and YYYY-MM-DD formats)
 */
function parseMDY(dateStr){
  if (!dateStr) return null;
  const str = String(dateStr);
  
  // Handle ISO format with timestamp (2026-12-08T18:00:00.000000Z)
  if (str.includes('T')) {
    const parts = str.split('T')[0].split('-').map(Number);
    if (parts.length === 3 && parts[0] > 1000) {
      return new Date(parts[0], parts[1] - 1, parts[2], 12);
    }
  }
  
  // Handle YYYY-MM-DD format
  if (str.includes('-') && str.split('-')[0].length === 4) {
    const [y, m, d] = str.split('-').map(Number);
    if (y && m && d) return new Date(y, m - 1, d, 12);
  }
  
  // Handle MM/DD/YYYY format
  if (str.includes('/')) {
    const [m, d, y] = str.split('/').map(Number);
    if (m && d && y) return new Date(y, m - 1, d, 12);
  }
  
  return null;
}

function addDays(dateStr, days){
  const d = parseMDY(dateStr);
  if (!d) return null;
  d.setDate(d.getDate() + days);
  return d.getFullYear() + '-' +
         String(d.getMonth() + 1).padStart(2,'0') + '-' +
         String(d.getDate()).padStart(2,'0');
}

function subDays(dateStr, days){
  return addDays(dateStr, -days);
}

function todayISO(){
  const d = new Date();
  return d.getFullYear() + '-' +
         String(d.getMonth() + 1).padStart(2,'0') + '-' +
         String(d.getDate()).padStart(2,'0');
}

function diffDays(a, b){
  const da = parseMDY(a);
  const db = parseMDY(b);
  if (!da || !db) return null;
  return Math.round((da - db) / (1000 * 60 * 60 * 24));
}


function applyFormulas(row){
  if (row.quantity_ticket != null && row.pac != null){
    row.quantity_pcs = num(row.quantity_ticket) * num(row.pac);
  }
  if (isDate(row.po_wise_ldd_etd)){
    row.po_wise_rfi_sd = subDays(row.po_wise_ldd_etd, 10);
  }
  if (isDate(row.po_wise_rfi_sd)){
    row.days_left_in_hand = diffDays(row.po_wise_rfi_sd, todayISO());
  }
  if (isDate(row.reprint_ldd_etd)){
    row.reprint_rfi_sd = subDays(row.reprint_ldd_etd, 10);
  }
  if (isDate(row.reprint_rfi_sd)){
    row.reprint_days_left = diffDays(row.reprint_rfi_sd, todayISO());
  }
  if (isDate(row.nego_order_confm_date) && row.yarn_lead_time_days != null){
    row.yarn_inhouse_req = addDays(row.nego_order_confm_date, num(row.yarn_lead_time_days));
  }
  if (isDate(row.yarn_inhouse_req) && row.textile_lead_time_days != null){
    row.fab_inhouse_req = addDays(row.yarn_inhouse_req, num(row.textile_lead_time_days));
  }
  const parts = ["yarn_lead_time_days","textile_lead_time_days","print_embr_time_days","garment_lead_time_days","add_ldd_rfi_time_days"];
  row.total_lead_time_days = parts.reduce((s,k)=> s + num(row[k]), 0);
  if (isDate(row.nego_order_confm_date)){
    row.proposed_ldd_etd = addDays(row.nego_order_confm_date, num(row.total_lead_time_days));
  }
  if (row.fob != null && row.quantity_ticket != null){
    row.fob_value = Number(num(row.fob) * num(row.quantity_ticket)).toFixed(2);
  }
  if (row.fob_value != null && row.discount_penalty_percent != null){
    row.discount_value = Number(num(row.fob_value) * (num(row.discount_penalty_percent)/100)).toFixed(2);
  }
  if (isDate(row.po_wise_rfi_sd)){
    row.prod_file_target = subDays(row.po_wise_rfi_sd, 35);
  }
  return row;
}

function ensureFallbackColumns(config){
  if (Array.isArray(config.columns) && config.columns.length) return;

  config.columns = [
    {label:"Serial No", field:"serial_no", width:40},
    {label:"Factory", field:"factory", width:140},
    {label:"Buyer", field:"buyer", width:140},
    {label:"PO Number", field:"po_number", width:140},
    {label:"Quantity (Ticket)", field:"quantity_ticket", width:160},
    {label:"PAC", field:"pac", width:100},
    {label:"Quantity (PCS)", field:"quantity_pcs", editable:false, width:160},
    {label:"PO wise LDD/ETD", field:"po_wise_ldd_etd", width:160},
    {label:"PO wise RFI/SD", field:"po_wise_rfi_sd", editable:false, width:160},
    {label:"Days Left", field:"days_left_in_hand", editable:false, width:120},
    {label:"FOB", field:"fob", width:120},
    {label:"FOB Value", field:"fob_value", editable:false, width:160},
  ];
}

function buildColumns(config, permMap){
  const selected = getSelectedColumns();
  
  // Helper to detect if a field is a date based on name/label
  function isDateField(field, label) {
    const f = (field || '').toLowerCase();
    const l = (label || '').toLowerCase();
    
    // Exclude fields that end with _days (these are number fields, not dates)
    if (f.endsWith('_days')) return false;
    
    // Check field name patterns
    if (f.endsWith('_date') || f.includes('date') || 
        f.includes('ldd') || f.includes('etd') || f.includes('rfi') || 
        f.includes('pcd') || f.includes('psd') || f.includes('ped') ||
        f.includes('_req') || f.includes('proposed')) return true;
    // Check label patterns
    if (l.includes('date') || l.includes('ldd') || l.includes('etd') || 
        l.includes('rfi') || l.includes('sd')) return true;
    return false;
  }
  
  // Days fields - add "Days" suffix
  const DAYS_FIELDS = [
    'reprint_days_left', 'days_left_in_hand', 'yarn_lead_time_days', 
    'textile_lead_time_days', 'print_embr_time_days', 'garment_lead_time_days',
    'add_ldd_rfi_time_days', 'total_lead_time_days', 'actual_leadtime_vs_confirm',
    'act_leadtime_vs_po', 'fabric_delay_from_pcd_days', 'rfi_diff_in_plan'
  ];
 
  // Money fields - add "$" prefix
  const MONEY_FIELDS = [
    'discount_value', 'fob', 'fob_value', 'retail_price', 'avg_yarn_price_per_kg',
    'yarn_value_as_per_requirement', 'yarn_purchase_balance_value',
    'trims_cost_per_pc', 'trims_value', 'shipout_value_usd',
    'discounted_fob_price', 'discounted_shipout_value', 'total_discounted_value',
    'short_excess_ship_value'
  ];
  
  // Percentage fields - add "%" suffix
  const PERCENT_FIELDS = [
    'yarn_value_percent', 'trims_value_percent', 'final_discount_penalty_percent', 
    'discount_penalty_percent', 'knitting_dyeing_process_loss_percent', 'cutting_percent'
  ];
  
  // Kg fields - add "Kg" suffix
  const KG_FIELDS = [
    'total_yarn_requirement_kg', 'yarn_purchased_quantity_kg', 'yarn_purchase_balance_kg',
    'gross_consump_kg_doz'
  ];
  
  // Ticket fields - add "Tkt" suffix
  const TICKET_FIELDS = [
    'quantity_ticket', 'shipout_quantity_ticket', 'short_excess_ticket'
  ];
  
  // Quantity (Pcs) fields - add "Pcs" suffix
  const PCS_FIELDS = [
    'quantity_pcs', 'cutting_req_quantity_pcs', 'shipout_quantity_pcs', 'short_excess_pcs'
  ];
  
  // Auto-calculated fields - should NOT be editable
  const AUTO_CALCULATED_FIELDS = [
    // Delay Summary
    'reprint_rfi_sd',              // = reprint_ldd_etd - 10 days
    'reprint_days_left',           // = reprint_rfi_sd - today
    // Shipment Date
    'po_wise_rfi_sd',              // = po_wise_ldd_etd - 10 days
    'days_left_in_hand',           // = po_wise_rfi_sd - today
    // Marketing Lead Time
    'yarn_inhouse_req',            // = nego_order_confm_date + yarn_lead_time_days
    'fab_inhouse_req',             // = yarn_inhouse_req + textile_lead_time_days
    'total_lead_time_days',        // = sum of all lead time fields
    'proposed_ldd_etd',            // = nego_order_confm_date + total_lead_time_days
    'actual_leadtime_vs_confirm',  // = po_wise_rfi_sd - actual_confirm
    'po_need_date_vs_act_rfi',     // = po_wise_rfi_sd - total_lead_time
    'act_leadtime_vs_po',          // = po_wise_rfi_sd - actual_po_issue
    // Price and Purchase %
    'fob_value',                   // = fob * quantity_ticket
    'yarn_value_as_per_requirement', // = avg_yarn * total_yarn_requirement
    'yarn_value_percent',          // = yarn_value / fob_value * 100
    'yarn_purchase_balance_value', // = avg_yarn * yarn_purchase_balance_kg
    'trims_value',                 // = trims_cost * quantity_pcs
    'trims_value_percent',         // = trims_value / fob_value * 100
    // Yarn Status
    'cutting_req_quantity_pcs',    // = qty_pcs + qty_pcs*cutting%
    'total_yarn_requirement_kg',   // = ((gross + loss)*cutting_req)/12
    'yarn_purchase_balance_kg',    // = purchased - required
    // Fabric Status
    'fabric_delay_from_pcd_days',  // = pcd - fabric_closing_plan_date
    // Production File Status
    'prod_file_target',            // = po_wise_rfi_sd - 35 days
    // Production Status
    'rfi_diff_in_plan',            // = po_wise_rfi_sd - rfi_plan_date
    'short_excess_ticket',         // = shipout_ticket - quantity_ticket
    // Shipment Status
    'short_excess_pcs',            // = shipout_pcs - quantity_pcs
    'shipout_value_usd',           // = shipout_ticket * fob
    'discounted_fob_price',        // = fob - (fob*discount%)
    'discounted_shipout_value',    // = discounted_fob_price * shipout_ticket
    'total_discounted_value',      // = discounted_shipout_value - shipout_value_usd
    'short_excess_ship_value',     // = short_excess_ticket * fob
    'discount_value',              // = fob_value * (discount_penalty_percent/100)
    'quantity_pcs',                // = quantity_ticket * pac
    // System fields
    'updated_at',
    'created_at',
    'last_update_date'
  ];

  const cols = (config.columns || [])
    .filter(c => selected.includes(c.field))
    .filter(c => (permMap?.[c.field]?.can_view ?? true))
    .map(c => {
      // Use unified width function to match header exactly
      const calculatedWidth = getColumnWidth(c);
      
      // Determine if this is a date field
      const isDate = c.type === 'date' || c.type === 'datetime' || isDateField(c.field, c.label);
      
      // Month names for date formatting
      const MONTH_NAMES = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
      
      const column = {
        name: c.label,
        id: c.field,
        editable: (permMap?.[c.field]?.can_edit ?? true) && c.editable !== false && !AUTO_CALCULATED_FIELDS.includes(c.field),
        width: calculatedWidth,
        resizable: false, // Disable resizing to maintain alignment
        align: 'center', // Center align all columns
        format: (val) => {
          if (val === null || val === undefined || val === '') {
            // For artwork field, show upload button even when empty
            if (c.field === 'artwork') {
              return `
                <div style="display:flex;justify-content:center;align-items:center;width:100%;height:100%;">
                  <button type="button" class="btn btn-sm btn-outline-primary artwork-upload-btn" style="padding:2px 8px;font-size:10px;">
                    <i class="mdi mdi-upload"></i> Upload
                  </button>
                </div>
              `;
            }
            return '';
          }
          
        // Artwork field - show as 35x35 image preview with upload button
        if (c.field === 'artwork' && val) {
          const imgUrl = val.startsWith('http') ? val : `/storage/${val}`;
          return `
            <div style="display:flex;justify-content:center;align-items:center;width:100%;height:100%;gap:4px;">
              <img src="${imgUrl}" alt="Artwork" class="artwork-preview" data-img-url="${imgUrl}" 
              style="width:35px; height:35px;object-fit:cover; border-radius:4px; cursor:pointer; border:1px solid #535252ff;" onerror="this.style.display='none'">
              <button type="button" class="btn btn-sm btn-outline-secondary artwork-upload-btn" style="padding:1px 4px;font-size:9px;" title="Change">
                <i class="mdi mdi-pencil"></i>
              </button>
            </div>
          `;
        }
          
          // Days fields - add "Days" suffix
          if (DAYS_FIELDS.includes(c.field)) {
            const numVal = Number(val);
            if (!isNaN(numVal)) {
              const text = `${numVal} Days`;
              return numVal < 0 ? `<span style="color:#dc3545;font-weight:bold;">${text}</span>` : text;
            }
            return val;
          }
          
          // Money fields - add "$" prefix
          if (MONEY_FIELDS.includes(c.field)) {
            const numVal = Number(val);
            if (!isNaN(numVal)) {
              const text = `$${numVal.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
              return numVal < 0 ? `<span style="color:#dc3545;font-weight:bold;">${text}</span>` : text;
            }
            return val;
          }
          
          // Ticket fields - add "Tkt" suffix
          if (TICKET_FIELDS.includes(c.field)) {
            const numVal = Number(val);
            if (!isNaN(numVal)) {
              const text = `${numVal.toLocaleString()} Tkt`;
              return numVal < 0 ? `<span style="color:#dc3545;font-weight:bold;">${text}</span>` : text;
            }
            return val;
          }
          
          // Quantity (Pcs) fields - add "Pcs" suffix
          if (PCS_FIELDS.includes(c.field)) {
            const numVal = Number(val);
            if (!isNaN(numVal)) {
              const text = `${numVal.toLocaleString()} Pcs`;
              return numVal < 0 ? `<span style="color:#dc3545;font-weight:bold;">${text}</span>` : text;
            }
            return val;
          }
          
          // Percentage fields - add "%" suffix
          if (PERCENT_FIELDS.includes(c.field)) {
            const numVal = Number(val);
            if (!isNaN(numVal)) {
              const text = `${numVal}%`;
              return numVal < 0 ? `<span style="color:#dc3545;font-weight:bold;">${text}</span>` : text;
            }
            return val;
          }
          
          // Kg fields - add "Kg" suffix
          if (KG_FIELDS.includes(c.field)) {
            const numVal = Number(val);
            if (!isNaN(numVal)) {
              const text = `${numVal.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 4})} Kg`;
              return numVal < 0 ? `<span style="color:#dc3545;font-weight:bold;">${text}</span>` : text;
            }
            return val;
          }
          
          // Fix date format issue - display as D-Mon-YYYY (e.g., 1-Jan-2025)
          if (isDate && typeof val === 'string') {
            // Clean up the value
            let cleanVal = val.replace(/TB?:/, 'T');
            if (cleanVal.includes('T')) {
              cleanVal = cleanVal.split('T')[0];
            }
            // Convert YYYY-MM-DD to D-Mon-YYYY
            const parts = cleanVal.split('-');
            if (parts.length === 3 && parts[0].length === 4) {
              const day = parseInt(parts[2]);
              const monthIdx = parseInt(parts[1]) - 1;
              const year = parts[0];
              if (monthIdx >= 0 && monthIdx < 12) {
                return `${day}-${MONTH_NAMES[monthIdx]}-${year}`;
              }
            }
            return cleanVal;
          }
          return val;
        },
      };

      // Add editor type based on column configuration
      if (c.type === 'dropdown' && c.source) {
        // Dropdown editor
        column.editorOptions = getDropdownOptions(c.source).map(opt => opt.value);
      } else if (c.type === 'date' || c.type === 'datetime' || isDate) {
        // Date editor - Frappe DataTable uses 'Date' type
        column.type = 'date';
      }

      return column;
    });

  if (!cols.length){
    console.warn("Order Summary: columns are empty. Check config/permissions/selection.");
  }
  return cols;
}


function collectFilters(){
  const getMulti = (id) => {
    const el = document.getElementById(id);
    if (!el) return [];
    return Array.from(el.selectedOptions).map(o => o.value).filter(Boolean);
  };

  return {
    buyer: getMulti("filterBuyer"),
    brand: getMulti("filterBrand"),
    style: getMulti("filterStyle"),
    item: getMulti("filterItem"),
    job_no: getMulti("filterJobNo"),
    contract_no: getMulti("filterContractNo"),
    entry_from: document.getElementById("filterEntryFrom")?.value || null,
    entry_to: document.getElementById("filterEntryTo")?.value || null,
    rfi_from: document.getElementById("filterRfiFrom")?.value || null,
    rfi_to: document.getElementById("filterRfiTo")?.value || null,
    per_page: document.getElementById("perPage")?.value || 20,
  };
}

async function fetchMeta(){
  console.log('Fetching meta from test endpoint...');
  const res = await fetch("/order-summary/test-meta");
  const data = await res.json();
  console.log('Meta response:', data);
  return data;
}
function fillSelect(id, values){
  const el = document.getElementById(id);
  if (!el) {
    console.warn(`fillSelect: Element not found for id: ${id}`);
    return;
  }
  if (!values || !Array.isArray(values)) {
    console.warn(`fillSelect: Invalid values for ${id}:`, values);
    return;
  }
  
  console.log(`Filling select ${id} with ${values.length} options:`, values.slice(0, 5));
  el.innerHTML = "";
  (values || []).forEach(v=>{
    const opt=document.createElement("option");
    opt.value=v; opt.textContent=v;
    el.appendChild(opt);
  });
  console.log(`${id} populated with ${el.children.length} options`);
  
  // Trigger Select2 to refresh if available
  if (typeof $ !== 'undefined' && $.fn.select2) {
    $(el).trigger('change.select2');
  }
}

// Select2 initialization removed - using native multi-select list box instead

async function fetchData(filters){
  const qs = new URLSearchParams();

  ["buyer","brand","style","item","job_no","contract_no"].forEach(k => {
    if (Array.isArray(filters[k]) && filters[k].length){
      filters[k].forEach(v => qs.append(k+"[]", v));
    }
  });

  ["entry_from","entry_to","rfi_from","rfi_to","per_page"].forEach(k => {
    if (filters[k]) qs.set(k, filters[k]);
  });

  const res = await fetch(`/order-summary/data?${qs.toString()}`);
  const json = await res.json();
  return json.data || [];
}

function updateKpi(rows) {
  const kpiDiv = document.getElementById("orderSummaryKpi");
  if (!kpiDiv) return;
  
  // Calculate totals for all KPI fields
  const totalRows = rows.length;
  const totalOrderQty = rows.reduce((sum, r) => sum + num(r.quantity_ticket), 0);
  const totalFobValue = rows.reduce((sum, r) => sum + num(r.fob_value), 0);
  const totalOrderPcs = rows.reduce((sum, r) => sum + num(r.quantity_pcs), 0);
  const totalDiscountPenaltyPercent = rows.reduce((sum, r) => sum + num(r.discount_penalty_percent), 0) / totalRows || 0;
  const totalDiscountValue = rows.reduce((sum, r) => sum + num(r.discount_value), 0);
  const totalYarnRequirementKg = rows.reduce((sum, r) => sum + num(r.total_yarn_requirement_kg), 0);
  const yarnPurchasedQuantityKg = rows.reduce((sum, r) => sum + num(r.yarn_purchased_quantity_kg), 0);
  const trimsValue = rows.reduce((sum, r) => sum + num(r.trims_value), 0);
  const trimsValuePercent = rows.reduce((sum, r) => sum + num(r.trims_value_percent), 0) / totalRows || 0;
  const shipoutQuantityTicket = rows.reduce((sum, r) => sum + num(r.shipout_quantity_ticket), 0);
  const shipoutQuantityPcs = rows.reduce((sum, r) => sum + num(r.shipout_quantity_pcs), 0);
  const shortExcessTicket = rows.reduce((sum, r) => sum + num(r.short_excess_ticket), 0);
  const discountedShipoutValue = rows.reduce((sum, r) => sum + num(r.discounted_shipout_value), 0);
  const totalDiscountedValue = rows.reduce((sum, r) => sum + num(r.total_discounted_value), 0);
  const shortExcessShipValue = rows.reduce((sum, r) => sum + num(r.short_excess_ship_value), 0);
  
  kpiDiv.innerHTML = `
    <!-- Row 1: Basic Totals -->
    <div class="col-lg-2 col-md-4">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-shrink-0">
              <div class="avatar-sm bg-primary-lighten rounded">
                <i class="ti ti-file-text fs-18 text-primary"></i>
              </div>
            </div>
            <div class="flex-grow-1 ms-3">
              <h5 class="mb-1">${totalRows.toLocaleString()}</h5>
              <p class="text-muted mb-0 small">Total Orders</p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-2 col-md-4">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-shrink-0">
              <div class="avatar-sm bg-success-lighten rounded">
                <i class="ti ti-package fs-18 text-success"></i>
              </div>
            </div>
            <div class="flex-grow-1 ms-3">
              <h5 class="mb-1">${totalOrderQty.toLocaleString()} Tkt</h5>
              <p class="text-muted mb-0 small">Total Quantity (Ticket)</p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-2 col-md-4">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-shrink-0">
              <div class="avatar-sm bg-info-lighten rounded">
                <i class="ti ti-box fs-18 text-info"></i>
              </div>
            </div>
            <div class="flex-grow-1 ms-3">
              <h5 class="mb-1">${totalOrderPcs.toLocaleString()} Pcs</h5>
              <p class="text-muted mb-0 small">Total Quantity (PCS)</p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-2 col-md-4">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-shrink-0">
              <div class="avatar-sm bg-warning-lighten rounded">
                <i class="ti ti-currency-dollar fs-18 text-warning"></i>
              </div>
            </div>
            <div class="flex-grow-1 ms-3">
              <h5 class="mb-1">$${totalFobValue.toLocaleString('en-US', {minimumFractionDigits: 2})}</h5>
              <p class="text-muted mb-0 small">Total FOB Value</p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-2 col-md-4">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-shrink-0">
              <div class="avatar-sm bg-danger-lighten rounded">
                <i class="ti ti-percentage fs-18 text-danger"></i>
              </div>
            </div>
            <div class="flex-grow-1 ms-3">
              <h5 class="mb-1">${totalDiscountPenaltyPercent.toFixed(2)}%</h5>
              <p class="text-muted mb-0 small">Avg Discount/Penalty %</p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-2 col-md-4">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-shrink-0">
              <div class="avatar-sm bg-secondary-lighten rounded">
                <i class="ti ti-currency-dollar fs-18 text-secondary"></i>
              </div>
            </div>
            <div class="flex-grow-1 ms-3">
              <h5 class="mb-1">$${totalDiscountValue.toLocaleString('en-US', {minimumFractionDigits: 2})}</h5>
              <p class="text-muted mb-0 small">Total Discount Value</p>
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Row 2: Yarn & Trims -->
    <div class="col-lg-2 col-md-4">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-shrink-0">
              <div class="avatar-sm bg-purple-lighten rounded">
                <i class="ti ti-ball-volleyball fs-18 text-purple"></i>
              </div>
            </div>
            <div class="flex-grow-1 ms-3">
              <h5 class="mb-1">${totalYarnRequirementKg.toLocaleString()} Kg</h5>
              <p class="text-muted mb-0 small">Total Yarn Requirement</p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-2 col-md-4">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-shrink-0">
              <div class="avatar-sm bg-dark-lighten rounded">
                <i class="ti ti-shopping-cart fs-18 text-dark"></i>
              </div>
            </div>
            <div class="flex-grow-1 ms-3">
              <h5 class="mb-1">${yarnPurchasedQuantityKg.toLocaleString()} Kg</h5>
              <p class="text-muted mb-0 small">Yarn Purchased</p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-2 col-md-4">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-shrink-0">
              <div class="avatar-sm bg-cyan-lighten rounded">
                <i class="ti ti-components fs-18 text-cyan"></i>
              </div>
            </div>
            <div class="flex-grow-1 ms-3">
              <h5 class="mb-1">$${trimsValue.toLocaleString('en-US', {minimumFractionDigits: 2})}</h5>
              <p class="text-muted mb-0 small">Total Trims Value</p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-2 col-md-4">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-shrink-0">
              <div class="avatar-sm bg-teal-lighten rounded">
                <i class="ti ti-percentage fs-18 text-teal"></i>
              </div>
            </div>
            <div class="flex-grow-1 ms-3">
              <h5 class="mb-1">${trimsValuePercent.toFixed(2)}%</h5>
              <p class="text-muted mb-0 small">Avg Trims Value %</p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-2 col-md-4">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-shrink-0">
              <div class="avatar-sm bg-indigo-lighten rounded">
                <i class="ti ti-truck-delivery fs-18 text-indigo"></i>
              </div>
            </div>
            <div class="flex-grow-1 ms-3">
              <h5 class="mb-1">${shipoutQuantityTicket.toLocaleString()} Tkt</h5>
              <p class="text-muted mb-0 small">Shipout Quantity (Ticket)</p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-2 col-md-4">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-shrink-0">
              <div class="avatar-sm bg-pink-lighten rounded">
                <i class="ti ti-truck fs-18 text-pink"></i>
              </div>
            </div>
            <div class="flex-grow-1 ms-3">
              <h5 class="mb-1">${shipoutQuantityPcs.toLocaleString()} Pcs</h5>
              <p class="text-muted mb-0 small">Shipout Quantity (PCS)</p>
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Row 3: Short/Excess & Discounted Values -->
    <div class="col-lg-2 col-md-4">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-shrink-0">
              <div class="avatar-sm bg-orange-lighten rounded">
                <i class="ti ti-arrow-up-down fs-18 text-orange"></i>
              </div>
            </div>
            <div class="flex-grow-1 ms-3">
              <h5 class="mb-1 ${shortExcessTicket < 0 ? 'text-danger fw-bold' : ''}">${shortExcessTicket.toLocaleString()} Tkt</h5>
              <p class="text-muted mb-0 small">Short/Excess Ticket</p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-2 col-md-4">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-shrink-0">
              <div class="avatar-sm bg-lime-lighten rounded">
                <i class="ti ti-discount-2 fs-18 text-lime"></i>
              </div>
            </div>
            <div class="flex-grow-1 ms-3">
              <h5 class="mb-1">$${discountedShipoutValue.toLocaleString('en-US', {minimumFractionDigits: 2})}</h5>
              <p class="text-muted mb-0 small">Discounted Shipout Value</p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-2 col-md-4">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-shrink-0">
              <div class="avatar-sm bg-red-lighten rounded">
                <i class="ti ti-receipt-tax fs-18 text-red"></i>
              </div>
            </div>
            <div class="flex-grow-1 ms-3">
              <h5 class="mb-1">$${totalDiscountedValue.toLocaleString('en-US', {minimumFractionDigits: 2})}</h5>
              <p class="text-muted mb-0 small">Total Discounted Value</p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-2 col-md-4">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-shrink-0">
              <div class="avatar-sm bg-yellow-lighten rounded">
                <i class="ti ti-calculator fs-18 text-yellow"></i>
              </div>
            </div>
            <div class="flex-grow-1 ms-3">
              <h5 class="mb-1 ${shortExcessShipValue < 0 ? 'text-danger fw-bold' : ''}">$${shortExcessShipValue.toLocaleString('en-US', {minimumFractionDigits: 2})}</h5>
              <p class="text-muted mb-0 small">Short/Excess Ship Value</p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-2 col-md-4">
      <div class="card">
        <div class="card-body">
          <div class="text-center">
            <h6 class="text-muted mb-0">Additional</h6>
            <p class="text-muted mb-0 small">KPI Metrics</p>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-2 col-md-4">
      <div class="card">
        <div class="card-body">
          <div class="text-center">
            <h6 class="text-muted mb-0">Filter</h6>
            <p class="text-muted mb-0 small">Responsive Data</p>
          </div>
        </div>
      </div>
    </div>
  `;
}

function collectAllRows(dt){
  return dt.datamanager.getRows().map(r => r);
}

// Track modified rows and field count
let modifiedRows = new Map();
let modifiedFieldCount = 0;
let editedCellKeys = new Set(); // Track unique row+field combinations

function trackModifiedRow(rowIndex, rowData) {
  if (!rowData.id) return; // Only track rows with ID (existing records)
  modifiedRows.set(rowData.id, { ...rowData });
  updateSaveButton();
}

function updateSaveButton() {
  const btn = document.getElementById('btnSaveChanges');
  const count = document.getElementById('changeCount');
  if (btn) {
    if (count) count.textContent = modifiedFieldCount;
    btn.style.display = modifiedFieldCount > 0 ? 'inline-flex' : 'none';
  }
}

function clearModifiedRows() {
  modifiedRows.clear();
  editedCellKeys.clear();
  modifiedFieldCount = 0;
  updateSaveButton();
  // Clear all row highlights
  document.querySelectorAll('#orderSummaryGrid .dt-row').forEach(row => {
    row.style.backgroundColor = '';
  });
}

// Track selected rows for copy/delete
let selectedRowIds = new Set();

function updateSelectionButtons() {
  const count = selectedRowIds.size;
  
  const copyBtn = document.getElementById('btnCopySelected');
  const copyCount = document.getElementById('copyCount');
  if (copyBtn) {
    copyBtn.style.display = count > 0 ? 'inline-flex' : 'none';
    if (copyCount) copyCount.textContent = count;
  }
  
  const deleteBtn = document.getElementById('btnDeleteSelected');
  const deleteCount = document.getElementById('deleteCount');
  if (deleteBtn) {
    deleteBtn.style.display = count > 0 ? 'inline-flex' : 'none';
    if (deleteCount) deleteCount.textContent = count;
  }
}

function clearSelectedRows() {
  selectedRowIds.clear();
  updateSelectionButtons();
  // Uncheck all checkboxes
  document.querySelectorAll('#orderSummaryGrid .dt-cell--col-0 input[type="checkbox"]').forEach(cb => {
    cb.checked = false;
  });
}

async function bulkCopy(ids) {
  const res = await fetch("/order-summary/bulk-copy", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')?.content || ""
    },
    body: JSON.stringify({ ids })
  });
  return res.json();
}

async function bulkDelete(ids) {
  const res = await fetch("/order-summary/bulk-delete", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')?.content || ""
    },
    body: JSON.stringify({ ids })
  });
  return res.json();
}

async function bulkSave(rows){
  const res = await fetch("/order-summary/bulk-save", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')?.content || ""
    },
    body: JSON.stringify({ rows })
  });
  return res.json();
}

(async function init(){
  const config = window.__ORDER_SUMMARY_CONFIG__ || {};
  const perm = window.__ORDER_SUMMARY_COLUMN_PERM__ || {};

  ensureFallbackColumns(config);

  // Load dropdown data first
  await loadDropdownData();

  try {
    console.log('Fetching meta data...');
    const meta = await fetchMeta();
    console.log('Meta data received:', meta);
    
    fillSelect("filterBuyer", meta.buyers);
    fillSelect("filterBrand", meta.brands);
    fillSelect("filterStyle", meta.styles);
    fillSelect("filterItem", meta.items);
    fillSelect("filterJobNo", meta.job_nos);
    fillSelect("filterContractNo", meta.contract_nos);
    
    console.log('Filter options populated');
    window.__OS_FILTER_META_LOADED__ = true;
  } catch (e) {
    console.error("Order Summary meta load failed", e);
  }

  const load = async () => {
    const rawData = await fetchData(collectFilters());
    console.log('Raw data from API (first row updated_at):', rawData[0]?.updated_at);
    const data = rawData.map(r => applyFormulas({...r}));
    console.log('After applyFormulas (first row updated_at):', data[0]?.updated_at);
    return data;
  };

  let data = await load();

  function initColumnView(config){
  const btn = document.getElementById("btnColumnView");
  const modalEl = document.getElementById("osColumnModal");
  const checklist = document.getElementById("osColumnChecklist");
  const applyBtn = document.getElementById("osColumnApply");
  const resetBtn = document.getElementById("osColumnReset");
  const selectAllBtn = document.getElementById("osColumnSelectAll");
  const clearAllBtn = document.getElementById("osColumnClearAll");
  if (!btn || !modalEl || !checklist || !applyBtn || !resetBtn) return;

  const modal = new bootstrap.Modal(modalEl);

  const render = () => {
    const selected = new Set(getSelectedColumns());
    checklist.innerHTML = "";
    (config.columns || []).forEach(c => {
      const col = document.createElement("div");
      col.className = "col-6 col-md-4";
      col.innerHTML = `
        <label class="form-check mb-2">
          <input class="form-check-input" type="checkbox" value="${c.field}" ${selected.has(c.field) ? "checked":""}>
          <span class="form-check-label">${c.label}</span>
        </label>`;
      checklist.appendChild(col);
    });
  };

  btn.addEventListener("click", () => { render(); modal.show(); });

  // Select All button
  selectAllBtn?.addEventListener("click", () => {
    checklist.querySelectorAll("input[type=checkbox]").forEach(cb => cb.checked = true);
  });

  // Clear All button
  clearAllBtn?.addEventListener("click", () => {
    checklist.querySelectorAll("input[type=checkbox]").forEach(cb => cb.checked = false);
  });

  applyBtn.addEventListener("click", async () => {
    const selected = Array.from(checklist.querySelectorAll("input[type=checkbox]:checked")).map(i=>i.value);
    const newColumns = selected.length ? selected : DEFAULT_SELECTED_COLUMNS;
    localStorage.setItem("os_selected_columns", JSON.stringify(newColumns));
    
    // Update table without reload
    const newCols = buildColumns(config, perm);
    const currentData = await load();
    
    // Destroy and recreate table with new columns
    dt.destroy();
    dt = new DataTable("#orderSummaryGrid", {
      columns: newCols,
      data: currentData,
      inlineFilters: false,
      layout: "fixed",
      checkboxColumn: true,
      cellHeight: 40,
      noDataMessage: "No data found",
      serialNoColumn: false,
      clusterize: false,
      direction: "ltr",
      disableReorderColumn: false,
      dynamicRowHeight: false,
      treeView: false,
      logs: false,
      pagedRows: true,
      pageLength: parseInt(document.getElementById("perPage")?.value || 20)
    });
    
    updateKpi(currentData);
    buildGroupHeaderAligned(config, newColumns);
    modal.hide();
  });

  resetBtn.addEventListener("click", async () => {
    localStorage.setItem("os_selected_columns", JSON.stringify(DEFAULT_SELECTED_COLUMNS));
    
    // Update table without reload
    const newCols = buildColumns(config, perm);
    const currentData = await load();
    
    // Destroy and recreate table with new columns
    dt.destroy();
    dt = new DataTable("#orderSummaryGrid", {
      columns: newCols,
      data: currentData,
      inlineFilters: false,
      layout: "fixed",
      checkboxColumn: true,
      cellHeight: 40,
      noDataMessage: "No data found",
      serialNoColumn: false,
      clusterize: false,
      direction: "ltr",
      disableReorderColumn: false,
      dynamicRowHeight: false,
      treeView: false,
      logs: false,
      pagedRows: true,
      pageLength: parseInt(document.getElementById("perPage")?.value || 20)
    });
    
    updateKpi(currentData);
    buildGroupHeaderAligned(config, DEFAULT_SELECTED_COLUMNS);
    modal.hide();
  });
}

let dt = new DataTable("#orderSummaryGrid", {
    columns: buildColumns(config, perm),
    data,
    inlineFilters: false,
    layout: "fixed",
    checkboxColumn: true,
    cellHeight: 40, // Natural height
    noDataMessage: "No data found",
    serialNoColumn: false,
    clusterize: false,
    direction: "ltr",
    disableReorderColumn: true,
    dynamicRowHeight: false,
    treeView: false,
    logs: false,
    pagedRows: true,
    pageLength: parseInt(document.getElementById("perPage")?.value || 20),
    takeAvailableSpace: false,
    // Custom editor for dropdown and date fields
    getEditor: function(colIndex, rowIndex, value, parent, column, row, data) {
      console.log('getEditor called:', column.id, 'value:', value, 'type:', typeof value);
      const colConfig = (config.columns || []).find(c => c.field === column.id);
      console.log('colConfig:', colConfig);
      
      // Date editor - check before dropdown
      if (colConfig && (colConfig.type === 'date' || colConfig.type === 'datetime')) {
        console.log('Creating date editor for:', column.id);
        const $input = document.createElement('input');
        $input.type = 'date';
        $input.className = 'dt-input';
        $input.style.cssText = 'width:100%;height:100%;border:none;outline:2px solid #3b82f6;border-radius:4px;padding:4px 8px;font-size:12px;cursor:pointer;';
        parent.appendChild($input);
        
        // Convert various date formats to YYYY-MM-DD for date input
        const parseDisplayDate = (displayVal) => {
          if (!displayVal) return '';
          const strVal = String(displayVal);
          
          // Handle ISO timestamp format (2026-12-08T18:00:00.000000Z)
          if (strVal.includes('T')) {
            return strVal.split('T')[0];
          }
          
          // Try to parse D-Mon-YYYY format (e.g., 7-Dec-2026)
          const parts = strVal.split('-');
          if (parts.length === 3 && MONTH_NAMES.includes(parts[1])) {
            const day = parts[0].padStart(2, '0');
            const monthIdx = MONTH_NAMES.indexOf(parts[1]) + 1;
            const month = String(monthIdx).padStart(2, '0');
            const year = parts[2];
            return `${year}-${month}-${day}`;
          }
          
          // Already in YYYY-MM-DD format
          if (/^\d{4}-\d{2}-\d{2}$/.test(strVal)) {
            return strVal;
          }
          
          return '';
        };
        
        const parsedDate = parseDisplayDate(value);
        console.log('Parsed date:', parsedDate);
        $input.value = parsedDate;
        
        // Auto-open calendar picker
        setTimeout(() => {
          try { 
            $input.focus();
            $input.showPicker(); 
          } catch(e) { 
            console.log('showPicker error:', e);
          }
        }, 100);
        
        return {
          initValue(val) {
            $input.value = parseDisplayDate(val);
          },
          getValue() {
            return $input.value;
          },
          setValue(val) {
            $input.value = parseDisplayDate(val);
          }
        };
      }
      
      // Dropdown editor
      if (colConfig && colConfig.type === 'dropdown' && colConfig.source) {
        const options = getDropdownOptions(colConfig.source);
        const $select = document.createElement('select');
        $select.className = 'dt-input';
        $select.style.cssText = 'width:100%;height:100%;border:none;outline:2px solid #3b82f6;border-radius:4px;padding:4px 8px;font-size:12px;';
        
        // Add empty option
        const emptyOpt = document.createElement('option');
        emptyOpt.value = '';
        emptyOpt.textContent = '-- Select --';
        $select.appendChild(emptyOpt);
        
        // Add options
        options.forEach(opt => {
          const option = document.createElement('option');
          option.value = opt.value;
          option.textContent = opt.label;
          if (opt.value === value) option.selected = true;
          $select.appendChild(option);
        });
        
        parent.appendChild($select);
        
        return {
          initValue(val) {
            $select.value = val || '';
            $select.focus();
          },
          getValue() {
            return $select.value;
          },
          setValue(val) {
            $select.value = val || '';
          }
        };
      }
      
      // Default text editor
      return undefined;
    }
  });

  // Initialize KPI display
  updateKpi(data);

  // Build header and enforce alignment
  buildGroupHeaderAligned(config, getSelectedColumns());
  
  // Sync scroll between header and DataTable
  setTimeout(() => {
    const headerTable = document.getElementById("osHeaderTable");
    const dtScrollable = document.querySelector("#orderSummaryGrid .dt-scrollable");
    
    if (headerTable && dtScrollable) {
      dtScrollable.addEventListener("scroll", () => {
        headerTable.parentElement.scrollLeft = dtScrollable.scrollLeft;
      });
    }
    
    // Force column width enforcement
    enforceColumnWidths(config);
    
    // Simple DataTable approach
    setTimeout(() => {
      // Only ensure scroll sync works
      const headerTable = document.querySelector('#customHeaderTable');
      const dtScrollable = document.querySelector('#orderSummaryGrid .dt-scrollable');
      
      if (headerTable && dtScrollable) {
        dtScrollable.addEventListener('scroll', () => {
          headerTable.style.transform = `translateX(-${dtScrollable.scrollLeft}px)`;
        });
      }
      
      // Ensure text centering after edit
      document.addEventListener('click', (e) => {
        if (e.target.closest('#orderSummaryGrid .dt-cell')) {
          setTimeout(() => {
            const allCells = document.querySelectorAll('#orderSummaryGrid .dt-cell');
            allCells.forEach(cell => {
              const content = cell.querySelector('span') || cell.querySelector('.dt-cell__content');
              if (content && !cell.querySelector('input')) {
                content.style.textAlign = 'center';
              }
            });
          }, 100);
        }
      });
    }, 100);
    
    // Fix column container visibility
    document.querySelectorAll('#orderSummaryGrid .dt-body').forEach(body => {
      body.style.display = 'block';
    });
    
    // Ensure proper height for data table container 
    const dtInstance = document.querySelector('#orderSummaryGrid .dt-instance');
    if (dtInstance) {
      dtInstance.style.position = 'relative';
      dtInstance.style.top = '68px'; // Account for both header rows (34px each)
      dtInstance.style.height = 'calc(100vh - 200px)';
    }
  }, 200);


  initColumnView(config);
  
  // No need for scroll sync with table structure

  const refreshWith = async () => {
    const fresh = await load();
    dt.refresh(fresh);
    updateKpi(fresh);
    setTimeout(() => buildGroupHeaderAligned(config, getSelectedColumns()), 100);
  };

  document.getElementById("btnReload")?.addEventListener("click", refreshWith);
  document.getElementById("btnFilter")?.addEventListener("click", refreshWith);

  document.getElementById("btnClear")?.addEventListener("click", async () => {
    ["filterBuyer","filterBrand","filterStyle","filterItem","filterJobNo","filterContractNo"].forEach(id=>{
      const el = document.getElementById(id);
      if (el) {
        Array.from(el.options).forEach(o => o.selected = false);
        // Clear Select2 if available
        if (typeof $ !== 'undefined' && $.fn.select2) {
          $(el).val(null).trigger('change');
        }
      }
    });
    ["filterEntryFrom","filterEntryTo","filterRfiFrom","filterRfiTo"].forEach(id=>{
      const el = document.getElementById(id);
      if (el) el.value = "";
    });
    await refreshWith();
  });

  document.getElementById("perPage")?.addEventListener("change", async (e) => {
    const newPageSize = parseInt(e.target.value);
    const currentData = await load();
    
    // Update table with new page size
    dt.destroy();
    dt = new DataTable("#orderSummaryGrid", {
      columns: buildColumns(config, perm),
      data: currentData,
      inlineFilters: false,
      layout: "fixed",
      checkboxColumn: true,
      cellHeight: 40,
      noDataMessage: "No data found",
      serialNoColumn: false,
      clusterize: false,
      direction: "ltr",
      disableReorderColumn: false,
      dynamicRowHeight: false,
      treeView: false,
      logs: false,
      pagedRows: true,
      pageLength: newPageSize
    });
    
    updateKpi(currentData);
    buildGroupHeaderAligned(config, getSelectedColumns());
  });
  
  // Simple text centering - no complex observers
  document.addEventListener('click', function(e) {
    if (e.target.matches('#orderSummaryGrid input')) {
      e.target.style.textAlign = 'center';
      e.target.style.color = '#000';
    }
  });

  // Helper to detect date fields by name pattern
  function isDateFieldName(field) {
    const f = (field || '').toLowerCase();
    
    // Exclude fields that end with _days (these are number fields, not dates)
    if (f.endsWith('_days')) return false;
    
    // Check for date patterns
    if (f.endsWith('_date') || f.includes('date') || 
        f.includes('ldd') || f.includes('etd') || f.includes('rfi') || 
        f.includes('pcd') || f.includes('psd') || f.includes('ped') ||
        f.includes('_req') || f.includes('proposed')) return true;
    return false;
  }

  // Fields that should NOT be editable (system managed fields)
  const NON_EDITABLE_DATE_FIELDS = ['last_update_date', 'updated_at', 'created_at'];

  // Get list of date fields from config + pattern matching (excluding system fields)
  const dateFields = (config.columns || [])
    .filter(c => c.type === 'date' || c.type === 'datetime' || isDateFieldName(c.field))
    .filter(c => !NON_EDITABLE_DATE_FIELDS.includes(c.field))
    .map(c => c.field);
  console.log('Editable date fields:', dateFields);

  // Handle double-click on date cells to show calendar picker
  document.getElementById('orderSummaryGrid')?.addEventListener('dblclick', function(e) {
    const cell = e.target.closest('.dt-cell');
    if (!cell) return;
    
    console.log('Cell double-clicked:', cell);
    
    // Get column index and field name
    const colIndex = parseInt(cell.dataset.colIndex);
    const columns = buildColumns(config, perm);
    console.log('ColIndex:', colIndex, 'Columns count:', columns.length);
    
    if (isNaN(colIndex) || colIndex < 1 || !columns[colIndex - 1]) {
      console.log('Invalid column index');
      return;
    }
    
    const fieldName = columns[colIndex - 1].id;
    console.log('Field name:', fieldName, 'Is date field:', dateFields.includes(fieldName));
    
    // Check if this is a date field
    if (!dateFields.includes(fieldName)) return;
    
    // Check if already has a date input
    if (cell.querySelector('input[type="date"]')) return;
    
    // Get current value
    const cellContent = cell.querySelector('.dt-cell__content');
    const currentText = cellContent ? cellContent.textContent.trim() : '';
    
    // Parse date value
    const parseDate = (val) => {
      if (!val) return '';
      const strVal = String(val);
      
      // Handle ISO format
      if (strVal.includes('T')) return strVal.split('T')[0];
      
      // Handle D-Mon-YYYY format
      const parts = strVal.split('-');
      if (parts.length === 3 && MONTH_NAMES.includes(parts[1])) {
        const day = parts[0].padStart(2, '0');
        const monthIdx = MONTH_NAMES.indexOf(parts[1]) + 1;
        const month = String(monthIdx).padStart(2, '0');
        return `${parts[2]}-${month}-${day}`;
      }
      
      // Already YYYY-MM-DD
      if (/^\d{4}-\d{2}-\d{2}$/.test(strVal)) return strVal;
      
      return '';
    };
    
    // Create date input
    const dateInput = document.createElement('input');
    dateInput.type = 'date';
    dateInput.className = 'dt-date-picker';
    dateInput.style.cssText = 'width:100%;height:100%;border:none;outline:2px solid #3b82f6;border-radius:4px;padding:4px 8px;font-size:12px;text-align:center;position:absolute;top:0;left:0;z-index:100;background:#fff;';
    dateInput.value = parseDate(currentText);
    
    // Insert date input
    cell.style.position = 'relative';
    cell.appendChild(dateInput);
    
    // Focus and show picker
    dateInput.focus();
    setTimeout(() => {
      try { dateInput.showPicker(); } catch(e) {}
    }, 50);
    
    // Handle change
    dateInput.addEventListener('change', function() {
      if (cellContent) {
        // Format back to D-Mon-YYYY
        const [y, m, d] = this.value.split('-');
        const formattedDate = `${parseInt(d)}-${MONTH_NAMES[parseInt(m)-1]}-${y}`;
        cellContent.textContent = formattedDate;
      }
      trackRowEdit(cell, this);
    });
    
    // Remove on blur
    dateInput.addEventListener('blur', function() {
      setTimeout(() => {
        if (cell.contains(dateInput)) {
          dateInput.remove();
        }
      }, 200);
    });
  });

  // Track cell edits - using keyup and change events
  
  // Helper function to track row modification
  function trackRowEdit(cell, inputEl) {
    const rowEl = cell.closest('.dt-row');
    if (!rowEl) return;
    
    rowEl.style.backgroundColor = '#fffde7';
    
    // Get row index from data-row-index attribute
    const rowIndexAttr = rowEl.dataset.rowIndex;
    let rowIndex = rowIndexAttr ? parseInt(rowIndexAttr) : -1;
    
    // Fallback: find row index by DOM position
    if (rowIndex < 0) {
      const allRows = document.querySelectorAll('#orderSummaryGrid .dt-scrollable .dt-row');
      allRows.forEach((r, i) => {
        if (r === rowEl) rowIndex = i;
      });
    }
    
    // Track the modified row immediately
    if (rowIndex >= 0 && dt.options.data[rowIndex]) {
      const originalData = dt.options.data[rowIndex];
      const rowId = originalData.id;
      
      // Start with previously modified data if exists, otherwise use original
      let rowData = modifiedRows.has(rowId) 
        ? { ...modifiedRows.get(rowId) } 
        : { ...originalData };
      
      // Get field name from column header or cell
      const colIndex = parseInt(cell.dataset.colIndex);
      const columns = buildColumns(config, perm);
      let fieldName = '';
      
      // colIndex in DataTable is 1-based, columns array is 0-based
      // The first column is serial number, so field starts from index 1
      if (!isNaN(colIndex) && colIndex > 0 && columns[colIndex - 1]) {
        fieldName = columns[colIndex - 1].id;
        rowData[fieldName] = inputEl.value;
        console.log('Updated field:', fieldName, '=', inputEl.value);
      }
      
      if (rowId && fieldName) {
        const updatedRow = applyFormulas({ ...rowData });
        modifiedRows.set(rowId, updatedRow);
        console.log('Row data after formula:', updatedRow);
        
        // Track unique cell (row+field combination) using global Set
        const cellKey = `${rowId}_${fieldName}`;
        if (!editedCellKeys.has(cellKey)) {
          editedCellKeys.add(cellKey);
          modifiedFieldCount = editedCellKeys.size;
        }
        updateSaveButton();
        console.log('Tracked:', cellKey, 'Total fields:', modifiedFieldCount);
      }
    }
  }
  
  // Listen for input changes in the grid (keyup for text inputs)
  document.getElementById('orderSummaryGrid')?.addEventListener('keyup', function(e) {
    if (e.target.matches('input, textarea')) {
      const cell = e.target.closest('.dt-cell');
      if (cell) {
        trackRowEdit(cell, e.target);
      }
    }
  });

  // Listen for select/dropdown changes
  document.getElementById('orderSummaryGrid')?.addEventListener('change', function(e) {
    if (e.target.matches('select, input[type="date"]')) {
      const cell = e.target.closest('.dt-cell');
      if (cell) {
        trackRowEdit(cell, e.target);
      }
    }
  });

  // Capture edits when input loses focus
  document.getElementById('orderSummaryGrid')?.addEventListener('focusout', function(e) {
    if (e.target.matches('input, textarea, select')) {
      setTimeout(() => {
        // Get the updated data from DataTable
        try {
          const cell = e.target.closest('.dt-cell');
          if (cell) {
            const rowEl = cell.closest('.dt-row');
            if (rowEl) {
              // Find row index
              const allRows = document.querySelectorAll('#orderSummaryGrid .dt-scrollable .dt-row');
              let rowIndex = -1;
              allRows.forEach((r, i) => {
                if (r === rowEl) rowIndex = i;
              });
              
              // Get the original data from our cached data
              if (rowIndex >= 0 && dt.options.data[rowIndex]) {
                const originalData = dt.options.data[rowIndex];
                const rowId = originalData.id;
                const columns = buildColumns(config, perm);
                
                // Start with previously modified data if exists, otherwise use original
                let rowData = modifiedRows.has(rowId) 
                  ? { ...modifiedRows.get(rowId) } 
                  : { ...originalData };
                  
                // Now update with edited value
                const colIndex = parseInt(cell.dataset.colIndex);
                let fieldName = '';
                if (!isNaN(colIndex) && colIndex > 0 && columns[colIndex - 1]) {
                  fieldName = columns[colIndex - 1].id;
                  rowData[fieldName] = e.target.value;
                  console.log('focusout - Updated field:', fieldName, '=', e.target.value);
                }
                
                if (rowId && fieldName) {
                  const updatedRow = applyFormulas({ ...rowData });
                  modifiedRows.set(rowId, updatedRow);
                  
                  // Track unique cell (row+field combination)
                  const cellKey = `${rowId}_${fieldName}`;
                  if (!editedCellKeys.has(cellKey)) {
                    editedCellKeys.add(cellKey);
                    modifiedFieldCount = editedCellKeys.size;
                  }
                  
                  // Highlight edited row
                  rowEl.style.backgroundColor = '#fffde7';
                  
                  console.log('focusout - Tracked row:', rowId, 'field:', fieldName, 'Total fields:', modifiedFieldCount);
                }
              }
            }
          }
          updateSaveButton();
        } catch (err) {
          console.error('Error tracking edits:', err);
        }
      }, 150);
    }
  });

  // Save Changes button handler
  document.getElementById('btnSaveChanges')?.addEventListener('click', async () => {
    if (modifiedRows.size === 0) {
      showAlert('No changes to save!', 'info');
      return;
    }

    const btn = document.getElementById('btnSaveChanges');
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="mdi mdi-loading mdi-spin"></i> Saving...';

    try {
      const rowsToSave = Array.from(modifiedRows.values());
      console.log('Saving rows:', rowsToSave);
      const result = await bulkSave(rowsToSave);
      console.log('Save result:', result);

      if (result.ok || result.success) {
        const savedCount = result.saved?.length || rowsToSave.length;
        showAlert(`Successfully saved ${savedCount} record(s)!`, 'success');
        clearModifiedRows();
        
        // Reload data
        await refreshWith();
      } else {
        showAlert('Error saving: ' + (result.message || result.error || 'Unknown error'), 'error');
      }
    } catch (error) {
      console.error('Save error:', error);
      showAlert('Error saving changes: ' + error.message, 'error');
    } finally {
      btn.disabled = false;
      btn.innerHTML = originalText;
    }
  });

  // Checkbox selection handler
  document.getElementById('orderSummaryGrid')?.addEventListener('change', function(e) {
    if (e.target.matches('.dt-cell--col-0 input[type="checkbox"]')) {
      const checkbox = e.target;
      const rowEl = checkbox.closest('.dt-row');
      if (!rowEl) return;
      
      // Find row index
      const allRows = document.querySelectorAll('#orderSummaryGrid .dt-scrollable .dt-row');
      let rowIndex = -1;
      allRows.forEach((r, i) => {
        if (r === rowEl) rowIndex = i;
      });
      
      if (rowIndex >= 0 && dt.options.data[rowIndex]) {
        const rowId = dt.options.data[rowIndex].id;
        if (rowId) {
          if (checkbox.checked) {
            selectedRowIds.add(rowId);
          } else {
            selectedRowIds.delete(rowId);
          }
          updateSelectionButtons();
        }
      }
    }
  });

  // Copy Selected button handler
  document.getElementById('btnCopySelected')?.addEventListener('click', async () => {
    if (selectedRowIds.size === 0) {
      showAlert('No rows selected!', 'warning');
      return;
    }

    const confirmed = await showConfirm(`Are you sure you want to copy ${selectedRowIds.size} selected row(s)?`, 'Confirm Copy');
    if (!confirmed) {
      return;
    }

    const btn = document.getElementById('btnCopySelected');
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="mdi mdi-loading mdi-spin"></i> Copying...';

    try {
      const ids = Array.from(selectedRowIds);
      console.log('Copying rows:', ids);
      const result = await bulkCopy(ids);
      console.log('Copy result:', result);

      if (result.ok || result.success) {
        const copiedCount = result.copied?.length || ids.length;
        showAlert(`Successfully copied ${copiedCount} row(s)!`, 'success');
        clearSelectedRows();
        
        // Reload data to show new copied rows
        await refreshWith();
      } else {
        showAlert('Error copying: ' + (result.message || result.error || 'Unknown error'), 'error');
      }
    } catch (error) {
      console.error('Copy error:', error);
      showAlert('Error copying rows: ' + error.message, 'error');
    } finally {
      btn.disabled = false;
      btn.innerHTML = originalText;
    }
  });

  // Delete Selected button handler
  document.getElementById('btnDeleteSelected')?.addEventListener('click', async () => {
    if (selectedRowIds.size === 0) {
      showAlert('No rows selected!', 'warning');
      return;
    }

    const confirmed = await showConfirm(`Are you sure you want to DELETE ${selectedRowIds.size} selected row(s)? This action cannot be undone!`, 'Confirm Delete', 'warning');
    if (!confirmed) {
      return;
    }

    const btn = document.getElementById('btnDeleteSelected');
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="mdi mdi-loading mdi-spin"></i> Deleting...';

    try {
      const ids = Array.from(selectedRowIds);
      console.log('Deleting rows:', ids);
      const result = await bulkDelete(ids);
      console.log('Delete result:', result);

      if (result.ok || result.success) {
        const deletedCount = result.deleted?.length || ids.length;
        showAlert(`Successfully deleted ${deletedCount} row(s)!`, 'success');
        clearSelectedRows();
        
        // Reload data
        await refreshWith();
      } else {
        showAlert('Error deleting: ' + (result.message || result.error || 'Unknown error'), 'error');
      }
    } catch (error) {
      console.error('Delete error:', error);
      showAlert('Error deleting rows: ' + error.message, 'error');
    } finally {
      btn.disabled = false;
      btn.innerHTML = originalText;
    }
  });

  // Artwork image modal preview
  document.addEventListener('click', function(e) {
    if (e.target.classList.contains('artwork-preview')) {
      const imgUrl = e.target.dataset.imgUrl;
      if (imgUrl) {
        showArtworkModal(imgUrl);
      }
    }
  });

  // Create artwork modal if not exists
  function showArtworkModal(imgUrl) {
    let modal = document.getElementById('artworkPreviewModal');
    if (!modal) {
      modal = document.createElement('div');
      modal.id = 'artworkPreviewModal';
      modal.className = 'modal fade';
      modal.setAttribute('tabindex', '-1');
      modal.innerHTML = `
        <div class="modal-dialog modal-dialog-centered modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Artwork Preview</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-4">
              <img id="artworkPreviewImage" src="" alt="Artwork" style="max-width:100%;max-height:100vh;object-fit:contain;border-radius:8px;">
            </div>
            <div class="modal-footer">
              <a id="artworkDownloadLink" href="" download class="btn btn-sm btn-primary">
                <i class="mdi mdi-download"></i> Download
              </a>
              <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      `;
      document.body.appendChild(modal);
    }
    
    const img = document.getElementById('artworkPreviewImage');
    const downloadLink = document.getElementById('artworkDownloadLink');
    img.src = imgUrl;
    downloadLink.href = imgUrl;
    
    const bsModal = new bootstrap.Modal(modal);
    bsModal.show();
  }

  // Artwork upload handler
  document.addEventListener('click', function(e) {
    if (e.target.closest('.artwork-upload-btn')) {
      const btn = e.target.closest('.artwork-upload-btn');
      const cell = btn.closest('.dt-cell');
      if (!cell) return;
      
      // Get row data
      const rowEl = cell.closest('.dt-row');
      if (!rowEl) return;
      
      const allRows = document.querySelectorAll('#orderSummaryGrid .dt-scrollable .dt-row');
      let rowIndex = -1;
      allRows.forEach((r, i) => {
        if (r === rowEl) rowIndex = i;
      });
      
      if (rowIndex < 0 || !dt.options.data[rowIndex]) return;
      
      const rowData = dt.options.data[rowIndex];
      const rowId = rowData.id;
      
      // Show upload modal
      showArtworkUploadModal(rowId, rowIndex, cell);
    }
  });

  // Create artwork upload modal
  function showArtworkUploadModal(rowId, rowIndex, cell) {
    let modal = document.getElementById('artworkUploadModal');
    if (!modal) {
      modal = document.createElement('div');
      modal.id = 'artworkUploadModal';
      modal.className = 'modal fade';
      modal.setAttribute('tabindex', '-1');
      modal.innerHTML = `
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Upload Artwork</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="mb-3">
                <label class="form-label">Select Image</label>
                <input type="file" class="form-control" id="artworkFileInput" accept="image/*">
              </div>
              <div id="artworkPreviewContainer" class="text-center mb-3" style="display:none;">
                <img id="artworkUploadPreview" src="" alt="Preview" style="max-width:100%;max-height:200px;border-radius:8px;border:1px solid #ddd;">
              </div>
              <div id="artworkUploadProgress" class="progress mb-3" style="display:none;height:5px;">
                <div class="progress-bar progress-bar-striped progress-bar-animated" style="width:0%"></div>
              </div>
              <div id="artworkUploadError" class="alert alert-danger" style="display:none;"></div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-primary" id="btnUploadArtwork" disabled>
                <i class="mdi mdi-upload"></i> Upload
              </button>
            </div>
          </div>
        </div>
      `;
      document.body.appendChild(modal);
      
      // File input change handler
      document.getElementById('artworkFileInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const previewContainer = document.getElementById('artworkPreviewContainer');
        const previewImg = document.getElementById('artworkUploadPreview');
        const uploadBtn = document.getElementById('btnUploadArtwork');
        const errorDiv = document.getElementById('artworkUploadError');
        
        errorDiv.style.display = 'none';
        
        if (file) {
          // Validate file type
          if (!file.type.startsWith('image/')) {
            errorDiv.textContent = 'Please select an image file.';
            errorDiv.style.display = 'block';
            uploadBtn.disabled = true;
            previewContainer.style.display = 'none';
            return;
          }
          
          // Validate file size (max 5MB)
          if (file.size > 5 * 1024 * 1024) {
            errorDiv.textContent = 'File size must be less than 5MB.';
            errorDiv.style.display = 'block';
            uploadBtn.disabled = true;
            previewContainer.style.display = 'none';
            return;
          }
          
          // Show preview
          const reader = new FileReader();
          reader.onload = function(e) {
            previewImg.src = e.target.result;
            previewContainer.style.display = 'block';
            uploadBtn.disabled = false;
          };
          reader.readAsDataURL(file);
        } else {
          previewContainer.style.display = 'none';
          uploadBtn.disabled = true;
        }
      });
    }
    
    // Reset modal state
    document.getElementById('artworkFileInput').value = '';
    document.getElementById('artworkPreviewContainer').style.display = 'none';
    document.getElementById('artworkUploadProgress').style.display = 'none';
    document.getElementById('artworkUploadError').style.display = 'none';
    document.getElementById('btnUploadArtwork').disabled = true;
    
    // Store current row info
    modal.dataset.rowId = rowId;
    modal.dataset.rowIndex = rowIndex;
    
    // Upload button handler
    const uploadBtn = document.getElementById('btnUploadArtwork');
    const newUploadBtn = uploadBtn.cloneNode(true);
    uploadBtn.parentNode.replaceChild(newUploadBtn, uploadBtn);
    
    newUploadBtn.addEventListener('click', async function() {
      const fileInput = document.getElementById('artworkFileInput');
      const file = fileInput.files[0];
      if (!file) return;
      
      const progressDiv = document.getElementById('artworkUploadProgress');
      const progressBar = progressDiv.querySelector('.progress-bar');
      const errorDiv = document.getElementById('artworkUploadError');
      
      progressDiv.style.display = 'block';
      progressBar.style.width = '0%';
      errorDiv.style.display = 'none';
      newUploadBtn.disabled = true;
      newUploadBtn.innerHTML = '<i class="mdi mdi-loading mdi-spin"></i> Uploading...';
      
      try {
        const formData = new FormData();
        formData.append('artwork', file);
        
        const orderId = modal.dataset.rowId;
        
        const response = await fetch(`/order-summary/upload-artwork/${orderId}`, {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
          },
          body: formData
        });
        
        progressBar.style.width = '100%';
        
        const result = await response.json();
        
        if (result.success || result.ok) {
          // Update the cell with new image
          const imgUrl = result.path.startsWith('http') ? result.path : `/storage/${result.path}`;
          
          // Update DataTable data
          const rIdx = parseInt(modal.dataset.rowIndex);
          if (dt.options.data[rIdx]) {
            dt.options.data[rIdx].artwork = result.path;
          }
          
          // Refresh the cell content
          const cellContent = cell.querySelector('.dt-cell__content');
          if (cellContent) {
            cellContent.innerHTML = `
              <div style="display:flex;justify-content:center;align-items:center;width:100%;height:100%;gap:4px;">
                <img src="${imgUrl}" alt="Artwork" class="artwork-preview" data-img-url="${imgUrl}" 
                style="width:35px; height:35px;object-fit:cover; border-radius:4px; cursor:pointer; border:1px solid #535252ff;">
                <button type="button" class="btn btn-sm btn-outline-secondary artwork-upload-btn" style="padding:1px 4px;font-size:9px;" title="Change">
                  <i class="mdi mdi-pencil"></i>
                </button>
              </div>
            `;
          }
          
          // Close modal
          bootstrap.Modal.getInstance(modal)?.hide();
        } else {
          throw new Error(result.message || 'Upload failed');
        }
      } catch (err) {
        console.error('Upload error:', err);
        errorDiv.textContent = err.message || 'Failed to upload artwork.';
        errorDiv.style.display = 'block';
      } finally {
        newUploadBtn.disabled = false;
        newUploadBtn.innerHTML = '<i class="mdi mdi-upload"></i> Upload';
      }
    });
    
    const bsModal = new bootstrap.Modal(modal);
    bsModal.show();
  }
})();