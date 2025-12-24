const DEFAULT_SELECTED_COLUMNS = ["serial_no", "buyer", "department", "order_type", "tp_rcvd_date", "artwork", "item", "style_number_name", "job_no", "last_update_date", "colors", "quantity_pcs", "delay_planning_inspection", "delay_rfi_proposed", "delay_ldd_proposed", "buyers_feedback_on_delay", "reprint_rfi_sd", "reprint_days_left", "reprint_shipment_mode", "discount_penalty_percent", "discount_value", "po_wise_rfi_sd", "days_left_in_hand", "shipment_status", "fabric_type", "gsm", "composition", "sustainability", "actual_leadtime_vs_confirm", "actual_po_issue_date", "short_order_status", "yarn_booking_date", "yarn_status", "fabric_status", "trims_status", "ffp_status", "prod_file_status", "bulk_hangr_submit_date", "bulk_hangr_approv_date", "bulk_hangr_status", "garment_production_status", "rfi_plan_date", "rfi_diff_in_plan", "reason_of_discount_penalty", "remarks"];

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


function formatCell(val, col){
  if (val === null || typeof val === "undefined") return "";
  // Date formatting: if ISO string, show YYYY-MM-DD
  if ((col.type === "date" || col.type === "datetime") && typeof val === "string") {
    if (val.includes("T")) return val.substring(0,10);
    return val;
  }
  if (col.type === "days"){
    if (val === "") return "";
    return String(val).trim() === "" ? "" : `${val} Days`;
  }
  return val;
}

function buildGroupHeaderAligned(config, selected){
  const inner = document.getElementById("osGroupHeaderInner");
  if (!inner) return;
  inner.innerHTML = "";

  const cols = (config.columns || []).filter(c => selected.includes(c.field));
  const headerCells = Array.from(document.querySelectorAll("#orderSummaryGrid .dt-header .dt-cell"));
  const widths = headerCells.map(c => c.getBoundingClientRect().width || 140);

  let current=null, spanWidth=0, colIdx=0;
  const flush=()=>{
    if (!current) return;
    const d=document.createElement("div");
    d.textContent=current;
    d.style.width = spanWidth + "px";
    d.style.minWidth = spanWidth + "px";
    d.style.padding = "6px 8px";
    d.style.borderRight = "1px solid #e5e7eb";
    d.style.fontWeight = "700";
    d.style.textAlign = "center";
    inner.appendChild(d);
  };

  cols.forEach(c=>{
    const grp=c.group || "Group";
    const w = widths[colIdx] || c.width || 140;
    colIdx += 1;
    if (current===null){ current=grp; spanWidth=w; }
    else if (grp===current){ spanWidth += w; }
    else { flush(); current=grp; spanWidth=w; }
  });
  flush();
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
    {label:"Serial No", field:"serial_no", width:60},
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
  const cols = (config.columns || [])
    .filter(c => selected.includes(c.field))
    .filter(c => (permMap?.[c.field]?.can_view ?? true))
    .map(c => {
      const column = {
        name: c.label,
        id: c.field,
        editable: (permMap?.[c.field]?.can_edit ?? true) && c.editable !== false,
        width: c.width ?? 140,
        resizable: true,
        format: (val) => formatCell(val, c),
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
    per_page: document.getElementById("perPage")?.value || 50,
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

  applyBtn.addEventListener("click", () => {
    const selected = Array.from(checklist.querySelectorAll("input[type=checkbox]:checked")).map(i=>i.value);
    localStorage.setItem("os_selected_columns", JSON.stringify(selected.length ? selected : DEFAULT_SELECTED_COLUMNS));
    window.location.reload();
  });

  resetBtn.addEventListener("click", () => {
    localStorage.setItem("os_selected_columns", JSON.stringify(DEFAULT_SELECTED_COLUMNS));
    window.location.reload();
  });
}

const dt = new DataTable("#orderSummaryGrid", {
    columns: buildColumns(config, perm),
    data,
    inlineFilters: true,
    layout: "fluid",
    checkboxColumn: true,
    cellHeight: 38,
    noDataMessage: "No data found",
  });

  setTimeout(() => buildGroupHeaderAligned(config, getSelectedColumns()), 350);


  const syncGroupScroll = () => {
    const group = document.getElementById("osGroupHeader");
    const inner = document.getElementById("osGroupHeaderInner");
    if (!group || !inner) return;
    // try common frappe datatable scroll container
    const scroller = document.querySelector("#orderSummaryGrid .dt-scrollable") ||
                     document.querySelector("#orderSummaryGrid .dt-body") ||
                     document.querySelector("#orderSummaryGrid");
    if (!scroller) return;
    scroller.addEventListener("scroll", () => {
      group.scrollLeft = scroller.scrollLeft;
    });
  };

  initColumnView(config);
  setTimeout(syncGroupScroll, 300);

  const refreshWith = async () => {
    const fresh = await load();
    dt.refresh(fresh);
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

  document.getElementById("perPage")?.addEventListener("change", refreshWith);
})();