<?php // manager_style.php ?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;700&family=Inter:wght@300;400;600&display=swap');

* { box-sizing: border-box; }

/* =========================
   BASE
========================= */
body {
    margin: 0;
    background: #0a0f2c;
    color: white;
    font-family: 'Inter', sans-serif;
}

/* GRID BACKGROUND */
body::before {
    content: "";
    position: fixed;
    width: 200%;
    height: 200%;
    background:
        linear-gradient(rgba(255,255,255,0.04) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.04) 1px, transparent 1px);
    background-size: 60px 40px;
    animation: move 20s linear infinite;
    z-index: -1;
}

@keyframes move {
    0%   { transform: translate(0, 0); }
    100% { transform: translate(-50px, -50px); }
}

/* =========================
   SIDEBAR
========================= */
.sidebar {
    width: 240px;
    height: 100vh;
    position: fixed;
    left: 0;
    top: 0;
    background: rgba(10, 15, 44, 0.95);
    backdrop-filter: blur(20px);
    padding: 0;
    box-sizing: border-box;
    border-right: 1px solid rgba(0,229,255,0.12);
    box-shadow: 4px 0 30px rgba(0,0,0,0.4);
    display: flex;
    flex-direction: column;
    z-index: 100;
}

/* LOGO AREA */
.sidebar-logo {
    padding: 28px 24px 20px;
    border-bottom: 1px solid rgba(0,229,255,0.1);
    margin-bottom: 10px;
}

.sidebar-logo h2 {
    font-family: 'Orbitron';
    color: #00e5ff;
    margin: 0;
    font-size: 18px;
    letter-spacing: 2px;
    text-align: center;
}

.sidebar-logo p {
    color: rgba(0,229,255,0.4);
    font-size: 10px;
    text-align: center;
    margin: 5px 0 0;
    letter-spacing: 1px;
    text-transform: uppercase;
}

/* NAV SECTION LABEL */
.nav-label {
    font-size: 10px;
    color: rgba(255,255,255,0.25);
    text-transform: uppercase;
    letter-spacing: 1.5px;
    padding: 8px 24px 4px;
    margin-top: 6px;
}

/* SIDEBAR LINKS */
.sidebar-nav {
    flex: 1;
    padding: 0 14px;
    overflow-y: auto;
}

.sidebar a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 11px 14px;
    margin: 3px 0;
    color: rgba(255,255,255,0.6);
    text-decoration: none;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.2s;
    position: relative;
}

.sidebar a i {
    width: 18px;
    font-size: 15px;
    text-align: center;
    color: rgba(0,229,255,0.5);
    transition: color 0.2s;
}

.sidebar a:hover {
    background: rgba(0,229,255,0.08);
    color: white;
}

.sidebar a:hover i {
    color: #00e5ff;
}

.sidebar a.active {
    background: rgba(0,229,255,0.12);
    color: #00e5ff;
    font-weight: 600;
    border: 1px solid rgba(0,229,255,0.2);
}

.sidebar a.active i {
    color: #00e5ff;
}

.sidebar a.active::before {
    content: "";
    position: absolute;
    left: 0;
    top: 50%;
    transform: translateY(-50%);
    width: 3px;
    height: 60%;
    background: #00e5ff;
    border-radius: 0 3px 3px 0;
}

/* LOGOUT AREA */
.sidebar-footer {
    padding: 14px;
    border-top: 1px solid rgba(0,229,255,0.1);
    margin-top: auto;
}

.sidebar-footer a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 11px 14px;
    color: rgba(255,71,87,0.7);
    text-decoration: none;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.2s;
}

.sidebar-footer a i {
    width: 18px;
    font-size: 15px;
    text-align: center;
}

.sidebar-footer a:hover {
    background: rgba(255,71,87,0.1);
    color: #ff4757;
}

/* USER BADGE */
.user-badge {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 14px 24px;
    border-bottom: 1px solid rgba(0,229,255,0.08);
    margin-bottom: 6px;
}

.user-avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: linear-gradient(135deg, #00e5ff, #0072ff);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    font-weight: bold;
    color: black;
    flex-shrink: 0;
}

.user-info-name {
    font-size: 13px;
    font-weight: 600;
    color: white;
    line-height: 1.2;
}

.user-info-role {
    font-size: 11px;
    color: rgba(0,229,255,0.5);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* =========================
   CONTENT
========================= */
.content {
    margin-left: 240px;
    padding: 35px;
}

/* PAGE TITLE */
.content h2 {
    font-family: 'Orbitron';
    color: #00e5ff;
    font-size: 20px;
    margin: 0 0 24px;
    letter-spacing: 1px;
    display: flex;
    align-items: center;
    gap: 10px;
}

/* =========================
   STAT CARDS
========================= */
.cards {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
    margin-bottom: 28px;
}

.card {
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(0,229,255,0.12);
    padding: 22px 24px;
    border-radius: 14px;
    text-align: center;
    transition: border-color 0.2s, box-shadow 0.2s;
}

.card:hover {
    border-color: rgba(0,229,255,0.3);
    box-shadow: 0 4px 24px rgba(0,229,255,0.08);
}

.card h3 {
    color: #00e5ff;
    font-size: 30px;
    margin: 0 0 6px;
    font-family: 'Orbitron';
}

.card p {
    margin: 0;
    color: #aaa;
    font-size: 13px;
}

/* =========================
   TABLE
========================= */
.table-wrapper {
    background: rgba(255,255,255,0.03);
    border: 1px solid rgba(0,229,255,0.1);
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 30px rgba(0,0,0,0.3);
    margin-bottom: 30px;
}

table {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
}

thead tr {
    background: rgba(0,229,255,0.1);
}

th {
    padding: 13px 16px;
    color: #00e5ff;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    text-align: left;
    border-bottom: 1px solid rgba(0,229,255,0.15);
    white-space: nowrap;
}

tbody tr {
    border-bottom: 1px solid rgba(255,255,255,0.04);
    transition: background 0.15s;
}

tbody tr:last-child { border-bottom: none; }

tbody tr:hover {
    background: rgba(0,229,255,0.04);
}

td {
    padding: 13px 16px;
    font-size: 13px;
    color: #ddd;
    vertical-align: middle;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* Column widths */
table th:nth-child(1), table td:nth-child(1) { width: 5%;  }
table th:nth-child(2), table td:nth-child(2) { width: 25%; }
table th:nth-child(3), table td:nth-child(3) { width: 18%; }
table th:nth-child(4), table td:nth-child(4) { width: 13%; }
table th:nth-child(5), table td:nth-child(5) { width: 12%; }
table th:nth-child(6), table td:nth-child(6) { width: 12%; }
table th:nth-child(7), table td:nth-child(7) { width: 15%; text-align: center; }

table th:last-child { text-align: center; }
table td:last-child { text-align: center; vertical-align: middle; white-space: nowrap; }

/* =========================
   STATUS BADGES
========================= */
.status {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
    letter-spacing: 0.3px;
}

.pending     { background: rgba(255,183,3,0.15);   border: 1px solid rgba(255,183,3,0.4);   color: #ffb703; }
.in_progress { background: rgba(0,180,216,0.15);   border: 1px solid rgba(0,180,216,0.4);   color: #00b4d8; }
.completed   { background: rgba(0,230,118,0.15);   border: 1px solid rgba(0,230,118,0.4);   color: #00e676; }

/* =========================
   ACTION ICONS
========================= */
.icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: 8px;
    font-size: 14px;
    margin: 0 2px;
    transition: all 0.2s;
    vertical-align: middle;
    text-decoration: none;
}

.icon.edit {
    background: rgba(0,229,255,0.1);
    border: 1px solid rgba(0,229,255,0.2);
    color: #00e5ff;
}

.icon.edit:hover {
    background: rgba(0,229,255,0.22);
    transform: scale(1.1);
}

.icon.delete {
    background: rgba(255,71,87,0.1);
    border: 1px solid rgba(255,71,87,0.2);
    color: #ff4757;
}

.icon.delete:hover {
    background: rgba(255,71,87,0.22);
    transform: scale(1.1);
}

/* =========================
   FILE PREVIEW
========================= */
.preview {
    width: 38px;
    height: 38px;
    object-fit: cover;
    border-radius: 7px;
    border: 1px solid rgba(0,229,255,0.25);
}

/* =========================
   BUTTONS
========================= */
.btn {
    padding: 10px 16px;
    background: #00e5ff;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    font-weight: 600;
    font-size: 13px;
    text-decoration: none;
    display: inline-block;
    color: black;
    transition: background 0.2s, transform 0.1s;
}

.btn:hover {
    background: #00bcd4;
    transform: scale(1.02);
}

/* =========================
   INPUT
========================= */
.input {
    padding: 10px 14px;
    border-radius: 10px;
    border: 1px solid rgba(0,229,255,0.2);
    background: rgba(255,255,255,0.06);
    color: white;
    outline: none;
    font-size: 14px;
    transition: 0.2s;
}

.input:focus {
    border-color: #00e5ff;
    background: rgba(0,229,255,0.07);
    box-shadow: 0 0 10px rgba(0,229,255,0.2);
}

.input::placeholder { color: #666; }

/* =========================
   FILTER BUTTONS
========================= */
.filter {
    padding: 7px 16px;
    border-radius: 20px;
    text-decoration: none;
    color: #00e5ff;
    border: 1px solid rgba(0,229,255,0.35);
    font-size: 12px;
    font-weight: 500;
    transition: 0.2s;
    white-space: nowrap;
}

.filter:hover {
    background: rgba(0,229,255,0.12);
    border-color: #00e5ff;
    color: white;
}

.active-filter {
    background: rgba(0,229,255,0.15);
    border-color: #00e5ff;
    color: #00e5ff;
    font-weight: 700;
}

/* =========================
   MODAL
========================= */
.modal {
    position: fixed;
    z-index: 999;
    left: 0; top: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.75);
    display: flex;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(3px);
}

.modal-content {
    background: rgba(12, 17, 50, 0.97);
    backdrop-filter: blur(20px);
    width: 460px;
    padding: 32px;
    border-radius: 16px;
    border: 1px solid rgba(0,229,255,0.2);
    color: white;
    position: relative;
    box-shadow: 0 20px 60px rgba(0,0,0,0.5);
}

.modal-content h3 {
    font-family: 'Orbitron';
    color: #00e5ff;
    margin: 0 0 22px;
    font-size: 16px;
    letter-spacing: 1px;
}

.modal-content label {
    font-size: 11px;
    color: #888;
    margin-top: 8px;
    display: block;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.modal-content input,
.modal-content select {
    width: 100%;
    padding: 10px 12px;
    margin: 5px 0;
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(0,229,255,0.2);
    border-radius: 8px;
    color: white;
    outline: none;
    box-sizing: border-box;
    font-size: 13px;
    transition: 0.2s;
}

.modal-content input:focus,
.modal-content select:focus {
    border-color: #00e5ff;
    background: rgba(0,229,255,0.06);
    box-shadow: 0 0 8px rgba(0,229,255,0.2);
}

.modal-content select option { background: #0a0f2c; }

.close {
    position: absolute;
    top: 16px; right: 20px;
    font-size: 22px;
    cursor: pointer;
    color: rgba(0,229,255,0.6);
    line-height: 1;
    transition: color 0.2s;
}

.close:hover { color: #00e5ff; }

/* ID BADGE */
.id-badge {
    background: rgba(0,229,255,0.08);
    border: 1px solid rgba(0,229,255,0.2);
    color: #00e5ff;
    padding: 3px 9px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
}
</style>