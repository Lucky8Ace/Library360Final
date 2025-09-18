<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Library360 | Advanced Reports</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/Report.css') }}">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
  <style>

  </style>
</head>
<body>
  <div class="container">
    <header>
      <div style="width:56px;height:56px;border-radius:12px;background:linear-gradient(135deg,var(--accent),var(--accent-2));display:flex;align-items:center;justify-content:center;font-weight:700;color:white">
        <i class="fas fa-chart-pie"></i>
      </div>
      <div>
        <h1>Library360 — Advanced Reports</h1>
        <div class="muted">Expanded reports for library analytics</div>
      </div>
    </header>

    <div class="tabs" role="tablist">
      <div class="tab active" data-tab="user-activity">User Activity</div>
      <div class="tab" data-tab="acquisition">Acquisition & Budget</div>
      <div class="tab" data-tab="catalog">Catalog & Holdings</div>
      <div class="tab" data-tab="fines">Fines & Fees</div>
      <div class="tab" data-tab="usage">Usage & Trends</div>
    </div>

    <div id="views">
      <!-- USER ACTIVITY -->
      <section id="user-activity" class="card" role="tabpanel">
        <h3>User Activity Reports</h3>
        <div class="grid">
          <div>
            <div class="controls">
              <label style="flex:1">Date range (months)
                <select id="uaMonths">
                  <option value="6">Last 6 months</option>
                  <option value="12" selected>Last 12 months</option>
                  <option value="24">Last 24 months</option>
                </select>
              </label>
              <div style="display:flex;gap:8px;align-items:center">
                <button onclick="renderUserActivity()">Run</button>
                <div style="margin-left:6px" class="muted">View</div>
                <button onclick="toggleRaw('ua')">Toggle Raw/Graph</button>
              </div>
            </div>

            <canvas id="uaChart"></canvas>
            <div id="uaTableContainer"></div>
            <div class="export-row">
              <button onclick="exportExcel('uaTable')">Export Excel</button>
              <button onclick="exportPDF('uaTable', 'User Activity Report')">Export PDF</button>
            </div>
          </div>

          <aside>
            <h4>Quick facts</h4>
            <div class="list" id="uaFacts"></div>
          </aside>
        </div>
      </section>

      <!-- ACQUISITION & BUDGET -->
      <section id="acquisition" class="card" style="display:none">
        <h3>Acquisition & Budget Reports</h3>
        <div class="grid">
          <div>
            <div class="controls">
              <label style="flex:1">Year
                <select id="acYear"></select>
              </label>
              <button onclick="renderAcquisition()">Run</button>
              <button onclick="toggleRaw('ac')">Toggle Raw/Graph</button>
            </div>
            <canvas id="acChart"></canvas>
            <div id="acTableContainer"></div>
            <div class="export-row"><button onclick="exportExcel('acTable')">Export Excel</button><button onclick="exportPDF('acTable', 'Acquisition Report')">Export PDF</button></div>
          </div>

          <aside>
            <h4>Budget summary</h4>
            <div class="list" id="acFacts"></div>
          </aside>
        </div>
      </section>

      <!-- CATALOG & HOLDINGS -->
      <section id="catalog" class="card" style="display:none">
        <h3>Catalog & Holdings</h3>
        <div class="grid">
          <div>
            <div class="controls">
              <label style="flex:1">Subject
                <select id="catSubject"><option value="all">All</option></select>
              </label>
              <button onclick="renderCatalog()">Run</button>
              <button onclick="toggleRaw('cat')">Toggle Raw/Graph</button>
            </div>

            <canvas id="catChart"></canvas>
            <div id="catTableContainer"></div>
            <div class="export-row"><button onclick="exportExcel('catTable')">Export Excel</button><button onclick="exportPDF('catTable', 'Catalog Report')">Export PDF</button></div>
          </div>

          <aside>
            <h4>Top authors</h4>
            <div class="list" id="topAuthorsList"></div>
          </aside>
        </div>
      </section>

      <!-- FINES & FEES -->
      <section id="fines" class="card" style="display:none">
        <h3>Fines & Fees</h3>
        <div class="grid">
          <div>
            <div class="controls">
              <label style="flex:1">Months
                <select id="fMonths"><option value="6">6</option><option value="12" selected>12</option><option value="24">24</option></select>
              </label>
              <button onclick="renderFines()">Run</button>
              <button onclick="toggleRaw('fn')">Toggle Raw/Graph</button>
            </div>
            <canvas id="fnChart"></canvas>
            <div id="fnTableContainer"></div>
            <div class="export-row"><button onclick="exportExcel('fnTable')">Export Excel</button><button onclick="exportPDF('fnTable', 'Fines Report')">Export PDF</button></div>
          </div>

          <aside>
            <h4>Top offenders</h4>
            <div class="list" id="topFines"></div>
          </aside>
        </div>
      </section>

      <!-- USAGE & TRENDS -->
      <section id="usage" class="card" style="display:none">
        <h3>Usage & Trends</h3>
        <div class="grid">
          <div>
            <div class="controls">
              <label style="flex:1">Period (months)
                <select id="utMonths"><option value="3">3</option><option value="6" selected>6</option><option value="12">12</option></select>
              </label>
              <button onclick="renderUsage()">Run</button>
              <button onclick="toggleRaw('ut')">Toggle Raw/Graph</button>
            </div>
            <canvas id="utChart"></canvas>
            <div id="utTableContainer"></div>
            <div class="export-row"><button onclick="exportExcel('utTable')">Export Excel</button><button onclick="exportPDF('utTable', 'Usage Report')">Export PDF</button></div>
          </div>

          <aside>
            <h4>Peak hours</h4>
            <div class="list" id="peakHours"></div>
          </aside>
        </div>
      </section>

    </div>

    <button class="theme-toggle" id="themeToggle">
      <i class="fas fa-moon"></i>
    </button>

    <footer class="muted" style="margin-top:18px"></footer>
  </div>

  <script>
    // ---------------------- Dummy dataset (realistic, multi-month) ----------------------
    const D = { patrons: [], items: [], transactions: [], acquisitions: [] };

    // helper to format
    const fmt = d=> new Date(d).toLocaleDateString();

    function generateDummy(){
      // patrons (with types and registration dates)
      const types=['Student','Faculty','Staff','Guest'];
      for(let i=1;i<=120;i++){
        const type = types[Math.floor(Math.random()*types.length)];
        const reg = new Date(); reg.setMonth(reg.getMonth()-Math.floor(Math.random()*30));
        D.patrons.push({id:`P${String(i).padStart(3,'0')}`,name:`Patron ${i}`,type,registered:reg.toISOString()});
      }

      // items by subject and material types
      const subjects=['Science','Literature','Technology','Business','History','Arts'];
      const mtypes=['Book','Journal','DVD','eBook'];
      for(let i=1;i<=260;i++){
        const subj=subjects[Math.floor(Math.random()*subjects.length)];
        const mt=mtypes[Math.floor(Math.random()*mtypes.length)];
        const statusRand=Math.random(); let status='Available'; if(statusRand<0.18) status='Checked-out'; else if(statusRand<0.20) status='Lost'; else if(statusRand<0.23) status='Damaged';
        const acqDate=new Date(); acqDate.setMonth(acqDate.getMonth()-Math.floor(Math.random()*36));
        const cost= Math.round((10+Math.random()*90)*100)/100;
        const vendor=['Vendor A','Vendor B','Vendor C'][Math.floor(Math.random()*3)];
        D.items.push({barcode:`I${String(i).padStart(4,'0')}`,title:`Title ${i}`,author:`Author ${Math.ceil(i/6)}`,subject:subj,material:mt,status,acquired:acqDate.toISOString(),cost,vendor});
        // acquisitions
        if(Math.random()<0.6) D.acquisitions.push({barcode:`I${String(i).padStart(4,'0')}`,cost,vendor,date:acqDate.toISOString()});
      }

      // transactions across past 24 months
      const now=new Date();
      for(let m=0;m<24;m++){
        const monthDate=new Date(now.getFullYear(), now.getMonth()-m, 1);
        const txCount=20+Math.floor(Math.random()*60);
        for(let t=0;t<txCount;t++){
          const item=D.items[Math.floor(Math.random()*D.items.length)];
          const patron=D.patrons[Math.floor(Math.random()*D.patrons.length)];
          const day = 1+Math.floor(Math.random()*27);
          const ts=new Date(monthDate.getFullYear(), monthDate.getMonth(), day, Math.floor(Math.random()*24), Math.floor(Math.random()*60));
          const type = Math.random()<0.85 ? 'checkout' : 'checkin';
          const due = new Date(ts); due.setDate(due.getDate()+7+Math.floor(Math.random()*14));
          const fine = (Math.random()<0.06) ? Math.round((1+Math.random()*20)*100)/100 : 0;
          const hour = ts.getHours();
          D.transactions.push({type,barcode:item.barcode,patron:patron.id,patronName:patron.name,ts:ts.toISOString(),due:due.toISOString(),fine,currency:'PHP',hour});
        }
      }
      // store in localStorage for persistence
      localStorage.setItem('adv_reports_dummy', JSON.stringify(D));
    }

    function loadDummy(){
      const existing=localStorage.getItem('adv_reports_dummy');
      if(existing){ Object.assign(D, JSON.parse(existing)); return; }
      generateDummy();
    }
    loadDummy();

    // ---------------------- Utilities ----------------------
    const qs=(s,el=document)=>el.querySelector(s);
    const qsa=(s,el=document)=>Array.from(el.querySelectorAll(s));
    let charts = {};
    function destroyChart(id){ if(charts[id]){ charts[id].destroy(); delete charts[id]; } }

    function toggleRaw(prefix){
      const table = qs(`#${prefix}TableContainer`); const chart = qs(`#${prefix}Chart`);
      if(!table || !chart) return;
      if(table.style.display==='block' || table.style.display===''){
        // if table currently visible -> show chart
        table.style.display='none'; chart.style.display='block';
      } else { table.style.display='block'; chart.style.display='none'; }
    }

    // ---------------------- THEME TOGGLE ----------------------
    // ---------------------- Theme (robust, non-breaking) ----------------------
    function toggleTheme() {
      try {
        const html = document.documentElement;
        const themeToggle = (typeof qs === 'function') ? qs('#themeToggle') : document.querySelector('#themeToggle');
        if (!themeToggle) return; // nothing to do if button missing
        const icon = themeToggle.querySelector('i');

        if (html.classList.contains('day-mode')) {
          html.classList.remove('day-mode');
          if (icon) { icon.classList.remove('fa-sun'); icon.classList.add('fa-moon'); }
          localStorage.setItem('theme', 'dark');
        } else {
          html.classList.add('day-mode');
          if (icon) { icon.classList.remove('fa-moon'); icon.classList.add('fa-sun'); }
          localStorage.setItem('theme', 'light');
        }
      } catch (err) {
        console.error('toggleTheme error', err);
      }
    }

    function initTheme() {
      try {
        const savedTheme = localStorage.getItem('theme');
        const html = document.documentElement;
        const themeToggle = (typeof qs === 'function') ? qs('#themeToggle') : document.querySelector('#themeToggle');
        const icon = themeToggle ? themeToggle.querySelector('i') : null;

        if (savedTheme === 'light') {
          html.classList.add('day-mode');
          if (icon) { icon.classList.remove('fa-moon'); icon.classList.add('fa-sun'); }
        } else {
          html.classList.remove('day-mode');
          if (icon) { icon.classList.remove('fa-sun'); icon.classList.add('fa-moon'); }
        }

        if (themeToggle) {
          // remove previous handler if any, then add (prevents duplicate handlers)
          themeToggle.removeEventListener('click', toggleTheme);
          themeToggle.addEventListener('click', toggleTheme);
        }
      } catch (err) {
        console.error('initTheme error', err);
      }
    }

    // Ensure init runs once DOM is ready (safe to call even if your other init() also calls initTheme)
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', initTheme);
    } else {
      initTheme();
    }


    // ---------------------- USER ACTIVITY ----------------------
    function renderUserActivity(){
      const months = Number(qs('#uaMonths').value); const since = new Date(); since.setMonth(since.getMonth()-months+1);
      // aggregate registrations by month and active loans per month
      const registrations = {};
      D.patrons.forEach(p=>{ const d=new Date(p.registered); if(d>=since){ const key=`${d.getFullYear()}-${d.getMonth()+1}`; registrations[key]=(registrations[key]||0)+1 }});

      const borrowByMonth = {};
      D.transactions.forEach(tx=>{ if(tx.type==='checkout'){ const d=new Date(tx.ts); if(d>=since){ const key=`${d.getFullYear()}-${d.getMonth()+1}`; borrowByMonth[key]=(borrowByMonth[key]||0)+1 }}});

      // prepare labels (ascending months)
      const labels=[]; const data=[]; const regData=[];
      for(let i=months-1;i>=0;i--){ const d=new Date(); d.setMonth(d.getMonth()-i); const key=`${d.getFullYear()}-${d.getMonth()+1}`; labels.push(key); data.push(borrowByMonth[key]||0); regData.push(registrations[key]||0); }

      // render chart (line) with two series
      destroyChart('uaChart'); const ctx=qs('#uaChart').getContext('2d'); charts['uaChart']= new Chart(ctx,{type:'line',data:{labels, datasets:[{label:'Borrowings',data, borderColor:'#60a5fa', tension:0.3, fill:false},{label:'Registrations',data:regData, borderColor:'#34d399', tension:0.3, fill:false}]}, options:{responsive:true}});

      // show quick facts
      const facts=qs('#uaFacts'); facts.innerHTML=''; const totalReg= D.patrons.filter(p=>new Date(p.registered)>=since).length; const activeBorrowers = new Set(D.transactions.filter(t=>t.type==='checkout' && new Date(t.ts)>=since).map(t=>t.patron)).size; facts.innerHTML=`<div class="row"><div>Total registrations</div><div>${totalReg}</div></div><div class="row"><div>Active borrowers</div><div>${activeBorrowers}</div></div>`;

      // raw table
      const container=qs('#uaTableContainer'); let html = `<table id="uaTable"><thead><tr><th>Month</th><th>Borrowings</th><th>Registrations</th></tr></thead><tbody>`;
      for(let i=0;i<labels.length;i++){ html+=`<tr><td>${labels[i]}</td><td>${data[i]}</td><td>${regData[i]}</td></tr>` }
      html += '</tbody></table>'; container.innerHTML = html; container.style.display='none';
    }

    // ---------------------- ACQUISITION & BUDGET ----------------------
    function populateAcYears(){ const years = new Set(D.acquisitions.map(a=>new Date(a.date).getFullYear())); const sel=qs('#acYear'); sel.innerHTML=''; Array.from(years).sort((a,b)=>b-a).forEach(y=>{ const opt=document.createElement('option'); opt.value=y; opt.textContent=y; sel.appendChild(opt); }); }
    function renderAcquisition(){ const year = Number(qs('#acYear').value); const byMonth={}; const vendors={};
      D.acquisitions.filter(a=>new Date(a.date).getFullYear()===year).forEach(a=>{ const m=new Date(a.date).getMonth()+1; byMonth[m]=(byMonth[m]||0)+a.cost; vendors[a.vendor]=(vendors[a.vendor]||0)+a.cost; });
      const labels=Array.from({length:12},(_,i)=>(i+1)); const data=labels.map(m=>Math.round((byMonth[m]||0)*100)/100);
      destroyChart('acChart'); const ctx=qs('#acChart').getContext('2d'); charts['acChart']= new Chart(ctx,{type:'line',data:{labels, datasets:[{label:'Acquisition Cost',data,borderColor:'#f97316',tension:0.3,fill:false}]},options:{responsive:true}});

      const cont=qs('#acTableContainer'); let html=`<table id="acTable"><thead><tr><th>Month</th><th>Cost</th></tr></thead><tbody>`; for(let i=0;i<12;i++){ html+=`<tr><td>${i+1}</td><td>${data[i]}</td></tr>` } html+='</tbody></table>'; cont.innerHTML=html; cont.style.display='none';

      const facts=qs('#acFacts'); facts.innerHTML=''; Object.keys(vendors).forEach(v=>{ facts.innerHTML += `<div class="row"><div>${v}</div><div>₱ ${Math.round(vendors[v]*100)/100}</div></div>` });
    }

    // ---------------------- CATALOG & HOLDINGS ----------------------
    function populateSubjects(){ const subs = new Set(D.items.map(i=>i.subject)); const sel=qs('#catSubject'); sel.innerHTML='<option value="all">All</option>'; Array.from(subs).forEach(s=>{ const o=document.createElement('option'); o.value=s; o.textContent=s; sel.appendChild(o); }); }
    function renderCatalog(){ const subj = qs('#catSubject').value;
      const filtered = subj==='all' ? D.items : D.items.filter(i=>i.subject===subj);
      // subject distribution
      const byMaterial={}; filtered.forEach(it=>{ byMaterial[it.material]=(byMaterial[it.material]||0)+1 });
      const labels=Object.keys(byMaterial); const data=labels.map(l=>byMaterial[l]); destroyChart('catChart'); const ctx=qs('#catChart').getContext('2d'); charts['catChart']= new Chart(ctx,{type:'line',data:{labels, datasets:[{label:'Holdings',data,borderColor:'#60a5fa',tension:0.3,fill:false}]},options:{responsive:true}});

      // table
      const cont=qs('#catTableContainer'); let html=`<table id="catTable"><thead><tr><th>Barcode</th><th>Title</th><th>Author</th><th>Material</th><th>Status</th></tr></thead><tbody>`; filtered.slice(0,200).forEach(it=>{ html+=`<tr><td>${it.barcode}</td><td>${it.title}</td><td>${it.author}</td><td>${it.material}</td><td>${it.status}</td></tr>` }); html+='</tbody></table>'; cont.innerHTML=html; cont.style.display='none';

      const topAuthors = qs('#topAuthorsList'); topAuthors.innerHTML=''; const agg={}; D.items.forEach(i=>agg[i.author]=(agg[i.author]||0)+1); Object.keys(agg).sort((a,b)=>agg[b]-agg[a]).slice(0,15).forEach(a=> topAuthors.innerHTML+=`<div class="row"><div>${a}</div><div class="muted">${agg[a]}</div></div>`);
    }

    // ---------------------- FINES & FEES ----------------------
    function renderFines(){ const months = Number(qs('#fMonths').value); const since=new Date(); since.setMonth(since.getMonth()-months+1);
      const byMonth={}; const byPatron={};
      D.transactions.forEach(t=>{ const d=new Date(t.ts); if(d>=since && t.fine){ const key=`${d.getFullYear()}-${d.getMonth()+1}`; byMonth[key]=(byMonth[key]||0)+t.fine; byPatron[t.patron]=(byPatron[t.patron]||0)+t.fine } });
      const labels=[]; const data=[]; for(let i=months-1;i>=0;i--){ const d=new Date(); d.setMonth(d.getMonth()-i); const key=`${d.getFullYear()}-${d.getMonth()+1}`; labels.push(key); data.push(Math.round((byMonth[key]||0)*100)/100); }
      destroyChart('fnChart'); const ctx=qs('#fnChart').getContext('2d'); charts['fnChart']= new Chart(ctx,{type:'line',data:{labels,datasets:[{label:'Fines collected',data,borderColor:'#ef4444',tension:0.3,fill:false}]},options:{responsive:true}});

      const cont=qs('#fnTableContainer'); let html=`<table id="fnTable"><thead><tr><th>Month</th><th>Fines</th></tr></thead><tbody>`; for(let i=0;i<labels.length;i++) html+=`<tr><td>${labels[i]}</td><td>${data[i]}</td></tr>`; html+='</tbody></table>'; cont.innerHTML=html; cont.style.display='none';

      const top = Object.keys(byPatron).map(pid=>({pid,amt:byPatron[pid]})).sort((a,b)=>b.amt-a.amt).slice(0,10);
      const list=qs('#topFines'); list.innerHTML=''; top.forEach(t=>{ const p = D.patrons.find(x=>x.id===t.pid)||{}; list.innerHTML+=`<div class="row"><div>${p.name||t.pid}</div><div>₱ ${Math.round(t.amt*100)/100}</div></div>` });
    }

    // ---------------------- USAGE & TRENDS ----------------------
    function renderUsage(){ const months=Number(qs('#utMonths').value); const since=new Date(); since.setMonth(since.getMonth()-months+1);
      // Borrowings by hour aggregated across period
      const hours = Array(24).fill(0);
      D.transactions.forEach(t=>{ const d=new Date(t.ts); if(d>=since && t.type==='checkout') hours[d.getHours()] +=1 });
      const labels=hours.map((_,i)=>String(i)); destroyChart('utChart'); const ctx=qs('#utChart').getContext('2d'); charts['utChart']= new Chart(ctx,{type:'line',data:{labels,datasets:[{label:'Borrowings by hour',data:hours,borderColor:'#8b5cf6',tension:0.3,fill:false}]},options:{responsive:true}});

      const cont=qs('#utTableContainer'); let html=`<table id="utTable"><thead><tr><th>Hour</th><th>Borrows</th></tr></thead><tbody>`; hours.forEach((h,i)=> html+=`<tr><td>${i}</td><td>${h}</td></tr>`); html+='</tbody></table>'; cont.innerHTML=html; cont.style.display='none';

      const pk=qs('#peakHours'); pk.innerHTML=''; const ranks=hours.map((h,i)=>({h,i})).sort((a,b)=>b.h-a.h).slice(0,6); ranks.forEach(r=> pk.innerHTML+=`<div class="row"><div>${r.i}:00</div><div class="muted">${r.h}</div></div>`);
    }

    // ---------------------- Export helpers ----------------------
    function exportExcel(tableId){
      const table = document.getElementById(tableId) || qs(`#${tableId} table`);
      if(!table) return alert('No data to export');
      const wb = XLSX.utils.table_to_book(table,{sheet:'Report'});
      XLSX.writeFile(wb, `${tableId}.xlsx`);
    }

    function exportPDF(tableId, title) {
      const table = document.getElementById(tableId);
      if (!table) {
        alert('No data to export');
        return;
      }

      const { jsPDF } = window.jspdf;
      const doc = new jsPDF();

      // Add title
      doc.setFontSize(16);
      doc.text(title, 14, 15);

      // Add current date
      doc.setFontSize(10);
      doc.text(`Generated on: ${new Date().toLocaleDateString()}`, 14, 22);

      // Create autoTable
      doc.autoTable({
        html: '#' + tableId,
        startY: 30,
        theme: 'grid',
        headStyles: {
          fillColor: [12, 75, 51], // accent color
          textColor: 255
        },
        styles: {
          fontSize: 9,
          cellPadding: 3
        }
      });

      // Save the PDF
      doc.save(`${tableId}.pdf`);
    }

    // ---------------------- Tabs wiring ----------------------
    qsa('.tab').forEach(t=>t.addEventListener('click', ()=>{ qsa('.tab').forEach(x=>x.classList.remove('active')); t.classList.add('active'); const tab=t.dataset.tab; qsa('#views > section').forEach(s=>s.style.display = s.id===tab ? 'block' : 'none'); // render the visible one
      if(tab==='user-activity') renderUserActivity(); if(tab==='acquisition'){ populateAcYears(); renderAcquisition(); } if(tab==='catalog'){ populateSubjects(); renderCatalog(); } if(tab==='fines') renderFines(); if(tab==='usage') renderUsage(); }))

    // ---------------------- Initial render ----------------------
    (function init(){
      initTheme(); // Initialize theme
      populateAcYears(); populateSubjects(); renderUserActivity(); renderAcquisition(); renderCatalog(); renderFines(); renderUsage(); // hide tables initially
      ['ua','ac','cat','fn','ut'].forEach(p=>{ const c=qs(`#${p}Chart`); const t=qs(`#${p}TableContainer`); if(c) c.style.display='block'; if(t) t.style.display='none'; });
    })();

  </script>
</body>
</html>
