<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>L.I.B.R.A</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/SearchRes.css') }}">
  <style>

  </style>
</head>
<body>
  <div class="page">

    <!-- TOPBAR -->
    <header class="topbar">
      <div class="logo"><i class="fas fa-book-reader"></i><div><strong>L.I.B.R.A 360</strong><div class="muted">Catalog search</div></div></div>

      <div class="search-inline" style="min-width:320px">
        <input id="quickSearch" class="search-input" placeholder="Search the catalog (title, author, keyword)...">
        <button id="searchBtn" class="btn primary"><i class="fas fa-search"></i> Search</button>
        <button id="advancedBtn" class="advanced-toggle" title="Advanced Search"><i class="fas fa-sliders-h"></i> Advanced</button>
      </div>

      <div style="display:flex;gap:8px;align-items:center">
        <button id="openFilters" class="btn ghost filters-toggle" title="Show filters"><i class="fas fa-filter"></i></button>
      </div>
    </header>

    <!-- ADVANCED DROPDOWN PANEL -->
    <div id="advancedPanel" class="advanced-panel" role="region" aria-hidden="true" aria-label="Advanced search panel">
      <form id="advancedForm" onsubmit="return false;">
        <div class="grid">
          <div>
            <label>Keywords</label>
            <input type="text" id="adv_keywords" placeholder="Keywords">

            <label style="margin-top:10px">Title</label>
            <input type="text" id="adv_title" placeholder="Title">

            <label style="margin-top:10px">Author</label>
            <input type="text" id="adv_author" placeholder="Author">

            <label style="margin-top:10px">Subject</label>
            <input type="text" id="adv_subject" placeholder="Subject terms">
          </div>

          <div>
            <label>ISBN / ISSN</label>
            <input type="text" id="adv_isbn" placeholder="ISBN or ISSN">

            <label style="margin-top:10px">Series</label>
            <input type="text" id="adv_series" placeholder="Series">

            <label style="margin-top:10px">Call number</label>
            <input type="text" id="adv_callnumber" placeholder="Call number">

            <label style="margin-top:10px">Publisher</label>
            <input type="text" id="adv_publisher" placeholder="Publisher">
          </div>

          <div>
            <label>Publication Year From / To</label>
            <div class="advanced-row">
              <input type="number" id="adv_year_from" placeholder="From" min="1000" max="2100" class="small">
              <input type="number" id="adv_year_to" placeholder="To" min="1000" max="2100" class="small">
            </div>

            <label style="margin-top:10px">Location</label>
            <select id="adv_location">
              <option value="">Any location</option>
              <option value="reference">Reference Section</option>
              <option value="circulation">Circulation Collection</option>
              <option value="children">Children's Section</option>
              <option value="periodicals">Periodicals Section</option>
              <option value="thesis">Thesis Section</option>
            </select>

            <label style="margin-top:10px">Item Type / Format</label>
            <select id="adv_format">
              <option value="">Any</option>
              <option value="books">Book</option>
              <option value="ebooks">eBook</option>
              <option value="audiobooks">Audiobook</option>
              <option value="dvd">DVD</option>
              <option value="thesis">Thesis</option>
            </select>
          </div>

          <div>
            <label>Language</label>
            <select id="adv_language">
              <option value="">Any</option>
              <option value="english">English</option>
              <option value="filipino">Filipino</option>
              <option value="spanish">Spanish</option>
              <option value="chinese">Chinese</option>
            </select>

            <label style="margin-top:10px">Availability</label>
            <div style="display:flex;gap:8px;margin-top:6px">
              <label style="font-weight:normal"><input type="checkbox" id="adv_available"> Available</label>
              <label style="font-weight:normal"><input type="checkbox" id="adv_new"> New arrivals</label>
            </div>

            <label style="margin-top:10px">Genre (select multiple)</label>
            <div id="adv_genre_box" style="display:flex;flex-wrap:wrap;gap:8px;margin-top:6px"></div>
          </div>
        </div>

        <div class="apply-adv">
          <button id="advReset" class="btn ghost" type="button"><i class="fas fa-redo"></i> Reset Advanced</button>
          <button id="advApply" class="btn primary" type="button"><i class="fas fa-check"></i> Apply Advanced</button>
        </div>
      </form>
    </div>

    <!-- MAIN LAYOUT: SIDEBAR + RESULTS -->
    <div class="container">
      <div class="layout">
        <!-- SIDEBAR -->
        <aside class="filters-sidebar card" id="filtersSidebar" aria-label="Filters">
          <h4 style="margin-top:0">Refine Results</h4>

          <div class="filter-group">
            <div class="filter-title"><span>Format</span><button class="btn ghost" data-reset="format">Reset</button></div>
            <div class="filter-options">
              <label><input type="checkbox" name="format" value="books"> Books</label>
              <label><input type="checkbox" name="format" value="ebooks"> eBooks</label>
              <label><input type="checkbox" name="format" value="audiobooks"> Audiobooks</label>
              <label><input type="checkbox" name="format" value="videos"> Videos</label>
            </div>
          </div>

          <div class="filter-group">
            <div class="filter-title"><span>Availability</span><button class="btn ghost" data-reset="availability">Reset</button></div>
            <div class="filter-options">
              <label><input type="checkbox" name="availability" value="available"> Available Now</label>
              <label><input type="checkbox" name="availability" value="checked-out"> Checked Out</label>
            </div>
          </div>

          <div class="filter-group">
            <div class="filter-title"><span>Publication Year</span><button class="btn ghost" data-reset="year">Reset</button></div>
            <div class="filter-options">
              <label><input type="checkbox" name="year" value="2020s"> 2020s</label>
              <label><input type="checkbox" name="year" value="2010s"> 2010s</label>
              <label><input type="checkbox" name="year" value="2000s"> 2000s</label>
              <label><input type="checkbox" name="year" value="1990s"> 1990s</label>
              <label><input type="checkbox" name="year" value="1980s"> 1980s</label>
            </div>
          </div>

          <div class="filter-group">
            <div class="filter-title"><span>Language</span><button class="btn ghost" data-reset="language">Reset</button></div>
            <div class="filter-options">
              <label><input type="checkbox" name="language" value="english"> English</label>
              <label><input type="checkbox" name="language" value="portuguese"> Portuguese</label>
              <label><input type="checkbox" name="language" value="spanish"> Spanish</label>
              <label><input type="checkbox" name="language" value="french"> French</label>
            </div>
          </div>

          <div class="filter-group">
            <div class="filter-title"><span>Genre</span><button class="btn ghost" data-reset="genre">Reset</button></div>
            <div class="filter-options" id="sidebar_genres">
              <!-- genre options inserted by JS -->
            </div>
          </div>

          <div style="margin-top:12px">
            <button id="applySidebarFilters" class="btn primary" style="width:100%"><i class="fas fa-check"></i> Apply Filters</button>
          </div>
        </aside>

        <!-- RESULTS -->
        <main>
          <div class="card">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px">
              <div id="resultsCount">1-10 of 24 results</div>
              <div class="row">
                <span class="muted">Sort by</span>
                <select id="sortSelect" style="margin-left:8px;background:transparent;border:1px solid rgba(255,255,255,0.04);padding:6px;border-radius:6px;color:var(--text-primary)">
                  <option value="relevance">Relevance</option>
                  <option value="date-newest">Date (Newest)</option>
                  <option value="date-oldest">Date (Oldest)</option>
                  <option value="title-az">Title (A-Z)</option>
                  <option value="title-za">Title (Z-A)</option>
                </select>
              </div>
            </div>

            <div id="loadingIndicator" style="display:none;margin-bottom:12px"><i class="fas fa-spinner fa-spin"></i> Loading...</div>
            <div id="resultsList" aria-live="polite"></div>
            <div id="pagination" class="pagination"></div>
          </div>
        </main>
      </div>
    </div>

    <div class="toast" id="toast"></div>
    <button class="theme-toggle" id="themeToggle" title="Toggle light/dark" aria-label="Toggle theme"></button>
  </div>

  <script>
    /********** Dummy dataset (24 books) **********/
    const books = [
      { id:1, title:"1984", author:"Orwell, George", year:1949, language:"English", genre:"Dystopian", cover:"https://covers.openlibrary.org/b/isbn/9780451524935-M.jpg", description:"A dystopian novel about totalitarianism.", available:true, format:"books", decade:"1940s", location:"reference", publisher:"Secker & Warburg", callnumber:"PR6029.R8" },
      { id:2, title:"The Hobbit", author:"Tolkien, J.R.R.", year:1937, language:"English", genre:"Fantasy", cover:"https://covers.openlibrary.org/b/isbn/9780547928227-M.jpg", description:"Bilbo Baggins' unexpected journey.", available:true, format:"books", decade:"1930s", location:"circulation", publisher:"Allen & Unwin", callnumber:"PR6039.O32" },
      { id:3, title:"Sapiens: A Brief History of Humankind", author:"Harari, Yuval Noah", year:2011, language:"English", genre:"Non-Fiction", cover:"https://covers.openlibrary.org/b/isbn/9780062316097-M.jpg", description:"A sweeping history of humankind.", available:false, format:"ebooks", decade:"2010s", location:"circulation", publisher:"Harvill Secker", callnumber:"CB22" },
      { id:4, title:"The Girl with the Dragon Tattoo", author:"Larsson, Stieg", year:2005, language:"English", genre:"Mystery", cover:"https://covers.openlibrary.org/b/isbn/9780307454546-M.jpg", description:"A murder mystery with investigative journalism.", available:true, format:"books", decade:"2000s", location:"circulation", publisher:"Norstedts Förlag", callnumber:"PT9876.8.A8" },
      { id:5, title:"Dune", author:"Herbert, Frank", year:1965, language:"English", genre:"Sci-Fi", cover:"https://covers.openlibrary.org/b/isbn/9780441013593-M.jpg", description:"A science fiction epic set on Arrakis.", available:true, format:"audiobooks", decade:"1960s", location:"circulation", publisher:"Chilton Books", callnumber:"PS3558.E63" },
      { id:6, title:"Becoming", author:"Obama, Michelle", year:2018, language:"English", genre:"Biography", cover:"https://covers.openlibrary.org/b/isbn/9781524763138-M.jpg", description:"Memoir of Michelle Obama.", available:false, format:"books", decade:"2010s", location:"circulation", publisher:"Crown", callnumber:"PS3565.B735" },
      { id:7, title:"The Silent Patient", author:"Alex Michaelides", year:2019, language:"English", genre:"Thriller", cover:"https://covers.openlibrary.org/b/isbn/9781250301703-M.jpg", description:"A psychological thriller about a silent patient.", available:true, format:"ebooks", decade:"2010s", location:"circulation", publisher:"Celadon Books", callnumber:"PR6113.I33" },
      { id:8, title:"Norwegian Wood", author:"Murakami, Haruki", year:1987, language:"English", genre:"Fiction", cover:"https://covers.openlibrary.org/b/isbn/9780375704024-M.jpg", description:"A nostalgic story of loss and sexuality.", available:true, format:"books", decade:"1980s", location:"circulation", publisher:"Kodansha", callnumber:"PL856.U673" },
      { id:9, title:"The Martian", author:"Weir, Andy", year:2011, language:"English", genre:"Sci-Fi", cover:"https://covers.openlibrary.org/b/isbn/9780804139021-M.jpg", description:"An astronaut stranded on Mars fights to survive.", available:false, format:"ebooks", decade:"2010s", location:"circulation", publisher:"Crown", callnumber:"PS3623.E375" },
      { id:10, title:"Educated", author:"Westover, Tara", year:2018, language:"English", genre:"Memoir", cover:"https://covers.openlibrary.org/b/isbn/9780399590504-M.jpg", description:"A memoir about a woman who grew up in isolation and pursued education.", available:true, format:"books", decade:"2010s", location:"circulation", publisher:"Random House", callnumber:"LC3344.W47" },

      { id:11, title:"The Name of the Rose", author:"Eco, Umberto", year:1980, language:"English", genre:"Historical Mystery", cover:"https://covers.openlibrary.org/b/isbn/9780156001311-M.jpg", description:"A medieval murder mystery.", available:true, format:"books", decade:"1980s", location:"reference", publisher:"Bompiani", callnumber:"PQ4865.C6" },
      { id:12, title:"The Road", author:"Cormac McCarthy", year:2006, language:"English", genre:"Post-Apocalyptic", cover:"https://covers.openlibrary.org/b/isbn/9780307387899-M.jpg", description:"A father and son in a bleak post-apocalyptic world.", available:false, format:"audiobooks", decade:"2000s", location:"circulation", publisher:"Alfred A. Knopf", callnumber:"PS3563.C366" },
      { id:13, title:"Brief Answers to the Big Questions", author:"Hawking, Stephen", year:2018, language:"English", genre:"Science", cover:"https://covers.openlibrary.org/b/isbn/9781984819192-M.jpg", description:"Hawking's final thoughts on key questions.", available:true, format:"ebooks", decade:"2010s", location:"circulation", publisher:"Bantam", callnumber:"QB44.2" },
      { id:14, title:"The Alchemist", author:"Coelho, Paulo", year:1988, language:"English", genre:"Fiction", cover:"https://covers.openlibrary.org/b/isbn/9780061122415-M.jpg", description:"A shepherd's journey to find treasure.", available:true, format:"books", decade:"1980s", location:"circulation", publisher:"HarperCollins", callnumber:"PQ9698.21" },
      { id:15, title:"Gone Girl", author:"Flynn, Gillian", year:2012, language:"English", genre:"Thriller", cover:"https://covers.openlibrary.org/b/isbn/9780307588371-M.jpg", description:"A thriller about a missing wife and media frenzy.", available:false, format:"books", decade:"2010s", location:"circulation", publisher:"Crown", callnumber:"PS3606.L96" },
      { id:16, title:"Frankenstein", author:"Shelley, Mary", year:1818, language:"English", genre:"Classic", cover:"https://covers.openlibrary.org/b/isbn/9780486282114-M.jpg", description:"A scientist creates a living being.", available:true, format:"ebooks", decade:"1810s", location:"reference", publisher:"Lackington, Hughes, Harding", callnumber:"PR5398" },
      { id:17, title:"The Power of Habit", author:"Duhigg, Charles", year:2012, language:"English", genre:"Business", cover:"https://covers.openlibrary.org/b/isbn/9780812981605-M.jpg", description:"How habits shape individuals and companies.", available:true, format:"books", decade:"2010s", location:"circulation", publisher:"Random House", callnumber:"BF335.P83" },
      { id:18, title:"The Da Vinci Code", author:"Brown, Dan", year:2003, language:"English", genre:"Mystery", cover:"https://covers.openlibrary.org/b/isbn/9780307474278-M.jpg", description:"A symbologist uncovers secret history.", available:true, format:"books", decade:"2000s", location:"circulation", publisher:"Doubleday", callnumber:"PS3552.R685" },
      { id:19, title:"Pride and Prejudice", author:"Austen, Jane", year:1813, language:"English", genre:"Romance", cover:"https://covers.openlibrary.org/b/isbn/9780141439518-M.jpg", description:"Classic novel about manners and marriage.", available:false, format:"ebooks", decade:"1810s", location:"reference", publisher:"T. Egerton", callnumber:"PR4034" },
      { id:20, title:"The Catcher in the Rye", author:"Salinger, J.D.", year:1951, language:"English", genre:"Classic", cover:"https://covers.openlibrary.org/b/isbn/9780316769488-M.jpg", description:"Holden Caulfield's story of alienation.", available:true, format:"books", decade:"1950s", location:"circulation", publisher:"Little, Brown and Company", callnumber:"PS3537.A426" },

      { id:21, title:"The Silent Corner", author:"Dean Koontz", year:2017, language:"English", genre:"Thriller", cover:"https://covers.openlibrary.org/b/isbn/9780399589037-M.jpg", description:"A rogue FBI agent uncovers a conspiracy.", available:true, format:"ebooks", decade:"2010s", location:"circulation", publisher:"Bantam", callnumber:"PS3561.O55" },
      { id:22, title:"The Immortal Life of Henrietta Lacks", author:"Skloot, Rebecca", year:2010, language:"English", genre:"Biography", cover:"https://covers.openlibrary.org/b/isbn/9781400052189-M.jpg", description:"The story behind the HeLa cell line.", available:false, format:"books", decade:"2010s", location:"circulation", publisher:"Crown", callnumber:"QH585.5" },
      { id:23, title:"The Wind-Up Bird Chronicle", author:"Murakami, Haruki", year:1994, language:"English", genre:"Literary Fiction", cover:"https://covers.openlibrary.org/b/isbn/9780679775430-M.jpg", description:"A surreal novel of Japanese life and memory.", available:true, format:"books", decade:"1990s", location:"circulation", publisher:"Kodansha", callnumber:"PL856.U673" },
      { id:24, title:"The Subtle Art of Not Giving a F*ck", author:"Manson, Mark", year:2016, language:"English", genre:"Self-Help", cover:"https://covers.openlibrary.org/b/isbn/9780062457714-M.jpg", description:"A counterintuitive approach to living a better life.", available:true, format:"ebooks", decade:"2010s", location:"circulation", publisher:"Harper", callnumber:"BF637.S3" }
    ];

    /********** App state & DOM refs **********/
    const quickSearch = document.getElementById('quickSearch');
    const searchBtn = document.getElementById('searchBtn');
    const advancedBtn = document.getElementById('advancedBtn');
    const advancedPanel = document.getElementById('advancedPanel');
    const advApply = document.getElementById('advApply');
    const advReset = document.getElementById('advReset');
    const advGenreBox = document.getElementById('adv_genre_box');
    const sidebarGenres = document.getElementById('sidebar_genres');
    const filtersSidebar = document.getElementById('filtersSidebar');
    const openFilters = document.getElementById('openFilters');
    const applySidebarFilters = document.getElementById('applySidebarFilters');
    const resultsList = document.getElementById('resultsList');
    const resultsCount = document.getElementById('resultsCount');
    const loadingIndicator = document.getElementById('loadingIndicator');
    const toast = document.getElementById('toast');
    const sortSelect = document.getElementById('sortSelect');
    const pagination = document.getElementById('pagination');
    const themeToggle = document.getElementById('themeToggle');

    // advanced inputs refs
    const adv_inputs = {
      keywords: document.getElementById('adv_keywords'),
      title: document.getElementById('adv_title'),
      author: document.getElementById('adv_author'),
      subject: document.getElementById('adv_subject'),
      isbn: document.getElementById('adv_isbn'),
      series: document.getElementById('adv_series'),
      callnumber: document.getElementById('adv_callnumber'),
      publisher: document.getElementById('adv_publisher'),
      year_from: document.getElementById('adv_year_from'),
      year_to: document.getElementById('adv_year_to'),
      location: document.getElementById('adv_location'),
      format: document.getElementById('adv_format'),
      language: document.getElementById('adv_language'),
      available: document.getElementById('adv_available'),
      new: document.getElementById('adv_new')
    };

    // Pagination & filtered data
    let currentPage = 1;
    const resultsPerPage = 8;
    let filteredBooks = [...books];

    // Active filters (sidebar + advanced combined)
    let activeFilters = {
      format: [],
      availability: [],
      year: [],
      language: [],
      genre: []
    };

    // derive unique genres for UI
    const allGenres = Array.from(new Set(books.map(b => b.genre))).sort();

    // populate advanced genre checkboxes + sidebar genres
    allGenres.forEach(g=>{
      const val = g;
      // advanced
      const advLabel = document.createElement('label');
      advLabel.style.fontWeight='normal';
      advLabel.innerHTML = `<input type="checkbox" name="adv_genre" value="${escapeHtml(val)}"> ${escapeHtml(val)}`;
      advGenreBox.appendChild(advLabel);
      // sidebar
      const sideLabel = document.createElement('label');
      sideLabel.style.fontWeight='normal';
      sideLabel.innerHTML = `<input type="checkbox" name="genre" value="${escapeHtml(val)}"> ${escapeHtml(val)}`;
      sidebarGenres.appendChild(sideLabel);
    });

    // Utility: toast / loading
    let toastTimer=null;
    function showToast(msg, ms=2000){ toast.textContent=msg; toast.classList.add('show'); if(toastTimer) clearTimeout(toastTimer); toastTimer=setTimeout(()=>toast.classList.remove('show'),ms); }
    function showLoading(){ loadingIndicator.style.display='block'; resultsList.style.opacity='0.5'; }
    function hideLoading(){ loadingIndicator.style.display='none'; resultsList.style.opacity='1'; }

    // Gather sidebar filters
    function gatherSidebarFilters(){
      const f = { format:[], availability:[], year:[], language:[], genre:[] };
      document.querySelectorAll('input[name="format"]:checked').forEach(cb=>f.format.push(cb.value));
      document.querySelectorAll('input[name="availability"]:checked').forEach(cb=>f.availability.push(cb.value));
      document.querySelectorAll('input[name="year"]:checked').forEach(cb=>f.year.push(cb.value));
      document.querySelectorAll('input[name="language"]:checked').forEach(cb=>f.language.push(cb.value));
      document.querySelectorAll('input[name="genre"]:checked').forEach(cb=>f.genre.push(cb.value));
      return f;
    }

    // Gather advanced filters
    function gatherAdvancedFilters(){
      const f = {};
      f.keywords = adv_inputs.keywords.value.trim().toLowerCase();
      f.title = adv_inputs.title.value.trim().toLowerCase();
      f.author = adv_inputs.author.value.trim().toLowerCase();
      f.subject = adv_inputs.subject.value.trim().toLowerCase();
      f.isbn = adv_inputs.isbn.value.trim().toLowerCase();
      f.series = adv_inputs.series.value.trim().toLowerCase();
      f.callnumber = adv_inputs.callnumber.value.trim().toLowerCase();
      f.publisher = adv_inputs.publisher.value.trim().toLowerCase();
      f.year_from = adv_inputs.year_from.value ? Number(adv_inputs.year_from.value) : null;
      f.year_to = adv_inputs.year_to.value ? Number(adv_inputs.year_to.value) : null;
      f.location = adv_inputs.location.value;
      f.format = adv_inputs.format.value;
      f.language = adv_inputs.language.value;
      f.available = adv_inputs.available.checked;
      f.new = adv_inputs.new.checked;
      f.genres = Array.from(document.querySelectorAll('input[name="adv_genre"]:checked')).map(cb=>cb.value);
      return f;
    }

    // Core: apply quick search, sidebar filters, advanced filters -> produce filteredBooks
    function applyAllFilters({searchTerm=null, fromAdvanced=false} = {}){
      let set = [...books];

      // quick search term overrides or complements keywords? We'll consider both:
      const quick = (searchTerm !== null ? searchTerm : quickSearch.value).trim().toLowerCase();

      // apply quick search if present: match title/author/description
      if(quick){
        set = set.filter(b => (b.title + ' ' + b.author + ' ' + b.description + ' ' + b.publisher + ' ' + b.callnumber).toLowerCase().includes(quick));
      }

      // apply sidebar filters
      const sb = gatherSidebarFilters();
      if(sb.format.length) set = set.filter(b => sb.format.includes(b.format));
      if(sb.availability.length){
        const hasAvailable = sb.availability.includes('available');
        const hasChecked = sb.availability.includes('checked-out');
        if(hasAvailable && !hasChecked) set = set.filter(b => b.available);
        else if(!hasAvailable && hasChecked) set = set.filter(b => !b.available);
      }
      if(sb.year.length) set = set.filter(b => sb.year.includes(b.decade));
      if(sb.language.length) set = set.filter(b => sb.language.includes(b.language.toLowerCase()));
      if(sb.genre.length) set = set.filter(b => sb.genre.includes(b.genre));

      // apply advanced filters if any fields set
      const adv = gatherAdvancedFilters();

      // keywords from advanced, if present, AND with quick search (both must match)
      if(adv.keywords){
        set = set.filter(b => (b.title + ' ' + b.author + ' ' + b.description + ' ' + b.publisher).toLowerCase().includes(adv.keywords));
      }

      if(adv.title) set = set.filter(b => b.title.toLowerCase().includes(adv.title));
      if(adv.author) set = set.filter(b => b.author.toLowerCase().includes(adv.author));
      if(adv.subject) set = set.filter(b => (b.description + ' ' + b.genre + ' ' + b.title).toLowerCase().includes(adv.subject));
      if(adv.isbn) set = set.filter(b => (b.id && String(b.id).toLowerCase().includes(adv.isbn)) || (b.callnumber && b.callnumber.toLowerCase().includes(adv.isbn)));
      if(adv.series) set = set.filter(b => (b.series||'').toLowerCase().includes(adv.series));
      if(adv.callnumber) set = set.filter(b => (b.callnumber||'').toLowerCase().includes(adv.callnumber));
      if(adv.publisher) set = set.filter(b => (b.publisher||'').toLowerCase().includes(adv.publisher));
      if(adv.year_from) set = set.filter(b => b.year >= adv.year_from);
      if(adv.year_to) set = set.filter(b => b.year <= adv.year_to);
      if(adv.location) set = set.filter(b => (b.location||'').toLowerCase() === adv.location.toLowerCase());
      if(adv.format) set = set.filter(b => b.format === adv.format);
      if(adv.language) set = set.filter(b => b.language.toLowerCase() === adv.language.toLowerCase());
      if(adv.available) set = set.filter(b => b.available === true);
      if(adv.genres && adv.genres.length) set = set.filter(b => adv.genres.includes(b.genre));

      filteredBooks = set;
      currentPage = 1;
      applySortingAndRender();
    }

    // Sorting & rendering
    function applySortingAndRender(){
      const sort = sortSelect.value;
      const arr = filteredBooks.slice();
      switch(sort){
        case 'date-newest': arr.sort((a,b)=>b.year-a.year); break;
        case 'date-oldest': arr.sort((a,b)=>a.year-b.year); break;
        case 'title-az': arr.sort((a,b)=>a.title.localeCompare(b.title)); break;
        case 'title-za': arr.sort((a,b)=>b.title.localeCompare(a.title)); break;
        default: arr.sort((a,b)=>b.year-a.year); break;
      }
      filteredBooks = arr;
      renderResults();
      updatePagination();
    }

    function renderResults(){
      const total = filteredBooks.length;
      const totalPages = Math.max(1, Math.ceil(total / resultsPerPage));
      if(currentPage > totalPages) currentPage = totalPages;
      const start = (currentPage-1)*resultsPerPage, end = Math.min(start+resultsPerPage, total);
      const slice = filteredBooks.slice(start,end);

      resultsCount.textContent = total===0 ? '0 of 0 results' : `${start+1}-${end} of ${total} results`;

      if(slice.length === 0){
        resultsList.innerHTML = `<div class="result-item"><div style="grid-column:1/-1;text-align:center;padding:30px;color:var(--muted)"><i class="fas fa-search" style="font-size:36px;margin-bottom:8px"></i><div>No results found</div><div style="margin-top:6px;font-size:13px">Try adjusting filters or search terms</div></div></div>`;
        return;
      }

      resultsList.innerHTML = slice.map(b=>{
        return `<div class="result-item">
          <img src="${b.cover}" alt="${escapeHtml(b.title)} cover" class="result-cover">
          <div>
            <h3 style="margin:0 0 6px 0">${escapeHtml(b.title)}</h3>
            <div class="result-meta">
              <div><i class="fas fa-user"></i>&nbsp;${escapeHtml(b.author)}</div>
              <div><i class="fas fa-calendar"></i>&nbsp;${b.year}</div>
              <div><i class="fas fa-language"></i>&nbsp;${escapeHtml(b.language)}</div>
              <div><i class="fas fa-tags"></i>&nbsp;${escapeHtml(b.genre)}</div>
            </div>
            <p style="margin:8px 0;color:var(--muted)">${escapeHtml(b.description)}</p>
            <div style="display:flex;gap:8px;align-items:center">
              <div class="${b.available?'available':'checked-out'}">${b.available?'Available':'Checked Out'}</div>
              <div class="muted" style="margin-left:auto">${escapeHtml(b.format)}</div>
            </div>
          </div>
        </div>`;
      }).join('');
    }

    function updatePagination(){
      const totalPages = Math.max(1, Math.ceil(filteredBooks.length / resultsPerPage));
      let html = `<button class="btn ghost prev" ${currentPage===1?'disabled':''}>&laquo;</button>`;
      let startPage = Math.max(1, currentPage-2), endPage = Math.min(totalPages, startPage+4);
      if(endPage - startPage < 4) startPage = Math.max(1, endPage-4);
      for(let i=startPage;i<=endPage;i++){
        html += `<button class="btn ${i===currentPage?'primary':''}" data-page="${i}">${i}</button>`;
      }
      html += `<button class="btn ghost next" ${currentPage===totalPages?'disabled':''}>&raquo;</button>`;
      pagination.innerHTML = html;

      pagination.querySelectorAll('button[data-page]').forEach(btn=>{
        btn.addEventListener('click', ()=>{ currentPage = Number(btn.dataset.page); renderResults(); updatePagination(); window.scrollTo({top:0,behavior:'smooth'}); });
      });
      const prev = pagination.querySelector('.prev'); const next = pagination.querySelector('.next');
      prev && prev.addEventListener('click', ()=>{ if(currentPage>1){ currentPage--; renderResults(); updatePagination(); }});
      next && next.addEventListener('click', ()=>{ if(currentPage < totalPages){ currentPage++; renderResults(); updatePagination(); }});
    }

    // Event wiring
    searchBtn.addEventListener('click', ()=>{
      showLoading();
      setTimeout(()=>{ applyAllFilters({searchTerm: quickSearch.value}); hideLoading(); showToast(`Found ${filteredBooks.length} results`); }, 180);
    });

    quickSearch.addEventListener('keypress', e=>{ if(e.key==='Enter'){ e.preventDefault(); searchBtn.click(); } });

    advancedBtn.addEventListener('click', ()=>{
      advancedPanel.classList.toggle('open');
      advancedPanel.setAttribute('aria-hidden', !advancedPanel.classList.contains('open'));
    });

    // Apply advanced
    advApply.addEventListener('click', ()=>{
      showLoading();
      setTimeout(()=>{ applyAllFilters({searchTerm: quickSearch.value, fromAdvanced:true}); hideLoading(); showToast('Advanced search applied'); advancedPanel.classList.remove('open'); advancedPanel.setAttribute('aria-hidden','true'); }, 200);
    });

    // Reset advanced (clear only adv fields)
    advReset.addEventListener('click', ()=>{
      // clear inputs
      Object.values(adv_inputs).forEach(el=>{
        if(el.type === 'checkbox') el.checked = false;
        else el.value = '';
      });
      document.querySelectorAll('input[name="adv_genre"]').forEach(cb=>cb.checked=false);
      showLoading();
      setTimeout(()=>{ applyAllFilters({searchTerm: quickSearch.value}); hideLoading(); showToast('Advanced search reset'); }, 150);
    });

    // Sidebar apply
    applySidebarFilters.addEventListener('click', ()=>{
      activeFilters = gatherSidebarFilters();
      showLoading();
      setTimeout(()=>{ applyAllFilters({searchTerm: quickSearch.value}); hideLoading(); showToast('Filters applied'); if(window.innerWidth<=900) filtersSidebar.classList.remove('visible'); }, 160);
    });

    // Sidebar reset buttons (for groups)
    document.querySelectorAll('.filters-sidebar .btn[data-reset]').forEach(btn=>{
      btn.addEventListener('click', ()=>{
        const group = btn.getAttribute('data-reset');
        document.querySelectorAll(`input[name="${group}"]`).forEach(cb=>cb.checked=false);
        applySidebarFilters.click();
        showToast(`${group} reset`);
      });
    });

    // toggle mobile sidebar filters
    openFilters.addEventListener('click', ()=>{ filtersSidebar.classList.toggle('visible'); });

    // sort
    sortSelect.addEventListener('change', ()=>{ showLoading(); setTimeout(()=>{ applySortingAndRender(); hideLoading(); showToast('Sorted'); },120); });

    // initialize filteredBooks by applying defaults
    applyAllFilters();

    // Theme toggle: use documentElement class 'day-mode' for light mode, absence = dark
    function setThemeIcon() {
      const isDay = document.documentElement.classList.contains('day-mode');
      themeToggle.innerHTML = isDay ? '<i class="fas fa-sun" style="color:var(--accent-2)"></i>' : '<i class="fas fa-moon" style="color:var(--accent-2)"></i>';
    }

    // initialize theme from localStorage or system preference
    (function initTheme() {
      const saved = localStorage.getItem('koha_theme'); // 'light' or 'dark'
      if (saved === 'light') {
        document.documentElement.classList.add('day-mode');
      } else if (saved === 'dark') {
        document.documentElement.classList.remove('day-mode');
      } else {
        // default to system preference
        const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        if (!prefersDark) document.documentElement.classList.add('day-mode');
      }
      setThemeIcon();
    })();

    themeToggle.addEventListener('click', () => {
      const isNowDay = document.documentElement.classList.toggle('day-mode');
      localStorage.setItem('koha_theme', isNowDay ? 'light' : 'dark');
      setThemeIcon();
      // small toast for feedback
      showToast(isNowDay ? 'Day mode' : 'Night mode', 1200);
    });

    // small helper: escape HTML
    function escapeHtml(unsafe){ if(unsafe===null||unsafe===undefined) return ''; return String(unsafe).replaceAll('&','&amp;').replaceAll('<','&lt;').replaceAll('>','&gt;').replaceAll('"','&quot;').replaceAll("'",'&#039;'); }
  </script>
</body>
</html>
