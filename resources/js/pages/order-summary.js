const DEFAULT_SELECTED_COLUMNS = ["serial_no", "factory", "buyer", "department", "order_type", "tp_rcvd_date", "artwork", "item", "style_number_name", "job_no", "last_update_date", "commercial_contract_number", "po_number", "colors", "quantity_ticket", "pac", "quantity_pcs", "delay_planning_inspection", "delay_rfi_proposed", "delay_ldd_proposed", "buyers_feedback_on_delay", "reprint_rfi_sd", "reprint_days_left", "reprint_shipment_mode", "discount_penalty_percent", "discount_value", "po_wise_ldd_etd", "po_wise_rfi_sd", "days_left_in_hand", "shipment_status", "fabric_type", "gsm", "composition", "sustainability", "fob", "fob_value", "yarn_status", "fabric_status", "trims_status", "ffp_status", "prod_file_status", "bulk_hangr_submit_date", "bulk_hangr_approv_date", "bulk_hangr_status", "garment_production_status", "rfi_plan_date", "rfi_diff_in_plan", "reason_of_discount_penalty", "remarks"];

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
  if (field === 'last_update_date') return 120;

  // Delay Summary
  if (field === 'delay_rfi_proposed') return 120;
  if (field === 'delay_ldd_proposed') return 120;
  if (field === 'reprint_date') return 120;
  if (field === 'reprint_ldd_etd') return 120;
  if (field === 'reprint_rfi_sd') return 120;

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
  if (field === 'class') return 100; 
  if (field === 'department') return 120;
  if (field === 'item') return 120;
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
  if (field === 'yarn inhouse_req') return 110;
  if (field === 'textile_lead_time_days') return 110;
  if (field === 'print_embr_time_days') return 110;
  if (field === 'garment_lead_time_days') return 110;
  if (field === 'add_ldd_rfi_time_days') return 110;
  if (field === 'total_lead_time_days') return 110;
  if (field === 'proposed_ldd_etd') return 110;
  if (field === 'act_leadtime_vs_po') return 110;
  if (field === 'actual_leadtime_vs_confirm') return 120;
  if (field === 'retail_price') return 70;
  if (field === 'avg_yarn_price') return 100;
  if (field === 'yarn_value') return 70;
  if (field === 'trims_cost') return 70;
  if (field === 'trims_value') return 70;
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
  if (field === 'total_discounted_value') return 100;
  if (field === 'payment_rcvd_status') return 100;



  if (field === 'artwork') return 80; // Artwork column narrow width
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
 * Parse MM/DD/YYYY safely (NO timezone issue)
 */
function parseMDY(dateStr){
  if (!dateStr) return null;
  const [m, d, y] = dateStr.split('/').map(Number);
  if (!m || !d || !y) return null;
  return new Date(y, m - 1, d, 12); // 12:00 avoids TZ shift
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
        editable: (permMap?.[c.field]?.can_edit ?? true) && c.editable !== false,
        width: calculatedWidth,
        resizable: false, // Disable resizing to maintain alignment
        align: 'center', // Center align all columns
        format: (val) => {
          if (val === null || val === undefined) return '';
          
          // Artwork field - show as 40x40 image preview centered, click for modal
          if (c.field === 'artwork' && val) {
            const imgUrl = val.startsWith('http') ? val : `/storage/${val}`;
            return `<div style="display:flex;justify-content:center;align-items:center;width:100%;height:100%;"><img src="${imgUrl}" alt="Artwork" class="artwork-preview" data-img-url="${imgUrl}" style="width:40px;height:40px;object-fit:cover;border-radius:4px;cursor:pointer;border:1px solid #e5e7eb;" onerror="this.style.display='none'"></div>`;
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

      // Add dropdown configuration if specified
      if (c.type === 'dropdown' && c.source) {
        column.dropdown = {
          items: () => getDropdownOptions(c.source)
        };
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
  const res = await fetch("/order-summary/meta");
  return res.json();
}
function fillSelect(id, values){
  const el = document.getElementById(id);
  if (!el) return;
  el.innerHTML = "";
  (values || []).forEach(v=>{
    const opt=document.createElement("option");
    opt.value=v; opt.textContent=v;
    el.appendChild(opt);
  });
}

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
  
  const totalRows = rows.length;
  const totalOrderQty = rows.reduce((sum, r) => sum + num(r.quantity_ticket), 0);
  const totalFobValue = rows.reduce((sum, r) => sum + num(r.fob_value), 0);
  const totalOrderPcs = rows.reduce((sum, r) => sum + num(r.quantity_pcs), 0);
  
  kpiDiv.innerHTML = `
    <div class="col-lg-3 col-md-6">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-shrink-0">
              <div class="avatar-sm bg-primary-lighten rounded">
                <i class="ti ti-file-text fs-20 text-primary"></i>
              </div>
            </div>
            <div class="flex-grow-1 ms-3">
              <h4 class="mb-1">${totalRows.toLocaleString()}</h4>
              <p class="text-muted mb-0">Total Orders</p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-shrink-0">
              <div class="avatar-sm bg-success-lighten rounded">
                <i class="ti ti-package fs-20 text-success"></i>
              </div>
            </div>
            <div class="flex-grow-1 ms-3">
              <h4 class="mb-1">${totalOrderQty.toLocaleString()}</h4>
              <p class="text-muted mb-0">Total Quantity (Ticket)</p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-shrink-0">
              <div class="avatar-sm bg-info-lighten rounded">
                <i class="ti ti-box fs-20 text-info"></i>
              </div>
            </div>
            <div class="flex-grow-1 ms-3">
              <h4 class="mb-1">${totalOrderPcs.toLocaleString()}</h4>
              <p class="text-muted mb-0">Total Quantity (PCS)</p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-shrink-0">
              <div class="avatar-sm bg-warning-lighten rounded">
                <i class="ti ti-currency-dollar fs-20 text-warning"></i>
              </div>
            </div>
            <div class="flex-grow-1 ms-3">
              <h4 class="mb-1">$${totalFobValue.toLocaleString('en-US', {minimumFractionDigits: 2})}</h4>
              <p class="text-muted mb-0">Total FOB Value</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  `;
}

function collectAllRows(dt){
  return dt.datamanager.getRows().map(r => r);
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
    const meta = await fetchMeta();
    fillSelect("filterBuyer", meta.buyers);
    fillSelect("filterBrand", meta.brands);
    fillSelect("filterStyle", meta.styles);
    fillSelect("filterItem", meta.items);
    fillSelect("filterJobNo", meta.job_nos);
    fillSelect("filterContractNo", meta.contract_nos);
  } catch (e) {
    console.warn("Order Summary meta load failed", e);
  }

  const load = async () => {
    const data = (await fetchData(collectFilters())).map(r => applyFormulas({...r}));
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
    takeAvailableSpace: false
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
      if (el) Array.from(el.options).forEach(o => o.selected = false);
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
              <img id="artworkPreviewImage" src="" alt="Artwork" style="max-width:100%;max-height:70vh;object-fit:contain;border-radius:8px;">
            </div>
            <div class="modal-footer">
              <a id="artworkDownloadLink" href="" download class="btn btn-primary">
                <i class="mdi mdi-download"></i> Download
              </a>
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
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
})();