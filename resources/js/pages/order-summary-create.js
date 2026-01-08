/**
 * Order Summary Create Page (Excel-like entry)
 * - Separate from Index page
 * - Add Row + Save
 * - Dropdown options loaded from /order-summary/dropdown-data
 */

// SweetAlert2 Helper Functions with Fallback
function showAlert(message, icon = 'info') {
    console.log('showAlert called:', message, icon);
    console.log('Swal available:', typeof Swal !== 'undefined');
    
    if (typeof Swal !== 'undefined') {
        console.log('Using SweetAlert2');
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
        console.log('SweetAlert2 not available, using browser alert');
        alert(message);
    }
}

async function showConfirm(message, title = 'Confirm', type = 'question') {
    console.log('showConfirm called:', message, title, type);
    console.log('Swal available:', typeof Swal !== 'undefined');
    
    if (typeof Swal !== 'undefined') {
        console.log('Using SweetAlert2 confirm dialog');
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
        console.log('SweetAlert2 not available, using browser confirm');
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
        // console.log('Dropdown data loaded:', DROPDOWN_DATA);
    } catch (error) {
        // console.error('Error loading dropdown data:', error);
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

function fieldType(field, label){
  const l = (label || "").toLowerCase();
  const f = (field || "").toLowerCase();

  // DAYS first (so fields containing ldd/rfi but ending with days stay numeric)
  if (f.includes("days") || f.endsWith("_days") || f.includes("time_days") || f.includes("lead_time_days")) return "days";

  // Dates
  if (l.includes("date") || f.endsWith("_date") || f.includes("ldd") || f.includes("etd") || f.includes("rfi") || f.includes("pcd") || f.includes("psd") || f.includes("ped")) return "date";

  // Numbers (qty/value etc)
  if (f.includes("qty") || f.includes("quantity") || f.includes("value") || f.includes("fob") || f.includes("gsm") || f.includes("smv") || f.includes("kg") || f.includes("doz") || f.includes("percent") || f.includes("%")) return "number";

  return "text";
}


// A small set of "core module" fields that should be dropdowns
function num(v){ const n = Number(v); return Number.isFinite(n) ? n : 0; }
function todayISO(){ return new Date().toISOString().slice(0,10); }

// Month names for date formatting
const MONTH_NAMES = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

// Convert YYYY-MM-DD to D-Mon-YYYY for display (e.g., 1-Jan-2025)
function formatDateDMY(dateStr) {
  if (!dateStr) return '';
  const parts = dateStr.split('-');
  if (parts.length === 3 && parts[0].length === 4) {
    const year = parts[0];
    const monthIdx = parseInt(parts[1]) - 1;
    const day = parseInt(parts[2]);
    if (monthIdx >= 0 && monthIdx < 12) {
      return `${day}-${MONTH_NAMES[monthIdx]}-${year}`;
    }
  }
  return dateStr;
}

// Convert D-Mon-YYYY to YYYY-MM-DD for storage
function parseDateDMY(dateStr) {
  if (!dateStr) return '';
  // Match D-Mon-YYYY format (e.g., 1-Jan-2025)
  const match = dateStr.match(/^(\d{1,2})-(\w{3})-(\d{4})$/);
  if (match) {
    const day = match[1].padStart(2, '0');
    const monthIdx = MONTH_NAMES.findIndex(m => m.toLowerCase() === match[2].toLowerCase());
    if (monthIdx !== -1) {
      const month = String(monthIdx + 1).padStart(2, '0');
      return `${match[3]}-${month}-${day}`;
    }
  }
  // Try D-M-YYYY format as fallback
  const parts = dateStr.split('-');
  if (parts.length === 3 && parts[2].length === 4) {
    const day = parts[0].padStart(2, '0');
    const month = parts[1].padStart(2, '0');
    return `${parts[2]}-${month}-${day}`;
  }
  return dateStr; // Already YYYY-MM-DD
}

function addDays(dateStr, days){
  // Handle D-Mon-YYYY format (e.g., 1-Jan-2025)
  let isoDate = dateStr;
  if (dateStr && /^\d{1,2}-\w{3}-\d{4}$/.test(dateStr)) {
    isoDate = parseDateDMY(dateStr);
  } else if (dateStr && /^\d{1,2}-\d{1,2}-\d{4}$/.test(dateStr)) {
    isoDate = parseDateDMY(dateStr);
  }
  const d = new Date(isoDate);
  if (Number.isNaN(d.getTime())) return null;
  d.setDate(d.getDate() + days);
  // Return in D-Mon-YYYY format
  return formatDateDMY(d.toISOString().slice(0,10));
}
function subDays(dateStr, days){ return addDays(dateStr, -days); }
function diffDays(a,b){
  // Handle D-Mon-YYYY format
  let isoA = a, isoB = b;
  if (a && /^\d{1,2}-\w{3}-\d{4}$/.test(a)) isoA = parseDateDMY(a);
  else if (a && /^\d{1,2}-\d{1,2}-\d{4}$/.test(a)) isoA = parseDateDMY(a);
  if (b && /^\d{1,2}-\w{3}-\d{4}$/.test(b)) isoB = parseDateDMY(b);
  else if (b && /^\d{1,2}-\d{1,2}-\d{4}$/.test(b)) isoB = parseDateDMY(b);
  const da=new Date(isoA), db=new Date(isoB);
  if (Number.isNaN(da.getTime())||Number.isNaN(db.getTime())) return null;
  return Math.round((da.getTime()-db.getTime())/(1000*60*60*24));
}

// Check if field is dropdown based on config
function isDropdownField(field, config) {
  const columnConfig = config.columns?.find(c => c.field === field);
  return columnConfig?.type === 'dropdown' && columnConfig?.source;
}

// Get dropdown source for field
function getDropdownSource(field, config) {
  const columnConfig = config.columns?.find(c => c.field === field);
  return columnConfig?.source;
}

async function fetchMeta(){
  const res = await fetch("/order-summary/meta");
  return res.json();
}

// Legacy function - kept for backward compatibility but not used with new dropdown system
function getSelectOptions(meta, field){
  console.warn('getSelectOptions is deprecated, use getDropdownOptions instead');
  return [];
}

function cellWidthClass(label){
  if (!label) return "";
  if (label.includes("Remarks") || label.includes("Description")) return "w-220";
  if (label.includes("Date") || label.includes("LDD") || label.includes("RFI") || label.includes("ETD") || label.includes("ETA")) return "w-160";
  if (label === "PAC" || label === "SMV" || label === "FOB") return "w-120";
  return "";
}

function buildHeader(columns){
  const groupRow = document.getElementById("osEntryGroupRow");
  const headerRow = document.getElementById("osEntryHeaderRow");

  // Clear existing dynamic headers (keep the S/L column)
  const existingGroupHeaders = groupRow.querySelectorAll('th:not(:first-child)');
  existingGroupHeaders.forEach(th => th.remove());

  const existingColHeaders = headerRow.querySelectorAll('th:not(:first-child)');
  existingColHeaders.forEach(th => th.remove());

  let current = null;
  let span = 0;
  const flush = () => {
    if (!current) return;
    const th = document.createElement("th");
    th.className = "os-group";
    th.colSpan = span;
    th.textContent = current;
    groupRow.appendChild(th);
  };

  columns.forEach(c => {
    const grp = c.group || "Group";
    if (current === null) { current = grp; span = 1; }
    else if (grp === current) { span += 1; }
    else { flush(); current = grp; span = 1; }

    const th = document.createElement("th");
    th.textContent = c.label;
    th.className = "os-col " + cellWidthClass(c.label);
    headerRow.appendChild(th);
  });

  flush();
}

function buildRow(columns, meta, rowIndex, config){
  const tr = document.createElement("tr");
  tr.dataset.rowIndex = String(rowIndex);

  const sl = document.createElement("td");
  sl.textContent = String(rowIndex + 1);
  sl.style.width = "60px";
  sl.style.minWidth = "60px";
  sl.style.maxWidth = "60px";
  sl.style.textAlign = "center";
  sl.style.fontWeight = "600";
  sl.style.backgroundColor = "#f8fafc";
  tr.appendChild(sl);

  columns.forEach(c => {
    const td = document.createElement("td");
    td.className = cellWidthClass(c.label);

    const canEdit = c.editable !== false;
    const isArtwork = c.field === "artwork";
    const isSelect = isDropdownField(c.field, config);
    const type = (c.type || fieldType(c.field, c.label));

    let input;
    if (!canEdit){
      input = document.createElement("input");
      input.type = "text";
      input.disabled = true;
      input.placeholder = "Auto";
    } else if (isArtwork){
      input = document.createElement("input");
      input.type = "file";
      input.accept = "image/*";
    } else if (isSelect){
      input = document.createElement("select");
        if (c.multiple) {
            input.multiple = true;
            input.classList.add('select2-single');
        }
        if (c.tags === true && c.multiple === true) {
            input.classList.remove('select2-single');
            input.classList.add('select2-tags');
        }
      const empty = document.createElement("option");
      empty.value = "";
      empty.textContent = "Select";
      empty.disabled = true;
      input.appendChild(empty);

      const source = getDropdownSource(c.field, config);
      const opts = getDropdownOptions(source);
      // console.log(`Dropdown for ${c.field}:`, opts); // Debug log
      opts.forEach(opt => {
        const optEl = document.createElement("option");
        optEl.value = opt.value;
        optEl.textContent = opt.label;
        input.appendChild(optEl);
      });
    } else {
      input = document.createElement("input");
      if (type === "number") {
        input.type = "number";
      } else if (type === "date") {
        input.type = "text";
        input.placeholder = "D-Mon-YYYY";
        input.dataset.isDate = "true";
        input.classList.add('flatpickr-input');
        
        // Initialize flatpickr after the element is added to DOM
        setTimeout(() => {
          if (typeof flatpickr !== 'undefined') {
            flatpickr(input, {
              dateFormat: "d-M-Y",
              allowInput: true,
              altInput: true,
              altFormat: "d-M-Y",
              static: true, // Prevents calendar from repositioning
              appendTo: document.body // Ensures proper positioning
            });
          }
        }, 100);
      } else {
        input.type = "text";
      }
    }

    input.dataset.field = c.field;
    input.classList.add('form-control', 'form-control-sm');

    // Apply consistent styling for all inputs
    td.appendChild(input);

    if (!input.disabled) {
      input.addEventListener("input", () => applyFormulasForRow(tr));
      input.addEventListener("change", () => applyFormulasForRow(tr));
    }
    tr.appendChild(td);
  });

  return tr;
}


function applyFormulasForRow(tr){
  const get = (field) => tr.querySelector(`[data-field="${field}"]`)?.value || "";
  const set = (field, value) => {
    const el = tr.querySelector(`[data-field="${field}"]`);
    if (!el) return;
    el.value = value ?? "";
  };

  const qt = num(get("quantity_ticket"));
  const pac = num(get("pac"));
  if (qt && pac) set("quantity_pcs", String(qt * pac));

  const ldd = get("po_wise_ldd_etd");
  if (ldd) set("po_wise_rfi_sd", subDays(ldd, 10) || "");

  const rfi = get("po_wise_rfi_sd");
  if (rfi) set("days_left_in_hand", String(diffDays(rfi, todayISO()) ?? ""));

  const rldd = get("reprint_ldd_etd");
  if (rldd) set("reprint_rfi_sd", subDays(rldd, 10) || "");

  const rrfi = get("reprint_rfi_sd");
  if (rrfi) set("reprint_days_left", String(diffDays(rrfi, todayISO()) ?? ""));

  const nego = get("nego_order_confm_date");
  const ylt = num(get("yarn_lead_time_days"));
  if (nego && ylt) set("yarn_inhouse_req", addDays(nego, ylt) || "");

  const yih = get("yarn_inhouse_req");
  const tlt = num(get("textile_lead_time_days"));
  if (yih && tlt) set("fab_inhouse_req", addDays(yih, tlt) || "");

  const total = num(get("yarn_lead_time_days")) + num(get("textile_lead_time_days")) + num(get("print_embr_time_days")) + num(get("garment_lead_time_days")) + num(get("add_ldd_rfi_time_days"));
  if (total) set("total_lead_time_days", String(total));

  if (nego && total) set("proposed_ldd_etd", addDays(nego, total) || "");

  // Actual Leadtime Vs Confirm (Days) = PO wise RFI/SD - Actual Order Confirm Date
  const aoc = get("actual_order_confirm_date");
  if (rfi && aoc) set("actual_leadtime_vs_confirm", String(diffDays(rfi, aoc) ?? ""));
  // PO Need Date vs Act RFI = PO wise RFI/SD - Total Lead Time (Days)
  if (rfi && total) set("po_need_date_vs_act_rfi", addDays(rfi, -total) || "");

  // Act. Leadtime vs PO (Days) = PO wise RFI/SD - Actual PO Issue Date
  const apo = get("actual_po_issue_date");
  if (rfi && apo) set("act_leadtime_vs_po", String(diffDays(rfi, apo) ?? ""));


  const fob = num(get("fob"));
  const qpcs = num(get("quantity_pcs"));
  if (fob && qpcs) set("fob_value", (fob * qpcs).toFixed(2));

  const discP = num(get("discount_penalty_percent"));
  const fobv = num(get("fob_value"));
  if (fobv && discP) set("discount_value", (fobv * (discP/100)).toFixed(2));

  // ===== Additional Live Calculations =====

  // Trims Value = Trims Cost/PC * Quantity (PCS)
  const trimsCost = num(get("trims_cost_per_pc"));
  if (trimsCost && qpcs) set("trims_value", (trimsCost * qpcs).toFixed(2));

  // Trims Value % = (Trims Value / FOB Value) * 100
  const trimsVal = num(get("trims_value"));
  if (trimsVal && fobv) set("trims_value_percent", ((trimsVal / fobv) * 100).toFixed(2));

  // Cutting Req Qty (PCS) = quantity_pcs + (quantity_pcs * cutting_percent / 100)
  const cuttingP = num(get("cutting_percent"));
  if (qpcs && cuttingP) set("cutting_req_quantity_pcs", (qpcs + (qpcs * cuttingP / 100)).toFixed(2));

// Total Yarn Requirement (KG) Calculation (Excel formula based)
const gross = num(get("gross_consump_kg_doz"));              // CE4 = 2.00
const lossP = num(get("knitting_dyeing_process_loss_percent")); // CF4 = 10
const cutP  = num(get("cutting_percent"));                   // CG4 = 2
const cutReq = num(get("cutting_req_quantity_pcs"));         // CH4 = 59725.08

if (gross && cutReq) {
    const basicReq = (cutReq * gross) / 12;
    const totalYarn =
        basicReq * (1 + ((lossP + cutP) / 100));

    set("total_yarn_requirement_kg", Math.round(totalYarn));
}


  // Yarn Value As Per Requirement = Avg Yarn Price/KG * Total Yarn Requirement (KG)
  const avgYarn = num(get("avg_yarn_price_per_kg"));
  const totalYarnReq = num(get("total_yarn_requirement_kg"));
  if (avgYarn && totalYarnReq) set("yarn_value_as_per_requirement", (avgYarn * totalYarnReq).toFixed(2));

  // Yarn Purchase Balance (KG) = Purchased - Total Requirement
  const yarnPurchased = num(get("yarn_purchased_quantity_kg"));
  if (yarnPurchased && totalYarnReq) set("yarn_purchase_balance_kg", (yarnPurchased - totalYarnReq).toFixed(2));

  // Yarn Purchase Balance Value = Avg Yarn Price * Yarn Purchase Balance (KG)
  const yarnBal = num(get("yarn_purchase_balance_kg"));
  if (avgYarn && yarnBal) set("yarn_purchase_balance_value", (avgYarn * yarnBal).toFixed(2));

  // Yarn Value % = (Yarn Value / FOB Value) * 100
  const yarnVal = num(get("yarn_value_as_per_requirement"));
  if (yarnVal && fobv) set("yarn_value_percent", ((yarnVal / fobv) * 100).toFixed(2));

  // Fabric Delay From PCD (Days) = fabric_closing_plan_date - pcd
  const pcd = get("pcd");
  const fcpd = get("fabric_closing_plan_date");
  if (pcd && fcpd) set("fabric_delay_from_pcd_days", String(diffDays(fcpd, pcd) ?? ""));

  // RFI Diff. In Plan = diff(RFI Plan Date, PO wise RFI/SD)
  const rfiPlan = get("rfi_plan_date");
  if (rfi && rfiPlan) set("rfi_diff_in_plan", String(diffDays(rfi, rfiPlan) ?? ""));

  // Short/Excess (Ticket) = Quantity Ticket - Shipout Quantity Ticket
  const shipT = num(get("shipout_quantity_ticket")) || num(get("shipout_ticket"));
  if (qt && shipT) set("short_excess_ticket", String(qt - shipT));

  // Short/Excess (PCS) = Quantity PCS - Shipout Quantity PCS
  const shipP = num(get("shipout_quantity_pcs")) || num(get("shipout_pcs"));
  if (qpcs && shipP) set("short_excess_pcs", String(qpcs - shipP));

  // Shipout Value (USD) = Shipout Qty Ticket * FOB
  if (shipT && fob) set("shipout_value_usd", (shipT * fob).toFixed(2));

  // ===== Discounted FOB / Discounted Shipout / Total Discounted =====

  // helper: handles "3%", "3", "1,760"
  function toNum(v) {
    if (v === null || v === undefined) return NaN;
    const s = String(v).trim().replace(/,/g, "").replace("%", "");
    const n = parseFloat(s);
    return Number.isFinite(n) ? n : NaN;
  }

  // Inputs (use existing keys in your table)
  const fobRaw = toNum(get("fob")); // ✅ your FOB field is "fob"
  const shipTVal = toNum(get("shipout_quantity_ticket")) || toNum(get("shipout_ticket"));
  const shipVal = toNum(get("shipout_value_usd"));

  // Discount field (your actual key)
  let disc = toNum(get("final_discount_penalty_percent")); // ✅ not "final_discount_penalty_percent"

  // Normalize %
  // if user enters 3 or "3%" => 0.03
  // if user enters 0.03 => keep
  if (Number.isFinite(disc) && disc > 1) disc = disc / 100;

  if (!isNaN(fobRaw) && !isNaN(shipTVal) && !isNaN(shipVal) && !isNaN(disc)) {
    // keep RAW first (Excel-like)
    const dfobRaw = fobRaw * (1 - disc);             // e.g. 1.7072
    set("discounted_fob_price", dfobRaw.toFixed(2)); // e.g. 1.71

    const dShipRaw = shipTVal * dfobRaw;             // e.g. 1707.2
    const dShip0 = Math.round(dShipRaw);             // Excel screenshot style: 1707
    set("discounted_shipout_value", String(dShip0));

    const total0 = Math.round(shipVal - dShip0);     // e.g. 1760 - 1707 = 53
    set("total_discounted_value", String(total0));
  } else {
    // clear if inputs missing
    set("discounted_fob_price", "");
    set("discounted_shipout_value", "");
    set("total_discounted_value", "");
  }




  // Short/Excess Ship Value = Short/Excess Ticket * FOB
  const seT = num(get("short_excess_ticket"));
  if (seT && fob) set("short_excess_ship_value", (seT * fob).toFixed(2));


}

function collectRows(columns){
  const body = document.getElementById("osEntryBody");
  const rows = [];
  body.querySelectorAll("tr").forEach(tr => {
    const obj = {};
    tr.querySelectorAll("input,select").forEach(el => {
      const field = el.dataset.field;
      if (!field) return;
      obj[field] = el.value ?? null;
    });
    // skip fully empty rows
    const any = Object.values(obj).some(v => v !== null && v !== "");
    if (any) rows.push(obj);
  });
  return rows;
}

async function saveRows(columns){
  const body = document.getElementById("osEntryBody");
  const rows = [];
  const fd = new FormData();

  body.querySelectorAll("tr").forEach((tr, idx) => {
    const obj = {};
    tr.querySelectorAll("input,select").forEach(el => {
      const field = el.dataset.field;
      if (!field) return;
      if (el.type === "file") {
        const file = el.files && el.files[0];
        if (file) fd.append(`artwork_${idx}`, file);
      } else {
        let value = el.value ?? null;
        // Convert D-M-YYYY dates to YYYY-MM-DD for storage
        if (el.dataset.isDate === "true" && value) {
          value = parseDateDMY(value);
        }
        obj[field] = value;
      }
    });
    const any = Object.values(obj).some(v => v !== null && v !== "");
    if (any) rows.push(obj);
  });

  fd.append("rows", JSON.stringify(rows));

  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || "";

  const res = await fetch("/order-summary/store-bulk", {
    method: "POST",
    body: fd,
    headers: {
      'X-CSRF-TOKEN': csrfToken,
      'Accept': 'application/json'
    }
  });

  // Check if response is ok before parsing JSON
  if (!res.ok) {
    const text = await res.text();
    console.error('Server error:', text);
    return { ok: false, message: 'Server error: ' + res.status };
  }

  return res.json();
}

(async function init(){
  const config = window.__ORDER_SUMMARY_CONFIG__ || {};
  const perm = window.__ORDER_SUMMARY_COLUMN_PERM__ || {};
  const cols = (config.columns || [])
    .filter(c => (perm?.[c.field]?.can_view ?? true))
    .map(c => ({...c, editable: (perm?.[c.field]?.can_edit ?? true) && c.editable !== false}));

  // Load dropdown data first
  await loadDropdownData();

  // Load dropdown meta (legacy support)
  let meta = {};
  try { meta = await fetchMeta(); } catch(e) { console.warn("meta failed", e); }

  buildHeader(cols);

  const body = document.getElementById("osEntryBody");
  const copyFromFirstRow = (newTr) => {
    const first = document.querySelector("#osEntryBody tr");
    if (!first) return;
    first.querySelectorAll("input,select").forEach(el => {
      const field = el.dataset.field;
      if (!field) return;
      const target = newTr.querySelector(`[data-field="${field}"]`);
      if (!target) return;
      if (el.type === "file") return; // don't copy file
      target.value = el.value;
    });
    applyFormulasForRow(newTr);
  };

  const add = () => {
    const idx = body.querySelectorAll("tr").length;
    const tr = buildRow(cols, meta, idx, config);
    body.appendChild(tr);
    applyFormulasForRow(tr);
    if (idx > 0) copyFromFirstRow(tr);
      initSelect2();
  };

  // start with 1 row
  add();

  document.getElementById("btnAddRow")?.addEventListener("click", add);

  document.getElementById("btnSaveRows")?.addEventListener("click", async () => {
    console.log('Save button clicked');
    
    try {
      const resp = await saveRows(cols);
      console.log('Save response:', resp);
      
      if (!resp?.ok){
        showAlert(resp?.message || "Save failed", 'error');
        return;
      }
      
      showAlert("Data saved successfully!", 'success');
      
      // Redirect after a short delay to show the success message
      setTimeout(() => {
        window.location.href = "/order-summary";
      }, 1500);
      
    } catch (error) {
      console.error('Save error:', error);
      showAlert("An error occurred while saving: " + error.message, 'error');
    }
  });
})();

function initSelect2() {
    if ($('.select2-tags').length) {
        $('.select2-tags').select2({
            tags: true,
        });
    }
    if ($('.select2-single').length) {
        $('.select2-single').select2();
    }
}
