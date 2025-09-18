<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>BOOK</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/BookHigh.css') }}">
  <style>
  </style>
</head>
<body>
  <div class="container">
    <header>
      <div style="display:flex;flex-direction:column">
        <h1>The Alchemist by Coelho, Paulo</h1>
        <div class="breadcrumb">Catalog → Bibliographic Details → Record #8</div>
      </div>
    </header>

    <div class="tabs">
      <div class="tab active" data-tab="details">Bibliographic Details</div>
      <div class="tab" data-tab="items">Items (3)</div>
      <div class="tab" data-tab="circulation">Circulation</div>
      <div class="tab" data-tab="history">History</div>
    </div>

    <div class="card" id="details-tab">
      <div class="details-grid">
        <div>
          <h2 style="margin-top:0">Bibliographic Information</h2>

          <div class="detail-row">
            <div class="detail-label">Title:</div>
            <div class="detail-value">The Alchemist</div>
          </div>

          <div class="detail-row">
            <div class="detail-label">Author:</div>
            <div class="detail-value">Coelho, Paulo</div>
          </div>

          <div class="detail-row">
            <div class="detail-label">Accession#:</div>
            <div class="detail-value">10001</div>
          </div>

          <div class="detail-row">
            <div class="detail-label">ISBN:</div>
            <div class="detail-value">9780061122415</div>
          </div>

          <div class="detail-row">
            <div class="detail-label">Publication:</div>
            <div class="detail-value">New York : HarperCollins, 1993</div>
          </div>

          <div class="detail-row">
            <div class="detail-label">Edition:</div>
            <div class="detail-value">25th Anniversary Edition</div>
          </div>

          <div class="detail-row">
            <div class="detail-label">Physical Description:</div>
            <div class="detail-value">208 pages ; 20 cm</div>
          </div>

          <div class="detail-row">
            <div class="detail-label">Series:</div>
            <div class="detail-value">Harper Classics</div>
          </div>

          <div class="detail-row">
            <div class="detail-label">Subjects:</div>
            <div class="detail-value">Fiction, Allegories, Self-realization, Andalusian (Spain), Soul, Personal growth</div>
          </div>

          <div class="detail-row">
            <div class="detail-label">Language:</div>
            <div class="detail-value">English (translated from Portuguese)</div>
          </div>

          <h2 style="margin-top:30px">Notes</h2>
          <p>A mystical story of Santiago, an Andalusian shepherd boy who yearns to travel in search of a worldly treasure. His quest will lead him to riches far different—and far more satisfying—than he ever imagined.</p>
        </div>

        <div>
          <img src="https://covers.openlibrary.org/b/isbn/9780061122415-L.jpg" class="book-cover" alt="Book cover of The Alchemist">

          <div class="action-buttons">
            <button class="primary" id="edit-record-btn"><i class="fas fa-edit"></i> Edit Record</button>
            <button class="ghost" id="add-item-btn"><i class="fas fa-plus"></i> Add Item</button>
            <button class="ghost" id="replace-record-btn"><i class="fas fa-exchange-alt"></i> Replace Record</button>
            <button class="ghost" id="archive-record-btn"><i class="fas fa-archive"></i> Archive Record</button>
          </div>

          <div style="margin-top: 20px;">
            <h3>Quick Links</h3>
            <div style="display: flex; flex-direction: column; gap: 8px;">
              <button class="ghost" id="marc-view-btn" style="justify-content: flex-start;"><i class="fas fa-list"></i> MARC View</button>
              <button class="ghost" id="marc-edit-btn" style="justify-content: flex-start;"><i class="fas fa-code"></i> MARC Edit</button>
              <button class="ghost" id="label-preview-btn" style="justify-content: flex-start;"><i class="fas fa-file-alt"></i> Label Preview</button>
              <button class="ghost" id="update-items-btn" style="justify-content: flex-start;"><i class="fas fa-sync-alt"></i> Update Items</button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="card" id="items-tab" style="display: none;">
      <h2>Item Information</h2>

      <table class="items-table">
        <thead>
          <tr>
            <th>Barcode</th>
            <th>Call Number</th>
            <th>Location</th>
            <th>Status</th>
            <th>Date Due</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>NLA1234567</td>
            <td>FIC COE</td>
            <td>Main Library - Fiction Section</td>
            <td><span class="status-badge available">Available</span></td>
            <td>-</td>
          </tr>
          <tr>
            <td>NLA1234568</td>
            <td>FIC COE</td>
            <td>Main Library - Fiction Section</td>
            <td><span class="status-badge checked-out">Checked out</span></td>
            <td>2023-10-15</td>

          </tr>
          <tr>
            <td>NLA1234569</td>
            <td>FIC COE</td>
            <td>Branch Library - Display Section</td>
            <td><span class="status-badge on-hold">On hold</span></td>
            <td>-</td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="card" id="circulation-tab" style="display: none;">
      <h2>Circulation Information</h2>

      <h3>Current Checkouts</h3>
      <table class="items-table">
        <thead>
          <tr>
            <th>Patron</th>
            <th>Barcode</th>
            <th>Checkout Date</th>
            <th>Due Date</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>John Smith (ID: 12345)</td>
            <td>NLA1234568</td>
            <td>2023-09-15</td>
            <td>2023-10-15</td>
            <td>
              <button class="ghost renew-btn" data-barcode="NLA1234568" style="padding: 4px 8px;"><i class="fas fa-undo"></i> Renew</button>
            </td>
          </tr>
        </tbody>
      </table>

      <h3 style="margin-top: 30px;">Current Holds</h3>
      <table class="items-table">
        <thead>
          <tr>
            <th>Patron</th>
            <th>Placement Date</th>
            <th>Expiration Date</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>Maria Garcia (ID: 23456)</td>
            <td>2023-09-20</td>
            <td>2023-10-20</td>
            <td>Waiting</td>
            <td>
              <button class="ghost cancel-hold-btn" data-patron="23456" style="padding: 4px 8px;"><i class="fas fa-times"></i> Cancel</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="card" id="history-tab" style="display: none;">
      <h2>Circulation History</h2>

      <table class="items-table">
        <thead>
          <tr>
            <th>Date</th>
            <th>Patron</th>
            <th>Action</th>
            <th>Library</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>2023-08-10</td>
            <td>Robert Johnson (ID: 34567)</td>
            <td>Checkin</td>
            <td>Main Library</td>
          </tr>
          <tr>
            <td>2023-07-15</td>
            <td>Robert Johnson (ID: 34567)</td>
            <td>Checkout</td>
            <td>Main Library</td>
          </tr>
          <tr>
            <td>2023-06-20</td>
            <td>Sarah Williams (ID: 45678)</td>
            <td>Checkin</td>
            <td>Branch Library</td>
          </tr>
          <tr>
            <td>2023-05-25</td>
            <td>Sarah Williams (ID: 45678)</td>
            <td>Checkout</td>
            <td>Branch Library</td>
          </tr>
          <tr>
            <td>2023-04-15</td>
            <td>James Brown (ID: 56789)</td>
            <td>Checkin</td>
            <td>Main Library</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Theme toggle button -->
  <div class="theme-toggle" id="themeToggle">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
      <path d="M12 18c-3.31 0-6-2.69-6-6s2.69-6 6-6 6 2.69 6 6-2.69 6-6 6zm0-10c-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4-1.79-4-4-4zm0 6c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm-1-9h2v2h-2zm0 14h2v2h-2zm-8-8h2v2H3zm14 0h2v2h-2zm-10.5 5.5l1.41-1.41 1.41 1.41-1.41 1.41zm-3-11.09l1.41 1.41-1.41 1.41-1.41-1.41zm0 14.09l1.41-1.41 1.41 1.41-1.41 1.41zm11.09-13.59l1.41 1.41-1.41 1.41-1.41-1.41z"/>
    </svg>
  </div>

  <!-- Edit Record Modal -->
  <div class="modal" id="edit-record-modal">
    <div class="modal-content">
      <div class="modal-header">
        <h3>Edit Bibliographic Record</h3>
        <button class="modal-close" data-modal="edit-record-modal">&times;</button>
      </div>
      <div class="form-group">
        <label for="edit-title">Title</label>
        <input type="text" id="edit-title" value="The Alchemist">
      </div>
      <div class="form-group">
        <label for="edit-author">Author</label>
        <input type="text" id="edit-author" value="Coelho, Paulo">
      </div>
      <div class="form-group">
        <label for="edit-isbn">ISBN</label>
        <input type="text" id="edit-isbn" value="9780061122415">
      </div>
      <div class="form-group">
        <label for="edit-publication">Publication</label>
        <input type="text" id="edit-publication" value="New York : HarperCollins, 1993">
      </div>
      <div class="form-group">
        <label for="edit-edition">Edition</label>
        <input type="text" id="edit-edition" value="25th Anniversary Edition">
      </div>
      <button class="primary" id="save-record-btn">Save Changes</button>
    </div>
  </div>

  <!-- Add Item Modal -->
  <div class="modal" id="add-item-modal">
    <div class="modal-content">
      <div class="modal-header">
        <h3>Add New Item</h3>
        <button class="modal-close" data-modal="add-item-modal">&times;</button>
      </div>
      <div class="form-group">
        <label for="item-barcode">Barcode</label>
        <input type="text" id="item-barcode" placeholder="Enter barcode">
      </div>
      <div class="form-group">
        <label for="item-callnumber">Call Number</label>
        <input type="text" id="item-callnumber" placeholder="Enter call number">
      </div>
      <div class="form-group">
        <label for="item-location">Location</label>
        <select id="item-location">
          <option value="">Select location</option>
          <option value="main">Main Library - Fiction Section</option>
          <option value="branch">Branch Library - Display Section</option>
          <option value="reference">Reference Section</option>
        </select>
      </div>
      <button class="primary" id="save-item-btn">Add Item</button>
    </div>
  </div>

  <!-- Replace Record Modal -->
  <div class="modal" id="replace-record-modal">
    <div class="modal-content">
      <div class="modal-header">
        <h3>Replace Bibliographic Record</h3>
        <button class="modal-close" data-modal="replace-record-modal">&times;</button>
      </div>

      <div class="replace-methods">
        <div class="replace-method active" data-method="marc">
          <i class="fas fa-file-code"></i>
          <div>MARC File</div>
        </div>
        <div class="replace-method" data-method="z3950">
          <i class="fas fa-search"></i>
          <div>Z39.50 Search</div>
        </div>
        <div class="replace-method" data-method="manual">
          <i class="fas fa-keyboard"></i>
          <div>Manual Entry</div>
        </div>
      </div>

      <div id="marc-method" class="replace-method-content">
        <div class="file-upload" id="marc-file-upload">
          <i class="fas fa-cloud-upload-alt"></i>
          <div>Click to upload MARC file or drag and drop</div>
          <div style="font-size: 12px; margin-top: 5px;">Supported formats: MARC, MARCXML</div>
        </div>
        <input type="file" id="marc-file-input" style="display: none;" accept=".mrc,.marc,.xml,.marcxml">

        <div class="form-group">
          <label for="marc-character-encoding">Character Encoding</label>
          <select id="marc-character-encoding">
            <option value="UTF-8">UTF-8</option>
            <option value="MARC-8">MARC-8</option>
            <option value="ISO-8859-1">ISO-8859-1</option>
          </select>
        </div>

        <div class="form-group">
          <label for="marc-format">MARC Format</label>
          <select id="marc-format">
            <option value="MARC21">MARC21</option>
            <option value="UNIMARC">UNIMARC</option>
            <option value="OTHER">Other</option>
          </select>
        </div>
      </div>

      <div id="z3950-method" class="replace-method-content" style="display: none;">
        <div class="form-group">
          <label for="z3950-search">Search Term</label>
          <input type="text" id="z3950-search" placeholder="Enter ISBN, title, or author">
        </div>

        <div class="form-group">
          <label for="z3950-target">Z39.50 Target</label>
          <select id="z3950-target">
            <option value="loc">Library of Congress</option>
            <option value="british">British Library</option>
            <option value="oclc">OCLC WorldCat</option>
            <option value="custom">Custom Target</option>
          </select>
        </div>

        <button class="ghost" id="z3950-search-btn"><i class="fas fa-search"></i> Search</button>

        <div id="z3950-results" style="margin-top: 15px; display: none;">
          <h4>Search Results</h4>
          <div style="border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; padding: 10px; max-height: 200px; overflow-y: auto;">
            <div class="search-result">
              <input type="radio" name="z3950-record" id="result1">
              <label for="result1">The alchemist / Paulo Coelho. - New York : HarperCollins, 1993</label>
            </div>
            <div class="search-result">
              <input type="radio" name="z3950-record" id="result2">
              <label for="result2">O alquimista / Paulo Coelho. - Rio de Janeiro : Rocco, 1988</label>
            </div>
          </div>
        </div>
      </div>

      <div id="manual-method" class="replace-method-content" style="display: none;">
        <div class="form-group">
          <label for="manual-marc">MARC Record Data</label>
          <textarea id="manual-marc" rows="10" placeholder="Paste MARC record data here"></textarea>
        </div>

        <div class="form-group">
          <label for="manual-format">Input Format</label>
          <select id="manual-format">
            <option value="marc">MARC</option>
            <option value="marcxml">MARCXML</option>
          </select>
        </div>
      </div>

      <div style="margin-top: 20px; display: flex; gap: 10px; justify-content: flex-end;">
        <button class="ghost" id="preview-replace-btn"><i class="fas fa-eye"></i> Preview</button>
        <button class="primary" id="confirm-replace-btn">Replace Record</button>
      </div>
    </div>
  </div>

  <!-- MARC View Modal -->
  <div class="modal" id="marc-view-modal">
    <div class="modal-content">
      <div class="modal-header">
        <h3>MARC Record View</h3>
        <button class="modal-close" data-modal="marc-view-modal">&times;</button>
      </div>
      <div class="marc-record">
        <div class="marc-leader">00000cam a2200000 i 4500</div>

        <div class="marc-field"><span class="marc-tag">001</span>    12345678</div>
        <div class="marc-field"><span class="marc-tag">005</span>    20210901120000.0</div>
        <div class="marc-field"><span class="marc-tag">008</span>    990123s1999    nyu           000 1 eng</div>

        <div class="marc-field"><span class="marc-tag">020</span>    <span class="marc-subfield-code">$a</span>9780061122415</div>
        <div class="marc-field"><span class="marc-tag">040</span>    <span class="marc-subfield-code">$a</span>DLC<span class="marc-subfield-code">$b</span>eng<span class="marc-subfield-code">$c</span>DLC<span class="marc-subfield-code">$e</span>rda</div>

        <div class="marc-field"><span class="marc-tag">100</span>1  <span class="marc-subfield-code">$a</span>Coelho, Paulo.</div>

        <div class="marc-field"><span class="marc-tag">245</span>14 <span class="marc-subfield-code">$a</span>The alchemist /<span class="marc-subfield-code">$c</span>Paulo Coelho.</div>
        <div class="marc-field"><span class="marc-tag">250</span>    <span class="marc-subfield-code">$a</span>25th anniversary edition.</div>

        <div class="marc-field"><span class="marc-tag">264</span> 1 <span class="marc-subfield-code">$a</span>New York :<span class="marc-subfield-code">$b</span>HarperCollins,<span class="marc-subfield-code">$c</span>1993.</div>

        <div class="marc-field"><span class="marc-tag">300</span>    <span class="marc-subfield-code">$a</span>208 pages ;<span class="marc-subfield-code">$c</span>20 cm.</div>

        <div class="marc-field"><span class="marc-tag">336</span>    <span class="marc-subfield-code">$a</span>text<span class="marc-subfield-code">$b</span>txt<span class="marc-subfield-code">$2</span>rdacontent</div>
        <div class="marc-field"><span class="marc-tag">337</span>    <span class="marc-subfield-code">$a</span>unmediated<span class="marc-subfield-code">$b</span>n<span class="marc-subfield-code">$2</span>rdamedia</div>
        <div class="marc-field"><span class="marc-tag">338</span>    <span class="marc-subfield-code">$a</span>volume<span class="marc-subfield-code">$b</span>nc<span class="marc-subfield-code">$2</span>rdacarrier</div>

        <div class="marc-field"><span class="marc-tag">490</span> 1 <span class="marc-subfield-code">$a</span>Harper classics</div>

        <div class="marc-field"><span class="marc-tag">520</span>    <span class="marc-subfield-code">$a</span>A mystical story of Santiago, an Andalusian shepherd boy who yearns to travel in search of a worldly treasure.</div>

        <div class="marc-field"><span class="marc-tag">650</span> 0 <span class="marc-subfield-code">$a</span>Allegories.</div>
        <div class="marc-field"><span class="marc-tag">650</span> 0 <span class="marc-subfield-code">$a</span>Self-realization<span class="marc-subfield-code">$v</span>Fiction.</div>
        <div class="marc-field"><span class="marc-tag">650</span> 0 <span class="marc-subfield-code">$a</span>Andalusian (Spain)<span class="marc-subfield-code">$v</span>Fiction.</div>
        <div class="marc-field"><span class="marc-tag">650</span> 0 <span class="marc-subfield-code">$a</span>Soul<span class="marc-subfield-code">$v</span>Fiction.</div>
        <div class="marc-field"><span class="marc-tag">650</span> 0 <span class="marc-subfield-code">$a</span>Personal growth<span class="marc-subfield-code">$v</span>Fiction.</div>

        <div class="marc-field"><span class="marc-tag">800</span> 1 <span class="marc-subfield-code">$a</span>Coelho, Paulo.<span class="marc-subfield-code">$t</span>Harper classics.</div>
      </div>

      <div style="margin-top: 20px; display: flex; gap: 10px; justify-content: flex-end;">
        <button class="ghost" id="export-marc-btn"><i class="fas fa-download"></i> Export MARC</button>
        <button class="primary" id="close-marc-view-btn">Close</button>
      </div>
    </div>
  </div>

  <!-- MARC Edit Modal -->
  <div class="modal" id="marc-edit-modal">
    <div class="modal-content">
      <div class="modal-header">
        <h3>MARC Record Edit</h3>
        <button class="modal-close" data-modal="marc-edit-modal">&times;</button>
      </div>
      <div id="marc-edit-fields">
        <div class="marc-edit-field">
          <input type="text" class="marc-edit-tag" value="000" readonly>
          <input type="text" class="marc-edit-input" value="00000cam a2200000 i 4500">
          <button class="marc-edit-remove"><i class="fas fa-times"></i></button>
        </div>

        <div class="marc-edit-field">
          <input type="text" class="marc-edit-tag" value="020">
          <input type="text" class="marc-edit-input" value="$a9780061122415">
          <button class="marc-edit-remove"><i class="fas fa-times"></i></button>
        </div>

        <div class="marc-edit-field">
          <input type="text" class="marc-edit-tag" value="100">
          <input type="text" class="marc-edit-input" value="1#$aCoelho, Paulo.">
          <button class="marc-edit-remove"><i class="fas fa-times"></i></button>
        </div>

        <div class="marc-edit-field">
          <input type="text" class="marc-edit-tag" value="245">
          <input type="text" class="marc-edit-input" value="14$aThe alchemist /$cPaulo Coelho.">
          <button class="marc-edit-remove"><i class="fas fa-times"></i></button>
        </div>

        <div class="marc-edit-field">
          <input type="text" class="marc-edit-tag" value="250">
          <input type="text" class="marc-edit-input" value="$a25th anniversary edition.">
          <button class="marc-edit-remove"><i class="fas fa-times"></i></button>
        </div>

        <div class="marc-edit-field">
          <input type="text" class="marc-edit-tag" value="264">
          <input type="text" class="marc-edit-input" value="1#$aNew York :$bHarperCollins,$c1993.">
          <button class="marc-edit-remove"><i class="fas fa-times"></i></button>
        </div>

        <div class="marc-edit-field">
          <input type="text" class="marc-edit-tag" value="300">
          <input type="text" class="marc-edit-input" value="$a208 pages ;$c20 cm.">
          <button class="marc-edit-remove"><i class="fas fa-times"></i></button>
        </div>

        <div class="marc-edit-field">
          <input type="text" class="marc-edit-tag" value="520">
          <input type="text" class="marc-edit-input" value="$aA mystical story of Santiago, an Andalusian shepherd boy who yearns to travel in search of a worldly treasure.">
          <button class="marc-edit-remove"><i class="fas fa-times"></i></button>
        </div>
      </div>

      <div style="margin-top: 20px; display: flex; gap: 10px; justify-content: flex-end;">
        <button class="ghost" id="add-marc-field-btn"><i class="fas fa-plus"></i> Add Field</button>
        <button class="primary" id="save-marc-edit-btn">Save Changes</button>
      </div>
    </div>
  </div>

  <!-- Label Preview Modal -->
  <div class="modal" id="label-preview-modal">
    <div class="modal-content">
      <div class="modal-header">
        <h3>Label Preview</h3>
        <button class="modal-close" data-modal="label-preview-modal">&times;</button>
      </div>

      <div class="form-group">
        <label for="label-template">Label Template</label>
        <select id="label-template">
          <option value="standard">Standard Label</option>
          <option value="barcode">Barcode Focus</option>
          <option value="spine">Spine Label</option>
        </select>
      </div>

      <div class="label-preview-container">
        <div class="label-preview">
          <div class="label-title">THE ALCHEMIST</div>
          <div class="label-callnumber">FIC COE</div>
          <div>NLA1234567</div>
        </div>

        <div class="label-preview">
          <div class="label-title">THE ALCHEMIST</div>
          <div class="label-callnumber">FIC COE</div>
          <div>NLA1234568</div>
        </div>

        <div class="label-preview">
          <div class="label-title">THE ALCHEMIST</div>
          <div class="label-callnumber">FIC COE</div>
          <div>NLA1234569</div>
        </div>
      </div>

      <div style="margin-top: 20px; display: flex; gap: 10px; justify-content: flex-end;">
        <button class="ghost" id="print-labels-btn"><i class="fas fa-print"></i> Print Labels</button>
        <button class="primary" id="close-label-preview-btn">Close</button>
      </div>
    </div>
  </div>

  <!-- Update Items Modal -->
  <div class="modal" id="update-items-modal">
    <div class="modal-content">
      <div class="modal-header">
        <h3>Update Items</h3>
        <button class="modal-close" data-modal="update-items-modal">&times;</button>
      </div>

      <div class="form-group">
        <label for="update-field">Field to Update</label>
        <select id="update-field">
          <option value="location">Location</option>
          <option value="collection">Collection</option>
          <option value="status">Status</option>
          <option value="notes">Notes</option>
        </select>
      </div>

      <div class="form-group">
        <label for="update-value">New Value</label>
        <input type="text" id="update-value" placeholder="Enter new value">
      </div>

      <div class="form-group">
        <label>Items to Update</label>
        <div class="update-items-grid">
          <div>
            <input type="checkbox" id="item1" checked>
            <label for="item1">NLA1234567</label>
          </div>
          <div>
            <input type="checkbox" id="item2" checked>
            <label for="item2">NLA1234568</label>
          </div>
          <div>
            <input type="checkbox" id="item3" checked>
            <label for="item3">NLA1234569</label>
          </div>
        </div>
      </div>

      <div style="margin-top: 20px; display: flex; gap: 10px; justify-content: flex-end;">
        <button class="primary" id="apply-update-btn">Apply Update</button>
      </div>
    </div>
  </div>

  <!-- Notification -->
  <div class="koha-notification" id="notification">
    <i class="fas fa-check-circle"></i> <span id="notification-text">Operation completed successfully.</span>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // DOM elements
      const tabs = document.querySelectorAll('.tab');
      const tabContents = document.querySelectorAll('.card');
      const themeToggle = document.getElementById('themeToggle');
      const notification = document.getElementById('notification');
      const notificationText = document.getElementById('notification-text');

      // Modal elements
      const modals = document.querySelectorAll('.modal');
      const modalCloseButtons = document.querySelectorAll('.modal-close');

      // Tab functionality
      tabs.forEach(tab => {
        tab.addEventListener('click', () => {
          // Remove active class from all tabs
          tabs.forEach(t => t.classList.remove('active'));
          // Add active class to clicked tab
          tab.classList.add('active');

          // Hide all tab contents
          tabContents.forEach(content => content.style.display = 'none');

          // Show the selected tab content
          const tabName = tab.getAttribute('data-tab');
          document.getElementById(`${tabName}-tab`).style.display = 'block';
        });
      });

      // Show notification function
      function showNotification(message, isError = false) {
        notificationText.textContent = message;
        notification.className = isError ? 'koha-notification error' : 'koha-notification';
        notification.style.display = 'block';

        // Hide notification after 5 seconds
        setTimeout(() => {
          notification.style.display = 'none';
        }, 5000);
      }

      // Modal functionality
      function openModal(modalId) {
        document.getElementById(modalId).style.display = 'flex';
      }

      function closeModal(modalId) {
        document.getElementById(modalId).style.display = 'none';
      }

      modalCloseButtons.forEach(button => {
        button.addEventListener('click', () => {
          const modalId = button.getAttribute('data-modal');
          closeModal(modalId);
        });
      });

      // Close modal when clicking outside
      window.addEventListener('click', (e) => {
        modals.forEach(modal => {
          if (e.target === modal) {
            modal.style.display = 'none';
          }
        });
      });

      // Record action buttons
      document.getElementById('edit-record-btn').addEventListener('click', () => {
        openModal('edit-record-modal');
      });

      document.getElementById('add-item-btn').addEventListener('click', () => {
        openModal('add-item-modal');
      });

      document.getElementById('replace-record-btn').addEventListener('click', () => {
        openModal('replace-record-modal');
      });

      document.getElementById('archive-record-btn').addEventListener('click', () => {
        if (confirm('Are you sure you want to archive this bibliographic record? Archived records can be restored later.')) {
          showNotification('Bibliographic record archived successfully.');
        }
      });

      // Quick links buttons
      document.getElementById('marc-view-btn').addEventListener('click', () => {
        openModal('marc-view-modal');
      });

      document.getElementById('marc-edit-btn').addEventListener('click', () => {
        openModal('marc-edit-modal');
      });

      document.getElementById('label-preview-btn').addEventListener('click', () => {
        openModal('label-preview-modal');
      });

      document.getElementById('update-items-btn').addEventListener('click', () => {
        openModal('update-items-modal');
      });

      // Replace Record modal functionality
      const replaceMethods = document.querySelectorAll('.replace-method');
      const replaceMethodContents = document.querySelectorAll('.replace-method-content');

      replaceMethods.forEach(method => {
        method.addEventListener('click', () => {
          // Remove active class from all methods
          replaceMethods.forEach(m => m.classList.remove('active'));
          // Add active class to clicked method
          method.classList.add('active');

          // Hide all method contents
          replaceMethodContents.forEach(content => content.style.display = 'none');

          // Show the selected method content
          const methodName = method.getAttribute('data-method');
          document.getElementById(`${methodName}-method`).style.display = 'block';
        });
      });

      // File upload functionality
      const marcFileUpload = document.getElementById('marc-file-upload');
      const marcFileInput = document.getElementById('marc-file-input');

      marcFileUpload.addEventListener('click', () => {
        marcFileInput.click();
      });

      marcFileInput.addEventListener('change', (e) => {
        if (e.target.files.length > 0) {
          const fileName = e.target.files[0].name;
          marcFileUpload.innerHTML = `
            <i class="fas fa-file"></i>
            <div>${fileName}</div>
            <div style="font-size: 12px; margin-top: 5px;">Click to change file</div>
          `;
        }
      });

      // Z39.50 search functionality
      document.getElementById('z3950-search-btn').addEventListener('click', () => {
        const searchTerm = document.getElementById('z3950-search').value;
        if (searchTerm) {
          document.getElementById('z3950-results').style.display = 'block';
          showNotification(`Searching Z39.50 for: ${searchTerm}`);
        } else {
          showNotification('Please enter a search term', true);
        }
      });

      // Preview and confirm replace functionality
      document.getElementById('preview-replace-btn').addEventListener('click', () => {
        showNotification('Preview functionality would be implemented here.');
      });

      document.getElementById('confirm-replace-btn').addEventListener('click', () => {
        const activeMethod = document.querySelector('.replace-method.active').getAttribute('data-method');
        closeModal('replace-record-modal');
        showNotification(`Record replaced successfully using ${activeMethod.toUpperCase()} method.`);
      });

      // MARC View modal buttons
      document.getElementById('export-marc-btn').addEventListener('click', () => {
        showNotification('MARC record exported successfully.');
      });

      document.getElementById('close-marc-view-btn').addEventListener('click', () => {
        closeModal('marc-view-modal');
      });

      // MARC Edit modal functionality
      document.getElementById('add-marc-field-btn').addEventListener('click', () => {
        const newField = document.createElement('div');
        newField.className = 'marc-edit-field';
        newField.innerHTML = `
          <input type="text" class="marc-edit-tag" placeholder="Tag">
          <input type="text" class="marc-edit-input" placeholder="Value">
          <button class="marc-edit-remove"><i class="fas fa-times"></i></button>
        `;
        document.getElementById('marc-edit-fields').appendChild(newField);

        // Add event listener to the new remove button
        newField.querySelector('.marc-edit-remove').addEventListener('click', function() {
          this.parentElement.remove();
        });
      });

      // Add event listeners to existing remove buttons
      document.querySelectorAll('.marc-edit-remove').forEach(button => {
        button.addEventListener('click', function() {
          this.parentElement.remove();
        });
      });

      document.getElementById('save-marc-edit-btn').addEventListener('click', () => {
        closeModal('marc-edit-modal');
        showNotification('MARC record updated successfully.');
      });

      // Label Preview modal buttons
      document.getElementById('print-labels-btn').addEventListener('click', () => {
        showNotification('Labels sent to printer successfully.');
      });

      document.getElementById('close-label-preview-btn').addEventListener('click', () => {
        closeModal('label-preview-modal');
      });

      // Update Items modal buttons
      document.getElementById('apply-update-btn').addEventListener('click', () => {
        const updateField = document.getElementById('update-field').value;
        const updateValue = document.getElementById('update-value').value;

        if (!updateValue) {
          showNotification('Please enter a value for the update.', true);
          return;
        }

        closeModal('update-items-modal');
        showNotification(`Items updated: ${updateField} set to "${updateValue}"`);

        // Reset form
        document.getElementById('update-value').value = '';
      });

      // Item action buttons
      document.querySelectorAll('.edit-item-btn').forEach(button => {
        button.addEventListener('click', () => {
          const barcode = button.getAttribute('data-barcode');
          showNotification(`Edit item interface for barcode ${barcode} would open here.`);
        });
      });

      document.querySelectorAll('.delete-item-btn').forEach(button => {
        button.addEventListener('click', () => {
          const barcode = button.getAttribute('data-barcode');
          if (confirm(`Are you sure you want to delete item with barcode ${barcode}?`)) {
            showNotification(`Item ${barcode} deleted successfully.`);
          }
        });
      });

      // Circulation action buttons
      document.querySelectorAll('.renew-btn').forEach(button => {
        button.addEventListener('click', () => {
          const barcode = button.getAttribute('data-barcode');
          showNotification(`Item ${barcode} renewed successfully. New due date: 2023-11-15`);
        });
      });

      document.querySelectorAll('.cancel-hold-btn').forEach(button => {
        button.addEventListener('click', () => {
          const patronId = button.getAttribute('data-patron');
          if (confirm(`Are you sure you want to cancel the hold for patron ${patronId}?`)) {
            showNotification(`Hold for patron ${patronId} cancelled successfully.`);
          }
        });
      });

      // Modal form submission
      document.getElementById('save-record-btn').addEventListener('click', () => {
        closeModal('edit-record-modal');
        showNotification('Bibliographic record updated successfully.');
      });

      document.getElementById('save-item-btn').addEventListener('click', () => {
        const barcode = document.getElementById('item-barcode').value;
        if (!barcode) {
          showNotification('Barcode is required', true);
          return;
        }

        closeModal('add-item-modal');
        showNotification(`Item ${barcode} added successfully.`);

        // Reset form
        document.getElementById('item-barcode').value = '';
        document.getElementById('item-callnumber').value = '';
        document.getElementById('item-location').value = '';
      });

      // Theme toggle functionality
      // Check for saved theme preference or respect OS preference
      const savedTheme = localStorage.getItem('theme');
      const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

      if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
        document.documentElement.classList.remove('day-mode');
        themeToggle.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M9.37 5.51A7.35 7.35 0 0 0 9.1 7.5c0 4.08 3.32 7.4 7.4 7.4.68 0 1.35-.09 1.99-.27A7.014 7.014 0 0 1 12 19c-3.86 0-7-3.14-7-7 0-2.93 1.81-5.45 4.37-6.49z"/></svg>';
      } else {
        document.documentElement.classList.add('day-mode');
        themeToggle.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 18c-3.31 0-6-2.69-6-6s2.69-6 6-6 6 2.69 6 6-2.69 6-6 6zm0-10c-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4-1.79-4-4-4zm0 6c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm-1-9h2v2h-2zm0 14h2v2h-2zm-8-8h2v2H3zm14 0h2v2h-2zm-10.5 5.5l1.41-1.41 1.41 1.41-1.41 1.41zm-3-11.09l1.41 1.41-1.41 1.41-1.41-1.41zm0 14.09l1.41-1.41 1.41 1.41-1.41 1.41zm11.09-13.59l1.41 1.41-1.41 1.41-1.41-1.41z"/></svg>';
      }

      themeToggle.addEventListener('click', () => {
        document.documentElement.classList.toggle('day-mode');

        // Update the toggle button icon
        const isDayMode = document.documentElement.classList.contains('day-mode');
        themeToggle.innerHTML = isDayMode ?
          '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M9.37 5.51A7.35 7.35 0 0 0 9.1 7.5c0 4.08 3.32 7.4 7.4 7.4.68 0 1.35-.09 1.99-.27A7.014 7.014 0 0 1 12 19c-3.86 0-7-3.14-7-7 0-2.93 1.81-5.45 4.37-6.49z"/></svg>' :
          '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 18c-3.31 0-极-2.69-6-6s2.69-6 6-6 6 2.69 6 6-2.69 6-6 6zm0-10c-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4-1.79-4-极-4zm0 6c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm-1-9h2v2h-2zm0 14h2v2h-2zm-8-8h2v2H3zm14 0h2v2h-2zm-10.5 5.5l1.41-1.41 1.41 1.41-1.41 1.41zm-3-11.09l1.41 1.41-1.41 1.41-1.41-1.41zm0 14.09l1.41-1.41 1.41 1.41-1.41 1.41zm11.09-13.59l1.41 1.41-1.41 1.41-1.41-极.41z"/></svg>';

        // Save theme preference
        localStorage.setItem('theme', isDayMode ? 'light' : 'dark');
      });
    });
  </script>
</body>
</html>
