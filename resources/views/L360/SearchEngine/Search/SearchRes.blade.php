<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>L.I.B.R.A</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/SearchRes.css') }}">
  <style>
    /* Additional styles for the loading indicator */
    #loadingIndicator {
      display: none;
      margin-bottom: 12px;
      padding: 10px;
      text-align: center;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 6px;
    }

    .result-item {
      display: grid;
      grid-template-columns: auto 1fr;
      gap: 16px;
      padding: 16px;
      margin-bottom: 12px;
      background: var(--card-bg);
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
      transition: transform 0.2s, box-shadow 0.2s;
    }

    .result-item:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .result-cover {
      width: 110px;
      height: 150px;
      border-radius: 8px;
      object-fit: cover;
    }

    .result-meta {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 8px;
      margin: 8px 0;
      font-size: 14px;
      color: var(--muted);
    }

    .available {
      color: #4CAF50;
      font-weight: bold;
    }

    .checked-out {
      color: #F44336;
      font-weight: bold;
    }

    .pagination {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 8px;
      margin-top: 20px;
    }

    .pagination button {
      border: none;
      padding: 8px 14px;
      border-radius: 8px;
      background: var(--btn-bg);
      color: var(--text-primary);
      cursor: pointer;
      transition: background 0.2s;
    }

    .pagination button.primary {
      background: var(--accent-1);
      color: white;
    }

    .pagination button:disabled {
      opacity: 0.5;
      cursor: not-allowed;
    }

    .pagination button:not(:disabled):hover {
      background: var(--accent-2);
      color: white;
    }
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
              <option value="archives">Archives</option>
              <option value="multimedia">Multimedia Section</option>
            </select>

            <label style="margin-top:10px">Item Type / Format</label>
            <select id="adv_format">
              <option value="">Any</option>
              <option value="books">Book</option>
              <option value="ebooks">eBook</option>
              <option value="audiobooks">Audiobook</option>
              <option value="dvd">DVD</option>
              <option value="thesis">Thesis</option>
              <option value="journal">Journal</option>
              <option value="magazine">Magazine</option>
              <option value="newspaper">Newspaper</option>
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
              <option value="japanese">Japanese</option>
              <option value="korean">Korean</option>
              <option value="french">French</option>
              <option value="german">German</option>
              <option value="russian">Russian</option>
              <option value="arabic">Arabic</option>
            </select>

            <label style="margin-top:10px">Availability</label>
            <div style="display:flex;gap:8px;margin-top:6px">
              <label style="font-weight:normal"><input type="checkbox" id="adv_available"> Available</label>
              <label style="font-weight:normal"><input type="checkbox" id="adv_new"> New arrivals</label>
              <label style="font-weight:normal"><input type="checkbox" id="adv_digital"> Digital Only</label>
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
              <label><input type="checkbox" name="format" value="journals"> Journals</label>
              <label><input type="checkbox" name="format" value="magazines"> Magazines</label>
              <label><input type="checkbox" name="format" value="newspapers"> Newspapers</label>
            </div>
          </div>

          <div class="filter-group">
            <div class="filter-title"><span>Availability</span><button class="btn ghost" data-reset="availability">Reset</button></div>
            <div class="filter-options">
              <label><input type="checkbox" name="availability" value="available"> Available Now</label>
              <label><input type="checkbox" name="availability" value="checked-out"> Checked Out</label>
              <label><input type="checkbox" name="availability" value="digital"> Digital Access</label>
              <label><input type="checkbox" name="availability" value="reserved"> On Reserve</label>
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
              <label><input type="checkbox" name="year" value="1970s"> 1970s</label>
              <label><input type="checkbox" name="year" value="1960s"> 1960s</label>
              <label><input type="checkbox" name="year" value="1950s"> 1950s</label>
            </div>
          </div>

          <div class="filter-group">
            <div class="filter-title"><span>Language</span><button class="btn ghost" data-reset="language">Reset</button></div>
            <div class="filter-options">
              <label><input type="checkbox" name="language" value="english"> English</label>
              <label><input type="checkbox" name="language" value="filipino"> Filipino</label>
              <label><input type="checkbox" name="language" value="spanish"> Spanish</label>
              <label><input type="checkbox" name="language" value="chinese"> Chinese</label>
              <label><input type="checkbox" name="language" value="japanese"> Japanese</label>
              <label><input type="checkbox" name="language" value="korean"> Korean</label>
              <label><input type="checkbox" name="language" value="french"> French</label>
              <label><input type="checkbox" name="language" value="german"> German</label>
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
              <div id="resultsCount">Loading books...</div>
              <div class="row">
                <span class="muted">Sort by</span>
                <select id="sortSelect" style="margin-left:8px;background:transparent;border:1px solid rgba(255,255,255,0.04);padding:6px;border-radius:6px;color:var(--text-primary)">
                  <option value="relevance">Relevance</option>
                  <option value="date-newest">Date (Newest)</option>
                  <option value="date-oldest">Date (Oldest)</option>
                  <option value="title-az">Title (A-Z)</option>
                  <option value="title-za">Title (Z-A)</option>
                  <option value="author-az">Author (A-Z)</option>
                  <option value="author-za">Author (Z-A)</option>
                </select>
              </div>
            </div>

            <div id="loadingIndicator"><i class="fas fa-spinner fa-spin"></i> Loading books...</div>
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
  new: document.getElementById('adv_new'),
  digital: document.getElementById('adv_digital')
};

/************ GLOBAL STATE ************/
let currentPage = 1;
const resultsPerPage = 8;
let allBooks = [];
let filteredBooks = [];
let availableGenres = new Set(); // Will be populated from actual book data

/************ FETCH DATA FROM LARAVEL API ************/
async function fetchBooks() {
  try {
    showLoading();

    // Fetch ALL books
    const res = await fetch('/api/books');
    const data = await res.json();

    // Handle API response
    allBooks = data.data || data;

    console.log('Total books fetched:', allBooks.length);

    // Convert API data to match our expected format
    allBooks = allBooks.map(book => ({
      id: book.id || book._id,
      title: book.title || "Untitled",
      author: book.author || "Unknown",
      year: book.year || book.publication_year || "N/A",
      language: book.language || "N/A",
      genre: book.genre || book.category || "N/A",
      cover: getImageUrl(book.cover_image || book.cover),
      description: book.description || "No description provided.",
      available: book.availability === 'available' || book.available === true,
      format: book.format || "books",
      decade: book.year ? `${Math.floor(book.year / 10) * 10}s` : "Unknown",
      location: book.location || "circulation",
      publisher: book.publisher || "Unknown",
      callnumber: book.callnumber || book.call_number || "N/A"
    }));

    filteredBooks = [...allBooks];

    // Extract available genres from actual book data
    extractAvailableGenres();

    // Populate genre filters with available genres
    populateGenres();

    hideLoading();

    console.log('After processing - allBooks:', allBooks.length, 'filteredBooks:', filteredBooks.length);
    console.log('Available genres:', Array.from(availableGenres));

    renderResults();
    updatePagination();
  } catch (err) {
    console.error("Error fetching books:", err);
    resultsList.innerHTML = `<div style="text-align:center;color:var(--muted);padding:30px"><i class="fas fa-exclamation-triangle" style="font-size:36px;margin-bottom:8px"></i><div>Error loading books. Please try again.</div></div>`;
    hideLoading();
  }
}

// Extract genres from actual book data
function extractAvailableGenres() {
  availableGenres.clear();

  allBooks.forEach(book => {
    if (book.genre) {
      // Handle multiple genres (comma-separated, array, or single value)
      if (Array.isArray(book.genre)) {
        book.genre.forEach(genre => {
          if (genre && genre.trim()) availableGenres.add(genre.trim());
        });
      } else if (typeof book.genre === 'string' && book.genre.includes(',')) {
        // Handle comma-separated genres
        book.genre.split(',').forEach(genre => {
          if (genre && genre.trim()) availableGenres.add(genre.trim());
        });
      } else if (book.genre && book.genre.trim()) {
        // Single genre
        availableGenres.add(book.genre.trim());
      }
    }
  });

  // Sort genres alphabetically
  availableGenres = new Set([...availableGenres].sort());
}

// Function to properly convert Laravel storage paths to web URLs
function getImageUrl(coverImage) {
  if (!coverImage || coverImage === '') {
    return 'https://via.placeholder.com/120x160?text=No+Cover';
  }
  if (coverImage.startsWith('http')) {
    return coverImage;
  }
  if (coverImage.includes('storage\\app\\public\\book_covers\\') ||
      coverImage.includes('storage/app/public/book_covers/')) {
    const filename = coverImage.split(/[\\\/]/).pop();
    return `/storage/book_covers/${filename}`;
  }
  return `/storage/book_covers/${coverImage}`;
}

// Function to handle image loading
function loadImageWithoutBlinking(imgElement, src) {
  return new Promise((resolve) => {
    const tempImage = new Image();
    tempImage.onload = function() {
      imgElement.src = src;
      imgElement.classList.add('loaded');
      resolve(true);
    };
    tempImage.onerror = function() {
      imgElement.src = 'https://via.placeholder.com/120x160?text=No+Cover';
      imgElement.classList.add('loaded');
      resolve(false);
    };
    tempImage.src = src;
  });
}

// Populate genres with available genres from book data
function populateGenres() {
  // Clear existing genres
  advGenreBox.innerHTML = '';
  sidebarGenres.innerHTML = '';

  // Use available genres from book data
  const genres = Array.from(availableGenres);

  if (genres.length === 0) {
    // Fallback to predefined genres if no genres found in data
    const PREDEFINED_GENRES = [
      "Fiction", "Non-Fiction", "Science Fiction", "Fantasy", "Mystery", "Thriller",
      "Romance", "Historical Fiction", "Biography", "Autobiography", "Memoir",
      "Self-Help", "Business", "Science", "Technology", "History", "Travel",
      "Cooking", "Art", "Music", "Poetry", "Drama", "Horror", "Young Adult",
      "Children", "Classic", "Comic", "Graphic Novel", "Religion", "Philosophy",
      "Psychology", "Education", "Health", "Sports", "True Crime", "Humor"
    ];

    PREDEFINED_GENRES.forEach(g => {
      const val = g;
      // advanced
      const advLabel = document.createElement('label');
      advLabel.style.fontWeight = 'normal';
      advLabel.innerHTML = `<input type="checkbox" name="adv_genre" value="${escapeHtml(val)}"> ${escapeHtml(val)}`;
      advGenreBox.appendChild(advLabel);
      // sidebar
      const sideLabel = document.createElement('label');
      sideLabel.style.fontWeight = 'normal';
      sideLabel.innerHTML = `<input type="checkbox" name="genre" value="${escapeHtml(val)}"> ${escapeHtml(val)}`;
      sidebarGenres.appendChild(sideLabel);
    });
    return;
  }

  // Populate with actual available genres
  genres.forEach(g => {
    const val = g;
    // advanced
    const advLabel = document.createElement('label');
    advLabel.style.fontWeight = 'normal';
    advLabel.innerHTML = `<input type="checkbox" name="adv_genre" value="${escapeHtml(val)}"> ${escapeHtml(val)}`;
    advGenreBox.appendChild(advLabel);
    // sidebar
    const sideLabel = document.createElement('label');
    sideLabel.style.fontWeight = 'normal';
    sideLabel.innerHTML = `<input type="checkbox" name="genre" value="${escapeHtml(val)}"> ${escapeHtml(val)}`;
    sidebarGenres.appendChild(sideLabel);
  });
}

// Utility: toast / loading
let toastTimer = null;
function showToast(msg, ms = 2000) {
  toast.textContent = msg;
  toast.classList.add('show');
  if (toastTimer) clearTimeout(toastTimer);
  toastTimer = setTimeout(() => toast.classList.remove('show'), ms);
}

function showLoading() {
  loadingIndicator.style.display = 'block';
  resultsList.style.opacity = '0.5';
}

function hideLoading() {
  loadingIndicator.style.display = 'none';
  resultsList.style.opacity = '1';
}

// Gather sidebar filters
function gatherSidebarFilters() {
  const f = { format: [], availability: [], year: [], language: [], genre: [] };
  document.querySelectorAll('input[name="format"]:checked').forEach(cb => f.format.push(cb.value));
  document.querySelectorAll('input[name="availability"]:checked').forEach(cb => f.availability.push(cb.value));
  document.querySelectorAll('input[name="year"]:checked').forEach(cb => f.year.push(cb.value));
  document.querySelectorAll('input[name="language"]:checked').forEach(cb => f.language.push(cb.value));
  document.querySelectorAll('input[name="genre"]:checked').forEach(cb => f.genre.push(cb.value));
  return f;
}

// Gather advanced filters
function gatherAdvancedFilters() {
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
  f.digital = adv_inputs.digital.checked;
  f.genres = Array.from(document.querySelectorAll('input[name="adv_genre"]:checked')).map(cb => cb.value);
  return f;
}

// Check if a book matches ANY of the selected genres (OR logic)
function bookMatchesGenres(book, selectedGenres) {
  if (!selectedGenres || selectedGenres.length === 0) return true;
  if (!book.genre) return false;

  const bookGenres = [];

  // Extract genres from book (handle multiple formats)
  if (Array.isArray(book.genre)) {
    bookGenres.push(...book.genre.map(g => g.trim().toLowerCase()));
  } else if (typeof book.genre === 'string' && book.genre.includes(',')) {
    bookGenres.push(...book.genre.split(',').map(g => g.trim().toLowerCase()));
  } else if (book.genre) {
    bookGenres.push(book.genre.trim().toLowerCase());
  }

  // Check if ANY of the selected genres matches ANY of the book's genres
  return selectedGenres.some(selectedGenre =>
    bookGenres.some(bookGenre =>
      bookGenre.includes(selectedGenre.toLowerCase()) ||
      selectedGenre.toLowerCase().includes(bookGenre)
    )
  );
}

// Check if a book matches ALL of the selected genres (AND logic) - alternative option
function bookMatchesAllGenres(book, selectedGenres) {
  if (!selectedGenres || selectedGenres.length === 0) return true;
  if (!book.genre) return false;

  const bookGenres = [];

  // Extract genres from book
  if (Array.isArray(book.genre)) {
    bookGenres.push(...book.genre.map(g => g.trim().toLowerCase()));
  } else if (typeof book.genre === 'string' && book.genre.includes(',')) {
    bookGenres.push(...book.genre.split(',').map(g => g.trim().toLowerCase()));
  } else if (book.genre) {
    bookGenres.push(book.genre.trim().toLowerCase());
  }

  // Check if ALL selected genres are present in the book's genres
  return selectedGenres.every(selectedGenre =>
    bookGenres.some(bookGenre =>
      bookGenre.includes(selectedGenre.toLowerCase()) ||
      selectedGenre.toLowerCase().includes(bookGenre)
    )
  );
}

// Core: apply quick search, sidebar filters, advanced filters -> produce filteredBooks
function applyAllFilters({ searchTerm = null } = {}) {
  let set = [...allBooks];

  // quick search term
  const quick = (searchTerm !== null ? searchTerm : quickSearch.value).trim().toLowerCase();

  // apply quick search if present
  if (quick) {
    set = set.filter(b => (b.title + ' ' + b.author + ' ' + b.description + ' ' + b.publisher + ' ' + b.callnumber).toLowerCase().includes(quick));
  }

  // apply sidebar filters
  const sb = gatherSidebarFilters();
  if (sb.format.length) set = set.filter(b => sb.format.includes(b.format));
  if (sb.availability.length) {
    const hasAvailable = sb.availability.includes('available');
    const hasChecked = sb.availability.includes('checked-out');
    const hasDigital = sb.availability.includes('digital');
    if (hasAvailable && !hasChecked && !hasDigital) set = set.filter(b => b.available);
    else if (!hasAvailable && hasChecked && !hasDigital) set = set.filter(b => !b.available);
    else if (!hasAvailable && !hasChecked && hasDigital) set = set.filter(b => b.format === 'ebooks' || b.format === 'audiobooks');
  }
  if (sb.year.length) set = set.filter(b => sb.year.includes(b.decade));
  if (sb.language.length) set = set.filter(b => sb.language.includes(b.language.toLowerCase()));

  // Apply genre filter with OR logic (book matches ANY selected genre)
  if (sb.genre.length) {
    set = set.filter(b => bookMatchesGenres(b, sb.genre));
  }

  // apply advanced filters
  const adv = gatherAdvancedFilters();
  if (adv.keywords) set = set.filter(b => (b.title + ' ' + b.author + ' ' + b.description + ' ' + b.publisher).toLowerCase().includes(adv.keywords));
  if (adv.title) set = set.filter(b => b.title.toLowerCase().includes(adv.title));
  if (adv.author) set = set.filter(b => b.author.toLowerCase().includes(adv.author));
  if (adv.subject) set = set.filter(b => (b.description + ' ' + b.genre + ' ' + b.title).toLowerCase().includes(adv.subject));
  if (adv.isbn) set = set.filter(b => (b.id && String(b.id).toLowerCase().includes(adv.isbn)) || (b.callnumber && b.callnumber.toLowerCase().includes(adv.isbn)));
  if (adv.series) set = set.filter(b => (b.series || '').toLowerCase().includes(adv.series));
  if (adv.callnumber) set = set.filter(b => (b.callnumber || '').toLowerCase().includes(adv.callnumber));
  if (adv.publisher) set = set.filter(b => (b.publisher || '').toLowerCase().includes(adv.publisher));
  if (adv.year_from) set = set.filter(b => b.year >= adv.year_from);
  if (adv.year_to) set = set.filter(b => b.year <= adv.year_to);
  if (adv.location) set = set.filter(b => (b.location || '').toLowerCase() === adv.location.toLowerCase());
  if (adv.format) set = set.filter(b => b.format === adv.format);
  if (adv.language) set = set.filter(b => b.language.toLowerCase() === adv.language.toLowerCase());
  if (adv.available) set = set.filter(b => b.available === true);
  if (adv.digital) set = set.filter(b => b.format === 'ebooks' || b.format === 'audiobooks');

  // Apply advanced genre filter with OR logic
  if (adv.genres && adv.genres.length) {
    set = set.filter(b => bookMatchesGenres(b, adv.genres));
  }

  filteredBooks = set;
  currentPage = 1;
  console.log('Filtered books:', filteredBooks.length);
  console.log('Selected genres:', sb.genre, adv.genres);
  applySorting();
}

// Sorting
function applySorting() {
  const sort = sortSelect.value;
  const arr = filteredBooks.slice();
  switch (sort) {
    case 'date-newest': arr.sort((a, b) => (b.year || 0) - (a.year || 0)); break;
    case 'date-oldest': arr.sort((a, b) => (a.year || 0) - (b.year || 0)); break;
    case 'title-az': arr.sort((a, b) => a.title.localeCompare(b.title)); break;
    case 'title-za': arr.sort((a, b) => b.title.localeCompare(a.title)); break;
    case 'author-az': arr.sort((a, b) => a.author.localeCompare(b.author)); break;
    case 'author-za': arr.sort((a, b) => b.author.localeCompare(a.author)); break;
    default: arr.sort((a, b) => (b.year || 0) - (a.year || 0)); break;
  }
  filteredBooks = arr;
  renderResults();
  updatePagination();
}

// Render results
function renderResults() {
  const total = filteredBooks.length;
  const totalPages = Math.max(1, Math.ceil(total / resultsPerPage));

  // Ensure current page is valid
  if (currentPage > totalPages) {
    currentPage = Math.max(1, totalPages);
  }

  const start = (currentPage - 1) * resultsPerPage;
  const end = Math.min(start + resultsPerPage, total);
  const slice = filteredBooks.slice(start, end);

  resultsCount.textContent = total === 0 ? '0 of 0 results' : `${start + 1}-${end} of ${total} results`;

  if (slice.length === 0) {
    resultsList.innerHTML = `<div class="result-item"><div style="grid-column:1/-1;text-align:center;padding:30px;color:var(--muted)"><i class="fas fa-search" style="font-size:36px;margin-bottom:8px"></i><div>No results found</div><div style="margin-top:6px;font-size:13px">Try adjusting filters or search terms</div></div></div>`;
    return;
  }

  resultsList.innerHTML = slice.map(b => {
    const bookTitle = encodeURIComponent(b.title);

    return `<a href="/BookHigh/${bookTitle}" class="book-card" style="text-decoration: none; color: inherit; display: block;">
        <div class="result-item">
        <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTIwIiBoZWlnaHQ9IjE2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZjBmMGYwIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJzYW5zLXNlcmlmIiBmb250LXNpemU9IjEyIiBmaWxsPSIjY2NjIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBkeT0iMC4zNWVtIj5Mb2FkaW5nLi4uPC90ZXh0Pjwvc3ZnPg=="
             data-src="${b.cover}"
             alt="${escapeHtml(b.title)} cover"
             class="result-cover lazy-image">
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
            <div class="${b.available ? 'available' : 'checked-out'}">${b.available ? 'Available' : 'Not Available'}</div>
            <div class="muted" style="margin-left:auto">${escapeHtml(b.format)}</div>
            </div>
        </div>
        </div>
    </a>`;
  }).join('');

  // Load all images after rendering
  loadAllImages();
}

// Function to load all images
function loadAllImages() {
  const images = document.querySelectorAll('.lazy-image');
  images.forEach(img => {
    const src = img.getAttribute('data-src');
    loadImageWithoutBlinking(img, src);
  });
}

// SIMPLE PAGINATION - Using onclick attributes
function updatePagination() {
  const totalPages = Math.max(1, Math.ceil(filteredBooks.length / resultsPerPage));

  console.log('Updating pagination:', {
    currentPage,
    totalPages,
    totalBooks: filteredBooks.length,
    resultsPerPage
  });

  // Don't show pagination if only 1 page
  if (totalPages <= 1) {
    pagination.innerHTML = '';
    console.log('Only 1 page, hiding pagination');
    return;
  }

  let html = '';

  // Previous button
  if (currentPage > 1) {
    html += `<button class="btn ghost" onclick="window.goToPage(${currentPage - 1})">&laquo; Prev</button>`;
  } else {
    html += `<button class="btn ghost" disabled>&laquo; Prev</button>`;
  }

  // Page numbers - show all pages
  for (let i = 1; i <= totalPages; i++) {
    if (i === currentPage) {
      html += `<button class="btn primary">${i}</button>`;
    } else {
      html += `<button class="btn" onclick="window.goToPage(${i})">${i}</button>`;
    }
  }

  // Next button
  if (currentPage < totalPages) {
    html += `<button class="btn ghost" onclick="window.goToPage(${currentPage + 1})">Next &raquo;</button>`;
  } else {
    html += `<button class="btn ghost" disabled>Next &raquo;</button>`;
  }

  pagination.innerHTML = html;
  console.log('Pagination HTML set with', totalPages, 'pages');
}

// Global function for pagination - MUST be in global scope
window.goToPage = function(page) {
  console.log('Going to page:', page);
  currentPage = page;
  renderResults();
  updatePagination();
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Event wiring
searchBtn.addEventListener('click', () => {
  showLoading();
  setTimeout(() => {
    applyAllFilters({ searchTerm: quickSearch.value });
    hideLoading();
    showToast(`Found ${filteredBooks.length} results`);
  }, 180);
});

quickSearch.addEventListener('keypress', e => {
  if (e.key === 'Enter') {
    e.preventDefault();
    searchBtn.click();
  }
});

advancedBtn.addEventListener('click', () => {
  advancedPanel.classList.toggle('open');
  advancedPanel.setAttribute('aria-hidden', !advancedPanel.classList.contains('open'));
});

// Apply advanced
advApply.addEventListener('click', () => {
  showLoading();
  setTimeout(() => {
    applyAllFilters({ searchTerm: quickSearch.value });
    hideLoading();
    showToast('Advanced search applied');
    advancedPanel.classList.remove('open');
    advancedPanel.setAttribute('aria-hidden', 'true');
  }, 200);
});

// Reset advanced
advReset.addEventListener('click', () => {
  Object.values(adv_inputs).forEach(el => {
    if (el.type === 'checkbox') el.checked = false;
    else el.value = '';
  });
  document.querySelectorAll('input[name="adv_genre"]').forEach(cb => cb.checked = false);
  showLoading();
  setTimeout(() => {
    applyAllFilters({ searchTerm: quickSearch.value });
    hideLoading();
    showToast('Advanced search reset');
  }, 150);
});

// Sidebar apply
applySidebarFilters.addEventListener('click', () => {
  showLoading();
  setTimeout(() => {
    applyAllFilters({ searchTerm: quickSearch.value });
    hideLoading();
    showToast('Filters applied');
    if (window.innerWidth <= 900) filtersSidebar.classList.remove('visible');
  }, 160);
});

// Sidebar reset buttons
document.querySelectorAll('.filters-sidebar .btn[data-reset]').forEach(btn => {
  btn.addEventListener('click', () => {
    const group = btn.getAttribute('data-reset');
    document.querySelectorAll(`input[name="${group}"]`).forEach(cb => cb.checked = false);
    applySidebarFilters.click();
    showToast(`${group} reset`);
  });
});

// toggle mobile sidebar filters
openFilters.addEventListener('click', () => { filtersSidebar.classList.toggle('visible'); });

// sort
sortSelect.addEventListener('change', () => {
  showLoading();
  setTimeout(() => {
    applySorting();
    hideLoading();
    showToast('Sorted');
  }, 120);
});

// Initialize genres and fetch books
// Note: populateGenres() is now called inside fetchBooks()
fetchBooks();

// Theme toggle
function setThemeIcon() {
  const isDay = document.documentElement.classList.contains('day-mode');
  themeToggle.innerHTML = isDay ? '<i class="fas fa-sun" style="color:var(--accent-2)"></i>' : '<i class="fas fa-moon" style="color:var(--accent-2)"></i>';
}

// initialize theme
(function initTheme() {
  const saved = localStorage.getItem('koha_theme');
  if (saved === 'light') {
    document.documentElement.classList.add('day-mode');
  } else if (saved === 'dark') {
    document.documentElement.classList.remove('day-mode');
  } else {
    const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
    if (!prefersDark) document.documentElement.classList.add('day-mode');
  }
  setThemeIcon();
})();

themeToggle.addEventListener('click', () => {
  const isNowDay = document.documentElement.classList.toggle('day-mode');
  localStorage.setItem('koha_theme', isNowDay ? 'light' : 'dark');
  setThemeIcon();
  showToast(isNowDay ? 'Day mode' : 'Night mode', 1200);
});

// small helper: escape HTML
function escapeHtml(unsafe) {
  if (unsafe === null || unsafe === undefined) return '';
  return String(unsafe)
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#039;');
}

// Debug function to test pagination
window.debugPagination = function() {
  console.log('=== PAGINATION DEBUG ===');
  console.log('allBooks:', allBooks.length);
  console.log('filteredBooks:', filteredBooks.length);
  console.log('currentPage:', currentPage);
  console.log('resultsPerPage:', resultsPerPage);
  console.log('Total pages:', Math.ceil(filteredBooks.length / resultsPerPage));
  console.log('Pagination element exists:', !!pagination);
  updatePagination();
};
</script>
</body>
</html>
