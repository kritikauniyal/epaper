
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>News Granth – Epaper Edit Panel</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
  <!-- Quill editor -->
  <link href="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.snow.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.min.js"></script>
  <!-- html2canvas (optional PNG export) -->
  <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
  <style>
    :root{
      --primary:#0b5cff; --bg:#e9f1ff; --sidebar:#e35f5f; --panel:#5f72e3; --accent:#21c4b5;
    }
    *{box-sizing:border-box}
    body{margin:0;font-family:Inter,system-ui,Segoe UI,Roboto,Helvetica,Arial,sans-serif;background:linear-gradient(135deg,#7bd0ff 0%,#9df9e0 100%);}
    header{background:#ef6a3b;color:#0a2850;padding:18px 24px;font-weight:800;font-size:28px;display:flex;align-items:center;justify-content:space-between;letter-spacing:.5px}
    .wrap{display:grid;grid-template-columns:240px 300px 1fr;gap:16px;padding:16px}
    /* Sidebar */
    .sidebar{background:linear-gradient(180deg,#e86f6f,#d45555);border-radius:16px;padding:18px;color:#fff;min-height:75vh}
    .nav h3{margin:8px 0 14px 0;font-weight:800;letter-spacing:.4px}
    .nav a{display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:12px;color:#fff;text-decoration:none;font-weight:600}
    .nav a:hover{background:rgba(255,255,255,.15)}
    .badge{display:inline-block;background:rgba(255,255,255,.2);padding:3px 8px;border-radius:999px;font-size:12px;margin-left:8px}

    /* Filters */
    .filters{background:linear-gradient(180deg,#6aa2ff,#6b60ff);border-radius:16px;padding:16px;color:#fff}
    .filters h4{margin:0 0 12px 0;font-weight:800}
    .field{display:flex;flex-direction:column;margin:10px 0}
    .field label{font-size:12px;margin-bottom:6px;opacity:.95}
    .field select,.field input{border:none;border-radius:10px;padding:10px 12px;font-size:14px;outline:none}

    /* Planner */
    .planner-card{background:#fff;border-radius:16px;padding:16px;box-shadow:0 6px 18px rgba(0,0,0,.06)}
    .planner-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:10px}
    .btn{border:none;border-radius:12px;padding:10px 14px;font-weight:700;cursor:pointer}
    .btn.outline{background:#fff;border:2px solid #0b5cff;color:#0b5cff}
    .btn.fill{background:#0b5cff;color:#fff}
    .grid{display:grid;grid-template-columns:repeat(12,1fr);gap:10px}
    .cell{background:#fff;border-radius:12px;border:2px solid #eaeaea;padding:8px;min-height:90px;display:flex;flex-direction:column}
    .cell .top{display:flex;align-items:center;justify-content:space-between;margin-bottom:6px}
    .cell h6{margin:0;font-size:12px;font-weight:800}
    .cell .place{font-size:10px;opacity:.6}
    .cell .body{font-size:12px;color:#2a2a2a;line-height:1.35;flex:1}
    .cell img{width:100%;border-radius:8px;margin:4px 0}

    /* Field sizes (example) */
    .span-6{grid-column:span 6}
    .span-3{grid-column:span 3}
    .span-4{grid-column:span 4}
    .span-5{grid-column:span 5}
    .row-2{min-height:160px}

    /* Page tabs */
    .tabs{display:flex;gap:10px;margin-top:12px;flex-wrap:wrap}
    .tab{background:#fff6d8;border:2px solid #ffe7a4;border-radius:12px;padding:8px 12px;font-weight:700}

    /* Modal */
    .modal{position:fixed;inset:0;background:rgba(0,0,0,.45);display:none;align-items:center;justify-content:center;padding:20px;z-index:50}
    .modal.open{display:flex}
    .sheet{width:min(1100px,96vw);background:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 10px 36px rgba(0,0,0,.22)}
    .sheet header{display:flex;align-items:center;justify-content:space-between;background:#0b5cff;color:#fff;padding:12px 16px;font-size:18px}
    .sheet .content{padding:14px}
    .editor-wrap{display:grid;grid-template-columns:320px 1fr;gap:14px}
    .editor-wrap .meta .field{margin:8px 0}
    .footer{display:flex;justify-content:flex-end;gap:10px;padding:12px 16px;border-top:1px solid #eee}

    .hint{font-size:12px;color:#666;margin-top:6px}

    @media (max-width: 960px){
      .wrap{grid-template-columns:1fr;}
      .editor-wrap{grid-template-columns:1fr}
    }

    /* Print mode */
    @media print{
      header, .sidebar, .filters, .btn, .tabs{display:none!important}
      body{background:#fff}
      .wrap{grid-template-columns:1fr;padding:0}
      .planner-card{box-shadow:none;border:none}
    }
  </style>
</head>
<body>
  <header>
    <div>NEWS GRANTH <span class="badge">Epaper</span></div>
  </header>

  <div class="wrap">
    <!-- Sidebar -->
    <aside class="sidebar">
      <div class="nav">
        <h3>Menu</h3>
        <a href="#">🏠 Dashboard</a>
        <a href="#">📝 Compose</a>
        <a href="#">✅ Approvals</a>
        <a href="#">📤 Export</a>
        <a href="#">🧑 Reporter</a>
      </div>
      <div style="margin-top:18px">
        <div style="font-weight:800;margin-bottom:8px">Report Add</div>
        <div class="field"><label>Name</label><input id="rep-name" placeholder="Full name"></div>
        <div class="field"><label>Mob No</label><input id="rep-mob" placeholder="98xxxxxx"></div>
        <div class="field"><label>Email Id</label><input id="rep-email" placeholder="name@email.com"></div>
        <div class="field"><label>Aadhar No</label><input id="rep-aadhar" placeholder="XXXX-XXXX-XXXX"></div>
        <div class="field"><label>State</label><input id="rep-state" placeholder="State"></div>
        <div class="field"><label>City</label><input id="rep-city" placeholder="City"></div>
        <div class="field"><label>Designation</label><input id="rep-desig" placeholder="Reporter"></div>
        <div class="field"><label>Address</label><input id="rep-addr" placeholder="Address"></div>
        <button class="btn outline" onclick="alert('Reporter saved (demo)')">Save Reporter</button>
      </div>
    </aside>

    <!-- Filters -->
    <section class="filters">
      <h4>Filter</h4>
      <div class="field">
        <label>Date</label>
        <input type="date" id="flt-date" />
      </div>
      <div class="field">
        <label>State</label>
        <select id="flt-state">
          <option value="Bihar" selected>Bihar</option>
          <option value="Jharkhand">Jharkhand</option>
          <option value="UP">Uttar Pradesh</option>
        </select>
      </div>
      <div class="field">
        <label>City</label>
        <select id="flt-city">
          <option>Patna</option>
          <option>Muzaffarpur</option>
          <option>Gaya</option>
        </select>
      </div>
      <div class="field">
        <label>Page</label>
        <select id="flt-page">
          <option value="1" selected>Page 1</option>
          <option value="2">Page 2</option>
          <option value="3">Page 3</option>
          <option value="4">Page 4</option>
          <option value="5">Page 5</option>
          <option value="6">Page 6</option>
          <option value="7">Page 7</option>
          <option value="8">Page 8</option>
        </select>
      </div>
      <div class="hint">Tip: Filters are demo only; page layout is fixed in this prototype.</div>
    </section>

    <!-- Planner -->
    <section>
      <div class="planner-card" id="planner">
        <div class="planner-head">
          <div style="font-weight:800">PAGE PLANNER</div>
          <div>
            <button class="btn outline" onclick="window.print()">Print / PDF</button>
            <button class="btn fill" onclick="exportPNG()">Export PNG</button>
          </div>
        </div>

        <div class="grid">
          <!-- 10 predefined fields with different spans -->
          <div class="cell span-6 row-2" data-field="1" style="border-color:#29c77f" onclick="openEditor(1)">
            <div class="top"><h6>Field 1</h6><span class="place">click to edit</span></div>
            <div class="body"></div>
          </div>
          <div class="cell span-3" data-field="2" style="border-color:#ffc042" onclick="openEditor(2)">
            <div class="top"><h6>Field 2</h6><span class="place">click to edit</span></div>
            <div class="body"></div>
          </div>
          <div class="cell span-3" data-field="7" style="border-color:#ff6b6b" onclick="openEditor(7)">
            <div class="top"><h6>Field 7</h6><span class="place">click to edit</span></div>
            <div class="body"></div>
          </div>

          <div class="cell span-3" data-field="4" style="border-color:#3a86ff" onclick="openEditor(4)">
            <div class="top"><h6>Field 4</h6><span class="place">click to edit</span></div>
            <div class="body"></div>
          </div>
          <div class="cell span-3" data-field="8" style="border-color:#f6b135" onclick="openEditor(8)">
            <div class="top"><h6>Field 8</h6><span class="place">click to edit</span></div>
            <div class="body"></div>
          </div>
          <div class="cell span-3" data-field="3" style="border-color:#ff4d72" onclick="openEditor(3)">
            <div class="top"><h6>Field 3</h6><span class="place">click to edit</span></div>
            <div class="body"></div>
          </div>
          <div class="cell span-3" data-field="5" style="border-color:#26c281" onclick="openEditor(5)">
            <div class="top"><h6>Field 5</h6><span class="place">click to edit</span></div>
            <div class="body"></div>
          </div>
          <div class="cell span-3" data-field="6" style="border-color:#d44a7e" onclick="openEditor(6)">
            <div class="top"><h6>Field 6</h6><span class="place">click to edit</span></div>
            <div class="body"></div>
          </div>
          <div class="cell span-3" data-field="10" style="border-color:#ff6b6b" onclick="openEditor(10)">
            <div class="top"><h6>Field 10</h6><span class="place">click to edit</span></div>
            <div class="body"></div>
          </div>
          <div class="cell span-3" data-field="9" style="border-color:#3a86ff" onclick="openEditor(9)">
            <div class="top"><h6>Field 9</h6><span class="place">click to edit</span></div>
            <div class="body"></div>
          </div>
        </div>

        <div class="tabs">
          <div class="tab">Page 1</div>
          <div class="tab">Page 2</div>
          <div class="tab">Page 3</div>
          <div class="tab">Page 4</div>
          <div class="tab">Page 5</div>
          <div class="tab">Page 6</div>
          <div class="tab">Page 7</div>
          <div class="tab">Page 8</div>
        </div>
      </div>
    </section>
  </div>

  <!-- Modal Editor -->
  <div class="modal" id="modal">
    <div class="sheet">
      <header>
        <div>🧾 Edit Field <span id="modal-field">1</span></div>
        <button class="btn outline" onclick="closeEditor()">Close</button>
      </header>
      <div class="content">
        <div class="editor-wrap">
          <!-- Meta form -->
          <div class="meta">
            <div class="field"><label>Title</label><input id="meta-title" placeholder="Headline"/></div>
            <div class="field"><label>Category</label><input id="meta-cat" placeholder="Category"/></div>
            <div class="field"><label>Reporter</label><input id="meta-rep" placeholder="Reporter name"/></div>
            <div class="field"><label>Feature Image</label><input type="file" id="meta-img" accept="image/*"/></div>
            <div class="hint">Image will appear on the page block. Rich text below supports font, size, color & background like MS Word.</div>
          </div>
          <!-- Quill editor -->
          <div>
            <div id="toolbar"></div>
            <div id="editor" style="height:360px;background:#fff"></div>
          </div>
        </div>
      </div>
      <div class="footer">
        <button class="btn outline" onclick="clearEditor()">Clear</button>
        <button class="btn fill" onclick="saveToField()">Save to Field</button>
      </div>
    </div>
  </div>

  <script>
    // Quill toolbar with MS-Word like controls
    const toolbarOptions = [
      [{font: []}], [{size: ['small', false, 'large', 'huge']}],
      ['bold','italic','underline','strike'],
      [{color: []}, {background: []}],
      [{script:'sub'},{script:'super'}],
      [{header:1},{header:2}],
      [{list:'ordered'},{list:'bullet'}],
      [{indent:'-1'},{indent:'+1'}],
      [{align: []}],
      ['link','image','clean']
    ];
    const quill = new Quill('#editor', { theme: 'snow', modules: { toolbar: toolbarOptions } });

    let currentField = 1;
    const modal = document.getElementById('modal');
    const modalField = document.getElementById('modal-field');

    function openEditor(fieldId){
      currentField = fieldId; modalField.textContent = fieldId; modal.classList.add('open');
      // load existing content
      const cell = document.querySelector(`.cell[data-field="${fieldId}"]`);
      const title = cell.getAttribute('data-title') || '';
      const cat = cell.getAttribute('data-cat') || '';
      const rep = cell.getAttribute('data-rep') || '';
      const delta = cell.getAttribute('data-delta');
      document.getElementById('meta-title').value = title;
      document.getElementById('meta-cat').value = cat;
      document.getElementById('meta-rep').value = rep;
      quill.setContents(delta ? JSON.parse(delta) : []);
    }
    function closeEditor(){ modal.classList.remove('open'); }
    function clearEditor(){ quill.setText(''); document.getElementById('meta-title').value=''; }

    // image upload -> embed into editor at caret & store preview
    document.getElementById('meta-img').addEventListener('change', (e)=>{
      const file = e.target.files[0];
      if(!file) return;
      const reader = new FileReader();
      reader.onload = () => {
        const range = quill.getSelection(true) || { index: quill.getLength(), length: 0 };
        quill.insertEmbed(range.index, 'image', reader.result, 'user');
        quill.setSelection(range.index + 1, 0);
        // also store as featured image on save
        document.getElementById('meta-img').dataset.preview = reader.result;
      };
      reader.readAsDataURL(file);
    });

    // function saveToField(){
    //   const cell = document.querySelector(`.cell[data-field="${currentField}"]`);
    //   const body = cell.querySelector('.body');
    //   const delta = quill.getContents();
    //   const html = quill.root.innerHTML;
    //   const title = document.getElementById('meta-title').value.trim();
    //   const cat = document.getElementById('meta-cat').value.trim();
    //   const rep = document.getElementById('meta-rep').value.trim();
    //   const img = document.getElementById('meta-img').dataset.preview;

    //   // render into the cell (simple, truncated)
    //   body.innerHTML = '';
    //   if(img){ const im = document.createElement('img'); im.src = img; body.appendChild(im); }
    //   if(title){ const h = document.createElement('div'); h.style.fontWeight='800'; h.style.margin='4px 0'; h.textContent = title; body.appendChild(h); }
    //   const cont = document.createElement('div'); cont.innerHTML = html; body.appendChild(cont);

    //   // store meta on cell
    //   cell.setAttribute('data-delta', JSON.stringify(delta));
    //   cell.setAttribute('data-title', title);
    //   cell.setAttribute('data-cat', cat);
    //   cell.setAttribute('data-rep', rep);

    //   closeEditor();
    // }

    function saveToField(){

  const payload = {
     date: document.getElementById('flt-date').value,
     state: document.getElementById('flt-state').value,
     city: document.getElementById('flt-city').value,
     page: document.getElementById('flt-page').value,
     field: currentField,
     title: document.getElementById('meta-title').value,
     category: document.getElementById('meta-cat').value,
     reporter: document.getElementById('meta-rep').value,
     content: quill.root.innerHTML,
     image: document.getElementById('meta-img').dataset.preview || ''
  };

  fetch("<?=base_url('save-field')?>",{
    method:"POST",
    headers:{"Content-Type":"application/x-www-form-urlencoded"},
    body:new URLSearchParams(payload)
  })
  .then(r=>r.text())
  .then(alert);

  closeEditor();
}

    async function exportPNG(){
      const node = document.getElementById('planner');
      if(!window.html2canvas){ alert('html2canvas not loaded'); return; }
      const canvas = await html2canvas(node, {scale:2});
      const link = document.createElement('a');
      link.download = `epaper-${document.getElementById('flt-city').value}-page${document.getElementById('flt-page').value}.png`;
      link.href = canvas.toDataURL('image/png');
      link.click();
    }
  </script>
</body>
</html>
