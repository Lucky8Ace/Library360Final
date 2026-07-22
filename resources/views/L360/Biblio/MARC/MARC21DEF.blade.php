<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="stylesheet" href="{{ asset('css/MarcDef.css') }}">
  <title>MARC21 Editor</title>
  <style>
  </style>
</head>
<body>
  <div class="container">
    <header>
      <div style="display:flex;flex-direction:column">
        <h1>Library360|Marc21</h1>
        <div class="meta">Librarian Dashboard —> Marc21.</div>
      </div>

      <div class="top-actions">
        <button id="addControlBtn" type="button" title="Add a control field">+ Add Control Field</button>
        <button id="resetBtn" type="button" class="ghost" title="Reset form">Reset</button>
        <button id="saveBtn" type="button" class="save-btn">Save</button>
        <button id="exportJson" type="button" class="primary">Export JSON</button>
      </div>
    </header>

    <div class="layout">
      <section class="card">
        <form id="marcForm" onsubmit="return false">

          <div class="row">
            <div style="flex:1">
              <label>Leader (24 chars)</label>
              <input type="text" id="leader" maxlength="24" value="00000nam a2200000 a 4500" />
            </div>
            <div style="width:140px">
              <label>Bibliographic Level</label>
              <select id="biblevel">
                <option value="m">Monograph/Item (m)</option>
                <option value="s">Serial (s)</option>
                <option value="c">Collection (c)</option>
                <option value="a">Component part (a)</option>
              </select>
            </div>
          </div>

          <div style="display:flex;gap:8px;align-items:center">
            <label style="min-width:90px">Control fields</label>
            <div class="meta">Control fields (00X) have no indicators/subfields — they are single values.</div>
          </div>

          <div id="controlFields" class="fields" style="margin-bottom:6px">
            <!-- control fields will be injected here -->
          </div>

          <div style="display:flex;gap:8px;align-items:center;margin-top:6px">
            <label style="min-width:90px">Variable fields (010–9XX)</label>
            <div class="meta">Add tags, set indicators, add subfields (code + value). Tag must be 3-digit.</div>
          </div>

          <div id="varFields" class="fields">
            <!-- variable fields go here -->
          </div>

          <div class="controls">
            <button id="addFieldBtn" type="button" class="small" title="Add a new variable field">+ Add Field</button>
            <button id="previewBtn" type="button" class="small">Preview MARC Text</button>
            <button id="downloadBtn" type="button" class="small">Download JSON</button>
            <button id="copyBtn" type="button" class="small">Copy MARC Text</button>
            <div style="margin-left:auto" class="help">Tip: Subfield codes continue alphabetically across all fields</div>
          </div>

        </form>
      </section>

      <aside class="card">
        <h3 style="margin:0 0 8px 0">Preview / Export</h3>
        <div class="preview" id="previewArea">No preview yet — click Preview MARC Text.</div>
        <div style="display:flex;gap:8px;margin-top:10px">
          <button id="validateBtn" type="button">Validate</button>
          <button id="clearPreview" type="button" class="ghost">Clear</button>
        </div>
      </aside>
    </div>
  </div>

  <div class="theme-toggle" id="themeToggle">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
      <path d="M12 18c-3.31 0-6-2.69-6-6s2.69-6 6-6 6 2.69 6 6-2.69 6-6 6zm0-10c-2.21 0-4 1.79-4 4s1.79-4 4-4 4-1.79 4-4-1.79-4-4-4zm0 6c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm-1-9h2v2h-2zm0 14h2v2h-2zm-8-8h2v2H3zm14 0h2v2h-2zm-10.5 5.5l1.41-1.41 1.41 1.41-1.41 1.41zm-3-11.09l1.41 1.41-1.41 1.41-1.41-1.41zm0 14.09l1.41-1.41 1.41 1.41-1.41 1.41zm11.09-13.59l1.41 1.41-1.41 1.41-1.41-1.41z"/>
    </svg>
  </div>

  <script>
    // Utility functions
    const el = (q, ctx=document) => ctx.querySelector(q);
    const elAll = (q, ctx=document) => Array.from(ctx.querySelectorAll(q));

    // API endpoints
    const API = {
        store: '{{ route("marc21.store") }}',
        defaultFields: '{{ route("marc21.default-fields") }}',
        search: '{{ route("marc21.search") }}'
    };

    // Track the last used subfield code globally
    let lastSubfieldCode = 'a';

    // Initialize the application
    document.addEventListener('DOMContentLoaded', function() {
        initializeApp();
        loadDefaultFields();
    });

    async function initializeApp() {
        const controlContainer = el('#controlFields');
        const varContainer = el('#varFields');
        const previewArea = el('#previewArea');
        const themeToggle = el('#themeToggle');

        // Event bindings
        bindEvents();
    }

    async function loadDefaultFields() {
        try {
            const response = await fetch(API.defaultFields);
            const defaultData = await response.json();

            if (defaultData) {
                populateFormWithData(defaultData);
            }
        } catch (error) {
            console.error('Failed to load default fields:', error);
            // Load hardcoded defaults as fallback
            loadHardcodedDefaults();
        }
    }

    function populateFormWithData(data) {
        // Clear existing fields
        el('#controlFields').innerHTML = '';
        el('#varFields').innerHTML = '';

        // Set leader and bibliographic level
        el('#leader').value = data.leader || '00000nam a2200000 a 4500';
        el('#biblevel').value = data.biblevel || 'm';

        // Create control fields
        if (data.controlfields && data.controlfields.length > 0) {
            data.controlfields.forEach(field => {
                createControlField(field.tag, field.value);
            });
        }

        // Create variable fields
        if (data.variablefields && data.variablefields.length > 0) {
            data.variablefields.forEach(field => {
                createVariableField(
                    field.tag,
                    field.ind1 || ' ',
                    field.ind2 || ' ',
                    field.subfields
                );
            });
        }

        // Update last subfield code
        updateLastSubfieldCode();
    }

    function loadHardcodedDefaults() {
        // Clear existing fields
        el('#controlFields').innerHTML = '';
        el('#varFields').innerHTML = '';

        // Add default control fields
        createControlField('001','');
        createControlField('003','PH-FEU');
        createControlField('005', new Date().toISOString());
        createControlField('007','cr|||||||||||');
        createControlField('008', new Date().toISOString().replace(/[-:]/g, '').slice(2, 14) + 's2024    ph ||||| |||||00| 0 eng  ');

        // Add default variable fields with the specified tags
        createVariableField('020',' ',' ',[{code:'a',value:'978-971-23-4567-8'}]);
        createVariableField('041',' ',' ',[{code:'a',value:'eng'}]);
        createVariableField('082','0','0',[{code:'a',value:'005.73'}]);
        createVariableField('100','1',' ',[{code:'a',value:'Smith, John'}]);
        createVariableField('245','1','0',[{code:'a',value:'Data Structures and Algorithms /'},{code:'c',value:'John Smith'}]);
        createVariableField('250',' ',' ',[{code:'a',value:'2nd Edition'}]);
        createVariableField('264',' ','1',[{code:'a',value:'Quezon City :'},{code:'b',value:'Rex Bookstore,'},{code:'c',value:'2024'}]);
        createVariableField('300',' ',' ',[{code:'a',value:'345 pages :'},{code:'b',value:'illustrations ;'},{code:'c',value:'23 cm'}]);
        createVariableField('520',' ',' ',[{code:'a',value:'A textbook on modern data structures and algorithms covering fundamental concepts and advanced topics.'}]);
        createVariableField('650',' ','0',[{code:'a',value:'Data structures (Computer science)'}]);

        updateLastSubfieldCode();
    }

    function bindEvents() {
        // Save button with MongoDB integration
        el('#saveBtn').onclick = async () => {
            await saveRecordToMongoDB();
        };

        // Existing event bindings
        el('#addFieldBtn').onclick = (e)=>{
            e.preventDefault();
            createVariableField('650',' ',' ');
        }

        el('#addControlBtn').onclick = ()=>{
            createControlField('008','');
        }

        el('#resetBtn').onclick = ()=>{
            if(!confirm('Reset the form? This will remove your current fields.')) return;
            loadDefaultFields();
            el('#previewArea').textContent='No preview yet — click Preview MARC Text.';
        }

        el('#previewBtn').onclick = ()=>{
            const rec = gatherRecord();
            previewArea.textContent = formatMARCText(rec);
        }

        el('#copyBtn').onclick = async ()=>{
            const rec = gatherRecord();
            const t = formatMARCText(rec);
            try{ await navigator.clipboard.writeText(t); alert('MARC text copied to clipboard'); }
            catch(e){ alert('Copy failed — permission denied. Use Preview and select-copy.'); }
        }

        el('#downloadBtn').onclick = ()=>{
            const rec = gatherRecord();
            const blob = new Blob([JSON.stringify(rec,null,2)],{type:'application/json'});
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a'); a.href = url; a.download = 'marc_record.json'; document.body.appendChild(a); a.click(); a.remove(); URL.revokeObjectURL(url);
        }

        el('#exportJson').onclick = ()=> el('#downloadBtn').click();

        el('#validateBtn').onclick = ()=>{
            const rec = gatherRecord();
            const errors=[];
            if(!rec.leader || rec.leader.length<24) errors.push('Leader should be 24 characters (filled or padded).');
            rec.controlfields.forEach(c=>{ if(!/^\d{3}$/.test(c.tag)) errors.push('Control tag "'+c.tag+'" is not 3 digits'); });
            rec.variablefields.forEach(f=>{
                if(!/^\d{3}$/.test(f.tag)) errors.push('Variable tag "'+f.tag+'" is not 3 digits');
                f.subfields.forEach(s=>{ if(!/^[a-z0-9]$/i.test(s.code)) errors.push('Subfield code "'+s.code+'" in tag '+f.tag+' invalid'); });
            });
            if(errors.length===0) alert('No validation errors found.'); else alert('Validation errors:\n- '+errors.join('\n- '));
        }

        el('#clearPreview').onclick = ()=> el('#previewArea').textContent='No preview yet — click Preview MARC Text.';

        // Theme toggle functionality
        el('#themeToggle').addEventListener('click', () => {
            document.documentElement.classList.toggle('day-mode');

            // Update the toggle button icon
            const isDayMode = document.documentElement.classList.contains('day-mode');
            el('#themeToggle').innerHTML = isDayMode ?
                '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M9.37 5.51A7.35 7.35 0 0 0 9.1 7.5c0 4.08 3.32 7.4 7.4 7.4.68 0 1.35-.09 1.99-.27A7.014 7.014 0 0 1 12 19c-3.86 0-7-3.14-7-7 0-2.93 1.81-5.45 4.37-6.49z"/></svg>' :
                '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 18c-3.31 0-6-2.69-6-6s2.69-6 6-6 6 2.69 6 6-2.69 6-6 6zm0-10c-2.21 0-4 1.79-4 4s1.79-4 4-4 4-1.79 4-4-1.79-4-4-4zm0 6c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm-1-9h2v2h-2zm0 14h2v2h-2zm-8-8h2v2H3zm14 0h2v2h-2zm-10.5 5.5l1.41-1.41 1.41 1.41-1.41 1.41zm-3-11.09l1.41 1.41-1.41 1.41-1.41-1.41zm0 14.09l1.41-1.41 1.41 1.41-1.41 1.41zm11.09-13.59l1.41 1.41-1.41 1.41-1.41-1.41z"/></svg>';
        });

        // helper to prefill large JSON-like initial values (if user pasted) — allow editing
        (function normalizeInitial(){
            elAll('.controlValue').forEach(i=>{
                try{ if(i.value.trim().startsWith('[')){ const parsed=JSON.parse(i.value); i.value = Array.isArray(parsed)? parsed.map(x=> (x.code?`$${x.code} ${x.value}`:JSON.stringify(x))).join(' ') : i.value; }}catch(e){}
            })
        })();

        // keyboard shortcut: Ctrl+S to save
        window.addEventListener('keydown', (e)=>{ if((e.ctrlKey||e.metaKey) && e.key.toLowerCase()==='s'){ e.preventDefault(); el('#saveBtn').click(); }});
    }

    async function saveRecordToMongoDB() {
        const record = gatherRecord();

        try {
            const response = await fetch(API.store, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(record)
            });

            const result = await response.json();

            if (result.success) {
                alert('MARC21 record saved successfully to MongoDB!');
                console.log('Record ID:', result.record_id);
            } else {
                alert('Failed to save record: ' + result.message);
            }
        } catch (error) {
            console.error('Error saving record:', error);
            alert('Error saving record to database.');
        }
    }

    // Function to get the next alphabetical character
    function getNextChar() {
        if (!lastSubfieldCode || lastSubfieldCode === 'z' || lastSubfieldCode === 'Z') {
            lastSubfieldCode = 'a';
            return 'a';
        }

        // Handle digits - continue to letters
        if (lastSubfieldCode.match(/\d/)) {
            if (lastSubfieldCode === '9') {
                lastSubfieldCode = 'a';
                return 'a';
            }
            lastSubfieldCode = String.fromCharCode(lastSubfieldCode.charCodeAt(0) + 1);
            return lastSubfieldCode;
        }

        // Handle letters
        if (lastSubfieldCode.match(/[a-yA-Y]/)) {
            lastSubfieldCode = String.fromCharCode(lastSubfieldCode.toLowerCase().charCodeAt(0) + 1);
            return lastSubfieldCode;
        }

        // Default case
        lastSubfieldCode = 'a';
        return 'a';
    }

    // Function to update the last subfield code based on existing content
    function updateLastSubfieldCode() {
        const allSubfieldCodes = Array.from(document.querySelectorAll('.subfield-code'))
            .map(input => input.value.trim())
            .filter(code => code.length === 1 && /[a-z0-9]/i.test(code));

        if (allSubfieldCodes.length > 0) {
            // Sort to find the highest value
            const sortedCodes = allSubfieldCodes.sort();
            lastSubfieldCode = sortedCodes[sortedCodes.length - 1];
        } else {
            lastSubfieldCode = 'a';
        }
    }

    function createControlField(tag = '001', value = ''){
        const controlContainer = el('#controlFields');
        const wrap = document.createElement('div');
        wrap.className = 'field';
        wrap.innerHTML = `
            <div class="tag"><label>Tag</label><input type="text" class="tagInput" value="${tag}" maxlength="3"></div>
            <div style="flex:1"><label>Value</label><input type="text" class="controlValue" value="${escapeHtml(value)}"></div>
            <div class="field-actions">
                <button type="button" class="small" data-action="remove">Remove</button>
            </div>
        `;
        wrap.querySelector('[data-action="remove"]').onclick = () => wrap.remove();
        controlContainer.appendChild(wrap);
        return wrap;
    }

    function createVariableField(tag='100', ind1=' ', ind2=' ', subfields=null){
        const varContainer = el('#varFields');
        // If no subfields provided, create one with the next sequential code
        if (!subfields) {
            const nextCode = getNextChar();
            subfields = [{code: nextCode, value: ''}];
        }

        const fld = document.createElement('div');
        fld.className='field';
        fld.innerHTML = `
            <div class="tag"><label>Tag</label><input type="text" class="tagInput" value="${tag}" maxlength="3"></div>
            <div class="indicators">
                <label>Indicators</label>
                <div style="display:flex;gap:6px"><input type="text" maxlength="1" class="ind1" value="${ind1}"><input type="text" maxlength="1" class="ind2" value="${ind2}"></div>
            </div>
            <div class="subfields">
                <label>Subfields</label>
                <div class="subfieldList"></div>
                <div style="display:flex;gap:6px;margin-top:6px"><button type="button" class="small" data-action="addSub">+ Subfield</button><button type="button" class="small" data-action="clone">Clone</button></div>
            </div>
            <div class="field-actions">
                <button type="button" class="small" data-action="moveUp">▲</button>
                <button type="button" class="small" data-action="moveDown">▼</button>
                <button type="button" class="small" data-action="remove">Remove</button>
            </div>
        `;

        const subList = fld.querySelector('.subfieldList');
        const addSubBtn = fld.querySelector('[data-action="addSub"]');
        const cloneBtn = fld.querySelector('[data-action="clone"]');

        function addSub(code='', value=''){
            // If no code provided, get the next sequential code
            if (!code) {
                code = getNextChar();
            }

            const r = document.createElement('div');
            r.className = 'subfield-row';
            r.innerHTML = `
                <input class="subfield-code" placeholder="code" maxlength="1" value="${code}">
                <input class="subfield-value" placeholder="value" value="${escapeHtml(value)}">
                <button type="button" class="small" data-action="removeSub">Remove</button>
            `;

            // Update lastSubfieldCode when user manually changes a code
            r.querySelector('.subfield-code').addEventListener('change', function() {
                if (this.value) {
                    lastSubfieldCode = this.value;
                }
            });

            r.querySelector('[data-action="removeSub"]').onclick = () => r.remove();
            subList.appendChild(r);
            return r;
        }

        addSubBtn.onclick = () => addSub();
        cloneBtn.onclick = () => cloneField(fld);

        fld.querySelector('[data-action="remove"]').onclick = () => fld.remove();
        fld.querySelector('[data-action="moveUp"]').onclick = () => {
            const prev = fld.previousElementSibling;
            if(prev) varContainer.insertBefore(fld, prev);
        }
        fld.querySelector('[data-action="moveDown"]').onclick = () => {
            const next = fld.nextElementSibling;
            if(next) varContainer.insertBefore(next, fld);
        }

        // populate initial subfields
        subfields.forEach(s => addSub(s.code, s.value));

        varContainer.appendChild(fld);
        return fld;
    }

    function cloneField(f){
        const tag = f.querySelector('.tagInput').value;
        const ind1 = f.querySelector('.ind1').value;
        const ind2 = f.querySelector('.ind2').value;
        const srows = Array.from(f.querySelectorAll('.subfield-row'));
        const subs = srows.map(r=>({code:r.querySelector('.subfield-code').value||'a', value:r.querySelector('.subfield-value').value||''}));
        return createVariableField(tag, ind1, ind2, subs);
    }

    function escapeHtml(s){
        return (s||'').replaceAll('&','&amp;').replaceAll('<','&lt;').replaceAll('>','&gt;');
    }

    function gatherRecord(){
        const leader = document.getElementById('leader').value || '';
        const biblevel = document.getElementById('biblevel').value;
        const controls = elAll('#controlFields .field').map(f=>({tag: f.querySelector('.tagInput').value.trim(), value: f.querySelector('.controlValue').value})).filter(x=>x.tag);
        const variables = elAll('#varFields .field').map(f=>{
            const tag = f.querySelector('.tagInput').value.trim();
            const ind1 = (f.querySelector('.ind1').value||' ').slice(0,1);
            const ind2 = (f.querySelector('.ind2').value||' ').slice(0,1);
            const subs = Array.from(f.querySelectorAll('.subfield-row')).map(r=>({code:(r.querySelector('.subfield-code').value||'a').slice(0,1), value:r.querySelector('.subfield-value').value}));
            return {tag, ind1, ind2, subfields:subs};
        }).filter(v=>v.tag);

        return {leader, biblevel, controlfields:controls, variablefields:variables};
    }

    function formatMARCText(rec){
        // simple MARC-like textual print
        let out = '';
        out += 'LDR ' + (rec.leader||'') + '\n';
        rec.controlfields.forEach(c=>{ out += c.tag.padEnd(4,' ') + ' ' + c.value + '\n'; });
        rec.variablefields.forEach(f=>{
            const sub = f.subfields.map(s=>`$${s.code} ${s.value}`).join(' ');
            out += f.tag + ' ' + (f.ind1||' ') + (f.ind2||' ') + ' ' + sub + '\n';
        });
        return out;
    }
  </script>
</body>
</html>
