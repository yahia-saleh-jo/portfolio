/* ==========================================================================
   Masroofi - app logic
   --------------------------------------------------------------------------
   A small single-page app with a simple architecture:

     STATE   -> one object that holds all the data
     STORAGE -> save/load the state in the browser (LocalStorage)
     RENDER  -> draw the whole screen from the state
     EVENTS  -> user actions change the state, save it, then render again

   This "state -> render" idea is the same one Flutter uses with setState().
   ========================================================================== */
'use strict';

/* ---------- Constants ---------- */
const STORAGE_KEY = 'masroofi:v1';

const CATEGORIES = {
  expense: [
    { id: 'food',      label: 'Food',          icon: '🍔', color: '#f87171' },
    { id: 'transport', label: 'Transport',     icon: '🚗', color: '#fbbf24' },
    { id: 'bills',     label: 'Bills',         icon: '💡', color: '#a78bfa' },
    { id: 'shopping',  label: 'Shopping',      icon: '🛍️', color: '#f472b6' },
    { id: 'health',    label: 'Health',        icon: '💊', color: '#34d399' },
    { id: 'fun',       label: 'Entertainment', icon: '🎮', color: '#60a5fa' },
    { id: 'other',     label: 'Other',         icon: '📦', color: '#94a3b8' },
  ],
  income: [
    { id: 'salary',    label: 'Salary',        icon: '💼', color: '#4ade80' },
    { id: 'freelance', label: 'Freelance',     icon: '💻', color: '#22d3ee' },
    { id: 'tutoring',  label: 'Tutoring',      icon: '📚', color: '#facc15' },
    { id: 'gift',      label: 'Gift',          icon: '🎁', color: '#fb7185' },
  ],
};

/* ---------- State ---------- */
const state = {
  transactions: [],   // { id, type, amount, category, note, date: 'YYYY-MM-DD' }
  budgets: {},        // { 'YYYY-MM': number }
  month: monthKey(new Date()),
  search: '',
};

/* ---------- Helpers ---------- */
function monthKey(date) {
  return `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}`;
}

function todayISO() {
  const d = new Date();
  return `${monthKey(d)}-${String(d.getDate()).padStart(2, '0')}`;
}

function money(n) {
  return n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' JOD';
}

function findCategory(type, id) {
  return CATEGORIES[type].find((c) => c.id === id) || CATEGORIES.expense.at(-1);
}

function el(id) {
  return document.getElementById(id);
}

/* ---------- Storage ---------- */
function save() {
  localStorage.setItem(STORAGE_KEY, JSON.stringify({
    transactions: state.transactions,
    budgets: state.budgets,
  }));
}

function load() {
  try {
    const data = JSON.parse(localStorage.getItem(STORAGE_KEY));
    if (data) {
      state.transactions = Array.isArray(data.transactions) ? data.transactions : [];
      state.budgets = data.budgets || {};
    }
  } catch {
    // Corrupted data: start fresh instead of crashing.
  }
}

/* ---------- Derived data ---------- */
function monthTransactions() {
  return state.transactions
    .filter((t) => t.date.startsWith(state.month))
    .sort((a, b) => b.date.localeCompare(a.date) || b.id - a.id);
}

function totals(list) {
  return list.reduce((acc, t) => {
    acc[t.type] += t.amount;
    return acc;
  }, { income: 0, expense: 0 });
}

/* ---------- Render ---------- */
function render() {
  const list = monthTransactions();
  const sum = totals(list);

  // Month title, e.g. "December 2026"
  const [y, m] = state.month.split('-').map(Number);
  el('monthLabel').textContent = new Date(y, m - 1).toLocaleString('en-US', { month: 'long', year: 'numeric' });

  // Summary
  el('totalIncome').textContent = money(sum.income);
  el('totalExpense').textContent = money(sum.expense);
  el('balance').textContent = money(sum.income - sum.expense);

  renderBudget(sum.expense);
  renderChart(list);
  renderList(list);
}

function renderBudget(spent) {
  const budget = state.budgets[state.month] || 0;
  const fill = el('budgetFill');
  el('budgetInput').value = budget || '';

  if (!budget) {
    fill.style.width = '0';
    el('budgetText').textContent = 'Set a budget to track your spending.';
    return;
  }

  const pct = (spent / budget) * 100;
  fill.style.width = `${Math.min(pct, 100)}%`;
  fill.classList.toggle('is-warn', pct >= 75 && pct < 100);
  fill.classList.toggle('is-over', pct >= 100);

  el('budgetText').textContent = pct >= 100
    ? `Over budget by ${money(spent - budget)} (${Math.round(pct)}%).`
    : `${money(spent)} of ${money(budget)} spent (${Math.round(pct)}%). ${money(budget - spent)} left.`;
}

function renderChart(list) {
  const canvas = el('chart');
  const ctx = canvas.getContext('2d');
  const legend = el('legend');

  // Group expenses by category
  const byCat = {};
  list.filter((t) => t.type === 'expense').forEach((t) => {
    byCat[t.category] = (byCat[t.category] || 0) + t.amount;
  });
  const entries = Object.entries(byCat).sort((a, b) => b[1] - a[1]);
  const total = entries.reduce((s, [, v]) => s + v, 0);

  ctx.clearRect(0, 0, canvas.width, canvas.height);
  legend.innerHTML = '';
  el('chartEmpty').hidden = total > 0;
  canvas.hidden = total === 0;
  if (!total) return;

  // Draw a donut chart: one arc per category
  const cx = canvas.width / 2;
  const cy = canvas.height / 2;
  const r = cx - 6;
  let start = -Math.PI / 2;

  entries.forEach(([id, value]) => {
    const cat = findCategory('expense', id);
    const angle = (value / total) * Math.PI * 2;
    ctx.beginPath();
    ctx.moveTo(cx, cy);
    ctx.arc(cx, cy, r, start, start + angle);
    ctx.closePath();
    ctx.fillStyle = cat.color;
    ctx.fill();
    start += angle;

    const li = document.createElement('li');
    li.innerHTML = `<i style="background:${cat.color}"></i>${cat.icon} ${cat.label}<b>${Math.round((value / total) * 100)}%</b>`;
    legend.appendChild(li);
  });

  // Hole in the middle + total text
  ctx.beginPath();
  ctx.arc(cx, cy, r * 0.58, 0, Math.PI * 2);
  ctx.fillStyle = '#1e293b';
  ctx.fill();
  ctx.fillStyle = '#e2e8f0';
  ctx.font = 'bold 20px Segoe UI, sans-serif';
  ctx.textAlign = 'center';
  ctx.textBaseline = 'middle';
  ctx.fillText(total.toFixed(0) + ' JOD', cx, cy);
}

function renderList(list) {
  const ul = el('txList');
  const q = state.search.toLowerCase();
  const filtered = list.filter((t) => {
    const cat = findCategory(t.type, t.category);
    return !q || t.note.toLowerCase().includes(q) || cat.label.toLowerCase().includes(q);
  });

  ul.innerHTML = '';
  el('listEmpty').hidden = filtered.length > 0;

  filtered.forEach((t) => {
    const cat = findCategory(t.type, t.category);
    const li = document.createElement('li');
    li.className = 'tx';

    const icon = document.createElement('span');
    icon.className = 'tx__icon';
    icon.textContent = cat.icon;

    const info = document.createElement('div');
    const note = document.createElement('div');
    note.className = 'tx__note';
    note.textContent = t.note || cat.label;   // textContent: safe from XSS
    const meta = document.createElement('div');
    meta.className = 'tx__meta';
    meta.textContent = `${cat.label} · ${t.date}`;
    info.append(note, meta);

    const amount = document.createElement('span');
    amount.className = `tx__amount is-${t.type}`;
    amount.textContent = (t.type === 'income' ? '+' : '−') + money(t.amount);

    const del = document.createElement('button');
    del.className = 'tx__delete';
    del.setAttribute('aria-label', 'Delete transaction');
    del.textContent = '✕';
    del.addEventListener('click', () => removeTransaction(t.id));

    li.append(icon, info, amount, del);
    ul.appendChild(li);
  });
}

function fillCategories(type) {
  el('categorySelect').innerHTML = CATEGORIES[type]
    .map((c) => `<option value="${c.id}">${c.icon} ${c.label}</option>`)
    .join('');
}

/* ---------- Actions ---------- */
function addTransaction(tx) {
  state.transactions.push({ id: Date.now() + Math.random(), ...tx });
  save();
  render();
}

function removeTransaction(id) {
  state.transactions = state.transactions.filter((t) => t.id !== id);
  save();
  render();
}

function changeMonth(step) {
  const [y, m] = state.month.split('-').map(Number);
  state.month = monthKey(new Date(y, m - 1 + step, 1));
  render();
}

function exportCSV() {
  const rows = [['Date', 'Type', 'Category', 'Note', 'Amount (JOD)']];
  monthTransactions().forEach((t) => {
    rows.push([t.date, t.type, findCategory(t.type, t.category).label, t.note, t.amount.toFixed(2)]);
  });
  // Quote every cell so commas inside notes don't break the columns
  const csv = rows.map((r) => r.map((c) => `"${String(c).replace(/"/g, '""')}"`).join(',')).join('\n');
  const blob = new Blob(['﻿' + csv], { type: 'text/csv;charset=utf-8' }); // BOM = Excel reads Arabic
  const a = document.createElement('a');
  a.href = URL.createObjectURL(blob);
  a.download = `masroofi-${state.month}.csv`;
  a.click();
  URL.revokeObjectURL(a.href);
}

function loadDemo() {
  const m = state.month;
  const demo = [
    ['income', 650, 'salary', 'Monthly salary', '01'],
    ['income', 120, 'tutoring', 'BTEC lessons', '08'],
    ['expense', 95, 'bills', 'Electricity & internet', '03'],
    ['expense', 42.5, 'food', 'Groceries', '05'],
    ['expense', 18, 'food', 'Shawarma night', '09'],
    ['expense', 35, 'transport', 'Charging & parking', '10'],
    ['expense', 60, 'shopping', 'New headphones', '12'],
    ['expense', 15, 'fun', 'Cinema', '13'],
  ];
  demo.forEach(([type, amount, category, note, day]) => {
    state.transactions.push({ id: Date.now() + Math.random(), type, amount, category, note, date: `${m}-${day}` });
  });
  if (!state.budgets[m]) state.budgets[m] = 400;
  save();
  render();
}

/* ---------- Events ---------- */
function bindEvents() {
  const form = el('txForm');

  form.addEventListener('change', (e) => {
    if (e.target.name === 'type') fillCategories(e.target.value);
  });

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const data = new FormData(form);
    const amount = Number(data.get('amount'));
    const date = data.get('date');

    if (!(amount > 0)) {
      el('formError').textContent = 'Please enter an amount greater than 0.';
      return;
    }
    if (!date) {
      el('formError').textContent = 'Please choose a date.';
      return;
    }
    el('formError').textContent = '';

    addTransaction({
      type: data.get('type'),
      amount: Math.round(amount * 100) / 100,
      category: data.get('category'),
      note: String(data.get('note') || '').trim(),
      date,
    });

    state.month = date.slice(0, 7); // jump to the month of the new entry
    render();
    form.amount.value = '';
    form.note.value = '';
    form.amount.focus();
  });

  el('budgetForm').addEventListener('submit', (e) => {
    e.preventDefault();
    const value = Number(el('budgetInput').value);
    if (value > 0) state.budgets[state.month] = value;
    else delete state.budgets[state.month];
    save();
    render();
  });

  el('prevMonth').addEventListener('click', () => changeMonth(-1));
  el('nextMonth').addEventListener('click', () => changeMonth(1));
  el('search').addEventListener('input', (e) => { state.search = e.target.value; render(); });
  el('exportBtn').addEventListener('click', exportCSV);
  el('demoBtn').addEventListener('click', loadDemo);
}

/* ---------- Start ---------- */
function init() {
  load();
  fillCategories('expense');
  el('txForm').date.value = todayISO();
  bindEvents();
  render();
}

document.addEventListener('DOMContentLoaded', init);
