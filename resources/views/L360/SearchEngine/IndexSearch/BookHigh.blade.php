<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Book Highlight - {{ $book->title ?? 'Book' }}</title>
   <link rel="stylesheet" href="/css/BookHigh.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <style>
    /* In-modal validation styles */
    .modal-validation-error {
      display: none;
      background-color: #f8d7da;
      color: #721c24;
      padding: 10px;
      border-radius: 4px;
      margin: 10px 0;
      border: 1px solid #f5c6cb;
      font-size: 14px;
    }

    .modal-validation-error.show {
      display: block;
    }

    .modal-validation-error i {
      margin-right: 5px;
    }

    /* Make similar books clickable */
    .similar-book {
      cursor: pointer;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .similar-book:hover {
      transform: translateY(-3px);
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }

    .similar-book:active {
      transform: translateY(0);
    }
  </style>
</head>
<body>
<div class="container">
  <header>
    <div style="display:flex;flex-direction:column">
      <h1 id="book-title">{{ $book->title }}</h1>
      <div class="breadcrumb" id="breadcrumb">Library → {{ $book->genre ?? 'General' }} → {{ $book->title }}</div>
    </div>



  </header>

  <div class="card">
    <div class="details-grid">
      <div>
        <h2 style="margin-top:0">Book Information</h2>
        <div class="detail-row"><div class="detail-label">Title:</div><div class="detail-value">{{ $book->title }}</div></div>
        <div class="detail-row"><div class="detail-label">Author:</div><div class="detail-value">{{ $book->author }}</div></div>
        <div class="detail-row"><div class="detail-label">Genre:</div><div class="detail-value">{{ $book->genre ?? 'N/A' }}</div></div>
        <div class="detail-row"><div class="detail-label">Publication Year:</div><div class="detail-value">{{ $book->year ?? 'N/A' }}</div></div>
        <div class="detail-row"><div class="detail-label">Language:</div><div class="detail-value">{{ $book->language ?? 'N/A' }}</div></div>
        <div class="detail-row"><div class="detail-label">Format:</div><div class="detail-value">{{ $book->format ?? 'N/A' }}</div></div>
        <div class="detail-row"><div class="detail-label">Copies Available:</div><div class="detail-value">{{ $book->copies ?? 'N/A' }}</div></div>

        <h3 style="margin-top:30px">Synopsis</h3>
        <p id="book-description">{{ $book->description ?? 'No description available.' }}</p>

        <div class="video-container">
          <h3>Related Video</h3>
          <div class="video-wrapper">
            <iframe src="https://www.youtube.com/embed/ek9QYp_9l8E" title="Book Summary" frameborder="0" allowfullscreen></iframe>
          </div>
        </div>

        <!-- Reviews Section -->
        <div class="reviews-container">
          <h3>User Reviews</h3>
          <div class="reviews-list" id="reviews-list">
            @if($reviews && $reviews->count() > 0)
              @foreach($reviews as $review)
                <div class="review-card {{ $loop->index >= 3 ? 'hidden-review' : '' }}" data-rating="{{ $review->rating }}" data-date="{{ $review->created_at }}">
                  <div class="review-header">
                    <div class="reviewer-name">{{ $review->name }}</div>
                    <div class="review-date">{{ $review->created_at->format('F d, Y') }}</div>
                  </div>
                  <div class="rating-stars">
                    @for ($i=1; $i<=5; $i++)
                      <i class="{{ $i <= $review->rating ? 'fas' : 'far' }} fa-star rating-star {{ $i <= $review->rating ? 'active' : '' }}"></i>
                    @endfor
                  </div>
                  <p>{{ $review->comment }}</p>
                </div>
              @endforeach
            @else
              <p>No reviews yet. Be the first to review this book!</p>
            @endif
          </div>

          @if($reviews && $reviews->count() > 3)
            <button class="ghost" id="show-more-btn">Show More Reviews</button>
          @endif

          <select id="sort-comments" class="sort-comments">
            <option value="newest">Newest</option>
            <option value="oldest">Oldest</option>
            <option value="highest">Highest Rating</option>
            <option value="lowest">Lowest Rating</option>
          </select>
        </div>
      </div>

      <div>
        <img src="{{ $book->cover_image ?? 'https://via.placeholder.com/300x400/cccccc/666666?text=No+Cover' }}" class="book-cover">

        <div class="availability-status {{ $book->availability === 'available' ? 'available' : 'unavailable' }}">
          @if($book->availability === 'available')
            <i class="fas fa-check-circle"></i> Available for Reservation
          @else
            <i class="fas fa-times-circle"></i> Currently Checked Out
          @endif
        </div>

        <div class="rating-container">
          <div class="rating-stars" id="rating-stars">
            @for($i=1;$i<=5;$i++)
              <i class="{{ $i <= round($averageRating ?? 0) ? 'fas' : 'far' }} fa-star rating-star {{ $i <= round($averageRating ?? 0) ? 'active' : '' }}" data-rating="{{ $i }}"></i>
            @endfor
          </div>
          <div class="rating-text" id="rating-text">
            @if(isset($averageRating) && $totalReviews>0)
              Average: {{ number_format($averageRating,1) }} ★ ({{ $totalReviews }} reviews)
            @else
              Rate this book
            @endif
          </div>
        </div>

        <div class="action-buttons">
          <button class="primary" id="reserve-btn" {{ $book->availability !== 'available' ? 'disabled' : '' }}>
            <i class="fas fa-bookmark"></i> Reserve Book
          </button>

          <button class="ghost add-comment-btn" id="add-comment-btn">
            <i class="fas fa-plus-circle"></i> Add Your Review
          </button>


            <a href="{{ route('dashboard') }}" class="ghost" style="display:flex; align-items:center; justify-content:center; gap:6px; padding:12px 20px; text-decoration:none; border:1px solid #0D4D30; color:#0D4D30; border-radius:4px; font-weight:bold;">
    <i class="fas fa-home"></i>
    Home
  </a>
        </div>

        <div style="margin-top: 30px;">
          <h3>Similar Books</h3>
          <div class="similar-books">
                @if($similarBooks && count($similarBooks) > 0)
                    @foreach($similarBooks as $similarBook)
                        <div class="similar-book" data-book-id="{{ $similarBook->id }}">
                            <img src="{{ $similarBook->cover_image ?? '/images/default-cover.jpg' }}"
                                class="similar-book-cover"
                                alt="{{ $similarBook->title }}">
                            <div class="similar-book-info">
                                <div class="similar-book-title">{{ $similarBook->title }}</div>
                                <div class="similar-book-author">{{ $similarBook->author }}</div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="no-similar">No similar books found.</div>
                @endif
            </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Theme toggle button -->
<div class="theme-toggle" id="themeToggle">
  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
    <path d="M12 18c-3.31 0-6-2.69-6-6s2.69-6 6-6 6 2.69 6 6-2.69 6-6 6zm0-10c-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4-1.79-4-4-4zm0 6c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm-1-9h2v2h-2zm0 14h2v2h-2zm-8-8h2v2H3zm14 0h2v2h-2zm-10.5 5.5l1.41-1.41 1.41 1.41-1.41 1.41zm-3-11.09l1.41 1.41-1.41 1.41-1.41-1.41zm0 14.09l1.41-1.41 1.41 1.41-1.41 1.41zm11.09-13.59l1.41 1.41-1.41 1.41-1.41-1.41z"/>
  </svg>
</div>

<!-- Add Comment Modal -->
<!-- Add Comment Modal -->
<div class="modal" id="comment-modal">
  <div class="modal-content">
    <div class="modal-header">
      <h3>Add Your Review</h3>
      <button class="modal-close" data-modal="comment-modal">&times;</button>
    </div>

    <!-- In-modal validation error -->
    <div class="modal-validation-error" id="comment-validation-error">
      <i class="fas fa-exclamation-circle"></i>
      <span id="comment-validation-text">Please fill in your comment and select a rating</span>
    </div>

    <div class="form-group">
      <label for="comment-name">Your Name</label>
      <input type="text" id="comment-name" value="{{ auth()->user()->name ?? '' }}" placeholder="Enter your name" readonly>
    </div>
    <div class="form-group">
      <label>Your Rating</label>
      <div class="comment-rating-stars" id="comment-rating-stars">
        <i class="far fa-star comment-rating-star" data-rating="1"></i>
        <i class="far fa-star comment-rating-star" data-rating="2"></i>
        <i class="far fa-star comment-rating-star" data-rating="3"></i>
        <i class="far fa-star comment-rating-star" data-rating="4"></i>
        <i class="far fa-star comment-rating-star" data-rating="5"></i>
      </div>
    </div>
    <div class="form-group">
      <label for="comment-text">Your Review</label>
      <textarea id="comment-text" rows="4"></textarea>
    </div>
    <button class="primary" id="submit-comment-btn">Submit Review</button>
  </div>
</div>

<!-- ✅ Review Success Modal -->
<div id="review-success-modal">
  <div class="modal-content">
    <p>Thank you for sharing your thoughts about this book.</p>
  </div>
</div>

<!-- Reserve Modal -->
<!-- Reserve Modal -->
<div class="modal" id="reservation-modal">
  <div class="modal-content">
    <div class="modal-header">
      <h3>Reserve This Book</h3>
      <button class="modal-close" data-modal="reservation-modal">&times;</button>
    </div>

    <!-- Patron ID Display -->
    <div class="patron-id-display">
      <i class="fas fa-id-card"></i> Logged in as: <span id="current-user-name">{{ auth()->user()->name ?? 'Guest' }}</span>
    </div>
    <br>

    <div class="form-group">
      <label for="reserve-patron-id">Confirm Patron ID</label>
      <input type="text" id="reserve-patron-id" placeholder="Enter your Patron ID">
      <div class="patron-id-warning" id="patron-id-warning" style="display: none;">
        <i class="fas fa-exclamation-triangle"></i>
        <span id="patron-id-warning-text">Patron ID does not match. Please enter your correct Patron ID.</span>
      </div>
    </div>
    <div class="form-group">
      <label for="reserve-book-title">Book Title</label>
      <input type="text" id="reserve-book-title" value="{{ $book->title ?? '' }}" readonly />
    </div>
    <div id="reservation-modal-notification" class="modal-notification" style="display:none; margin-top:10px; padding:6px 10px; border-radius:4px; font-size:14px;"></div>
    <br><br>
    <button class="primary" id="submit-reserve-btn">Place Reservation</button>
  </div>
</div>

<!-- Floating Notification -->
<div class="koha-notification" id="notification">
  <i class="fas fa-check-circle"></i> <span id="notification-text"></span>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  // === Theme toggle functionality ===
  const themeToggle = document.getElementById('themeToggle');
  const savedTheme = localStorage.getItem('theme');
  const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

  if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
    document.documentElement.classList.remove('day-mode');
    if (themeToggle) {
      themeToggle.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M9.37 5.51A7.35 7.35 0 0 0 9.1 7.5c0 4.08 3.32 7.4 7.4 7.4.68 0 1.35-.09 1.99-.27A7.014 7.014 0 0 1 12 19c-3.86 0-7-3.14-7-7 0-2.93 1.81-5.45 4.37-6.49z"/></svg>';
    }
  } else {
    document.documentElement.classList.add('day-mode');
    if (themeToggle) {
      themeToggle.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 18c-3.31 0-6-2.69-6-6s2.69-6 6-6 6 2.69 6 6-2.69 6-6 6z"/></svg>';
    }
  }

  if (themeToggle) {
    themeToggle.addEventListener('click', () => {
      document.documentElement.classList.toggle('day-mode');
      const isDayMode = document.documentElement.classList.contains('day-mode');
      themeToggle.innerHTML = isDayMode
        ? '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M9.37 5.51A7.35 7.35 0 0 0 9.1 7.5c0 4.08 3.32 7.4 7.4 7.4.68 0 1.35-.09 1.99-.27A7.014 7.014 0 0 1 12 19c-3.86 0-7-3.14-7-7 0-2.93 1.81-5.45 4.37-6.49z"/></svg>'
        : '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 18c-3.31 0-6-2.69-6-6s2.69-6 6-6 6 2.69 6 6-2.69 6-6 6z"/></svg>';
      localStorage.setItem('theme', isDayMode ? 'light' : 'dark');
    });
  }

  // === Review & Reservation System ===
  const addCommentBtn = document.getElementById('add-comment-btn');
  const commentModal = document.getElementById('comment-modal');
  const reviewSuccessModal = document.getElementById('review-success-modal');
  const reserveBtn = document.getElementById('reserve-btn');
  const reservationModal = document.getElementById('reservation-modal');
  const modalCloses = document.querySelectorAll('.modal-close');
  const reviewsList = document.getElementById('reviews-list');
  const showMoreBtn = document.getElementById('show-more-btn');
  const sortSelect = document.getElementById('sort-comments');
  const commentRatingStars = document.querySelectorAll('.comment-rating-star');
  const ratingStars = document.querySelectorAll('#rating-stars .rating-star');
  const notification = document.getElementById('notification');
  const notificationText = document.getElementById('notification-text');
  const reservationNotification = document.getElementById('reservation-modal-notification');
  const commentValidationError = document.getElementById('comment-validation-error');
  const commentValidationText = document.getElementById('comment-validation-text');

  let commentRating = 0;
  const defaultVisibleReviews = 3;

  function showNotification(message, isError = false) {
    if (notification && notificationText) {
      notificationText.textContent = message;
      notification.className = isError ? 'koha-notification error' : 'koha-notification';
      notification.style.display = 'block';
      setTimeout(() => (notification.style.display = 'none'), 4000);
    }
  }

  function showReservationNotification(message, isError = false) {
    if (reservationNotification) {
      reservationNotification.textContent = message;
      reservationNotification.style.display = 'block';
      reservationNotification.style.backgroundColor = isError ? '#f8d7da' : '#d4edda';
      reservationNotification.style.color = isError ? '#721c24' : '#155724';
      setTimeout(() => (reservationNotification.style.display = 'none'), 4000);
    }
  }

  // === Modal controls ===
  if (addCommentBtn && commentModal) {
    addCommentBtn.addEventListener('click', () => {
      console.log('Add comment button clicked');
      // Reset validation error when opening modal
      if (commentValidationError) {
        commentValidationError.classList.remove('show');
      }
      commentModal.style.display = 'flex';
      commentModal.style.opacity = '1';
      commentModal.style.visibility = 'visible';
    });
  } else {
    console.error('Add comment button or modal not found');
  }

  if (reserveBtn && reservationModal) {
    reserveBtn.addEventListener('click', () => {
      reservationModal.style.display = 'flex';
      reservationModal.style.opacity = '1';
      reservationModal.style.visibility = 'visible';
      const bookTitle = document.getElementById('book-title');
      const reserveTitle = document.getElementById('reserve-title');
      if (bookTitle && reserveTitle) {
        reserveTitle.value = bookTitle.textContent.trim();
      }
    });
  }

  if (modalCloses.length > 0) {
    modalCloses.forEach(btn => {
      btn.addEventListener('click', () => {
        const modal = btn.closest('.modal');
        if (modal) {
          modal.style.display = 'none';
          modal.style.opacity = '0';
          modal.style.visibility = 'hidden';
        }
      });
    });
  }

  window.addEventListener('click', e => {
    if (e.target.classList.contains('modal')) {
      e.target.style.display = 'none';
      e.target.style.opacity = '0';
      e.target.style.visibility = 'hidden';
    }
  });

  // === Review display ===
  function updateReviewVisibility() {
    if (!reviewsList) return;

    const reviewCards = Array.from(document.querySelectorAll('.review-card'));
    reviewCards.forEach((card, idx) => (card.style.display = idx < defaultVisibleReviews ? 'block' : 'none'));

    if (showMoreBtn) {
      if (reviewCards.length > defaultVisibleReviews) {
        showMoreBtn.style.display = 'inline-block';
        showMoreBtn.textContent = 'Show More Reviews';
      } else {
        showMoreBtn.style.display = 'none';
      }
    }
  }

  updateReviewVisibility();

  if (showMoreBtn) {
    showMoreBtn.addEventListener('click', () => {
      const hidden = Array.from(document.querySelectorAll('.review-card')).filter(c => c.style.display === 'none');
      if (hidden.length > 0) {
        hidden.forEach(c => (c.style.display = 'block'));
        showMoreBtn.textContent = 'Show Less Reviews';
      } else {
        updateReviewVisibility();
      }
    });
  }

  if (sortSelect) {
    sortSelect.addEventListener('change', () => {
      const option = sortSelect.value;
      let reviews = Array.from(document.querySelectorAll('.review-card'));
      reviews.sort((a, b) => {
        const rA = parseInt(a.dataset.rating), rB = parseInt(b.dataset.rating);
        const dA = new Date(a.dataset.date), dB = new Date(b.dataset.date);
        if (option === 'newest') return dB - dA;
        if (option === 'oldest') return dA - dB;
        if (option === 'highest') return rB - rA;
        if (option === 'lowest') return rA - rB;
        return 0;
      });

      if (reviewsList) {
        reviewsList.innerHTML = '';
        reviews.forEach(r => reviewsList.appendChild(r));
        updateReviewVisibility();
      }
    });
  }

  // === Rating stars (comment modal) ===
  if (commentRatingStars.length > 0) {
    commentRatingStars.forEach(star => {
      star.addEventListener('mouseover', () => highlightCommentStars(parseInt(star.dataset.rating)));
      star.addEventListener('mouseout', () => highlightCommentStars(commentRating));
      star.addEventListener('click', () => {
        commentRating = parseInt(star.dataset.rating);
        highlightCommentStars(commentRating);
        // Hide validation error when user selects a rating
        if (commentValidationError) {
          commentValidationError.classList.remove('show');
        }
      });
    });
  }

  function highlightCommentStars(rating) {
    commentRatingStars.forEach(star => {
      const r = parseInt(star.dataset.rating);
      if (r <= rating) {
        star.classList.replace('far', 'fas');
        star.classList.add('active');
      } else {
        star.classList.replace('fas', 'far');
        star.classList.remove('active');
      }
    });
  }

  // === Submit comment ===
  const submitCommentBtn = document.getElementById('submit-comment-btn');
  if (submitCommentBtn) {
    submitCommentBtn.addEventListener('click', async () => {
      const commentText = document.getElementById('comment-text');
      const bookTitle = document.getElementById('book-title');
      const commentName = document.getElementById('comment-name');

      if (!commentText || !bookTitle) {
        showNotification('Required elements not found', true);
        return;
      }

      const comment = commentText.value.trim();
      const bookTitleText = bookTitle.textContent.trim();
      const userName = commentName ? commentName.value.trim() : 'Anonymous';

      // === VALIDATION NOW INSIDE THE MODAL ===
      if (!comment || commentRating === 0) {
        if (commentValidationError) {
          commentValidationText.textContent = 'Please fill in your comment and select a rating';
          commentValidationError.classList.add('show');
        }
        return;
      }

      try {
        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        if (!csrfToken) {
          showNotification('CSRF token not found', true);
          return;
        }

        const response = await fetch('/rating-comments', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken.getAttribute('content')
          },
          body: JSON.stringify({
            book_title: bookTitleText,
            rating: commentRating,
            comment: comment,
            user_name: userName
          })
        });

        const result = await response.json();
        if (!response.ok) {
          showNotification(result.message || 'Error submitting comment', true);
          return;
        }

        if (commentModal) {
          commentModal.style.display = 'none';
          commentModal.style.opacity = '0';
          commentModal.style.visibility = 'hidden';
        }

        if (reviewSuccessModal) {
          reviewSuccessModal.style.display = 'flex';
          reviewSuccessModal.style.opacity = '1';
          reviewSuccessModal.style.visibility = 'visible';
          setTimeout(() => {
            reviewSuccessModal.style.display = 'none';
            reviewSuccessModal.style.opacity = '0';
            reviewSuccessModal.style.visibility = 'hidden';
          }, 2500);
        }

        if (commentText) commentText.value = '';
        if (commentName) commentName.value = '';
        commentRating = 0;
        highlightCommentStars(0);

        // Add new review to the list
        if (reviewsList) {
          const newReview = document.createElement('div');
          newReview.classList.add('review-card');
          newReview.dataset.rating = result.review.rating;
          newReview.dataset.date = new Date().toISOString();
          newReview.innerHTML = `
            <div class="review-header">
              <div class="reviewer-name">${userName}</div>
              <div class="review-date">${new Date().toLocaleDateString()}</div>
            </div>
            <div class="rating-stars">
              ${'<i class="fas fa-star rating-star active"></i>'.repeat(result.review.rating)}
              ${'<i class="far fa-star rating-star"></i>'.repeat(5 - result.review.rating)}
            </div>
            <p>${result.review.comment}</p>
          `;
          reviewsList.insertBefore(newReview, reviewsList.firstChild);
          updateReviewVisibility();
        }

        // Update average rating display
        if (result.average_rating && result.total_reviews) {
          const ratingText = document.getElementById('rating-text');
          if (ratingText) {
            ratingText.textContent =
              `Average: ${parseFloat(result.average_rating).toFixed(1)} ★ (${result.total_reviews} reviews)`;
          }
          highlightMainStars(Math.round(result.average_rating));
        }

      } catch (err) {
        console.error(err);
        showNotification('An error occurred while submitting your comment', true);
      }
    });
  }

  // === Highlight main stars (book display) ===
  function highlightMainStars(rating) {
    ratingStars.forEach(star => {
      const s = parseInt(star.dataset.rating);
      if (s <= rating) {
        star.classList.replace('far', 'fas');
        star.classList.add('active');
      } else {
        star.classList.replace('fas', 'far');
        star.classList.remove('active');
      }
    });
  }

  // Initialize main stars
  if (ratingStars.length > 0) {
    const averageRating = parseFloat("{{ $averageRating ?? 0 }}");
    highlightMainStars(Math.round(averageRating));
  }

  // === Submit reservation ===
 // === PATRON ID DETECTION ===
// Get current user's patron ID (you'll need to pass this from your backend)
const currentUserPatronId = "{{ auth()->user()->patron_id ?? '' }}";

// Display current user's patron ID in the modal
const currentPatronIdDisplay = document.getElementById('current-patron-id');
if (currentPatronIdDisplay) {
    currentPatronIdDisplay.textContent = currentUserPatronId || 'Not logged in';
}

// === Submit reservation ===
const submitReserveBtn = document.getElementById('submit-reserve-btn');
if (submitReserveBtn) {
  submitReserveBtn.addEventListener('click', async () => {
    const patronIdInput = document.getElementById('reserve-patron-id');
    const bookTitle = document.getElementById('book-title');

    if (!patronIdInput || !bookTitle) {
      showReservationNotification('Required elements not found', true);
      return;
    }

    const patronId = patronIdInput.value.trim();
    const bookTitleText = bookTitle.textContent.trim();

    if (!patronId || !bookTitleText) {
      showReservationNotification('Please provide Patron ID', true);
      return;
    }

    // === PATRON ID VALIDATION ===
    if (patronId !== currentUserPatronId) {
      showReservationNotification('Patron ID doesnt match your account.Please enter your correct Patron ID.', true);
      return;
    }

    try {
      const csrfToken = document.querySelector('meta[name="csrf-token"]');
      if (!csrfToken) {
        showReservationNotification('CSRF token not found', true);
        return;
      }

      const response = await fetch('/reservations/place', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': csrfToken.getAttribute('content')
        },
        body: JSON.stringify({
          patron_id: patronId,
          book_title: bookTitleText
        })
      });

      const result = await response.json();

      if (!response.ok || result.status === 'error') {
        showReservationNotification(result.message || 'Error creating reservation', true);
        return;
      }

      showReservationNotification(result.message, false);
      patronIdInput.value = '';

      // Close modal on success
      if (reservationModal) {
        setTimeout(() => {
          reservationModal.style.display = 'none';
          reservationModal.style.opacity = '0';
          reservationModal.style.visibility = 'hidden';
        }, 1500);
      }

    } catch (err) {
      console.error(err);
      showReservationNotification('An error occurred while creating reservation', true);
    }
  });
}

// Update reserve button click to reset patron ID field
if (reserveBtn && reservationModal) {
  reserveBtn.addEventListener('click', () => {
    reservationModal.style.display = 'flex';
    reservationModal.style.opacity = '1';
    reservationModal.style.visibility = 'visible';

    // Reset patron ID input when opening modal
    const patronIdInput = document.getElementById('reserve-patron-id');
    if (patronIdInput) {
      patronIdInput.value = '';
    }
  });
}

  // === Make similar books clickable (FIXED - Title-based URLs) ===
  const similarBooks = document.querySelectorAll('.similar-book');

  similarBooks.forEach(book => {
    book.addEventListener('click', function() {
      const bookTitle = this.querySelector('.similar-book-title').textContent.trim();

      if (bookTitle) {
        // Use the same URL structure as your current page - title-based
        window.location.href = `/BookHigh/${encodeURIComponent(bookTitle)}`;
      }
    });

    // Add hover effects for better UX
    book.style.cursor = 'pointer';
    book.style.transition = 'transform 0.2s ease, box-shadow 0.2s ease';

    book.addEventListener('mouseenter', function() {
      this.style.transform = 'translateY(-2px)';
      this.style.boxShadow = '0 4px 8px rgba(0,0,0,0.2)';
    });

    book.addEventListener('mouseleave', function() {
      this.style.transform = 'translateY(0)';
      this.style.boxShadow = 'none';
    });
  });
});

// === AUTO-FILL COMMENT NAME ===
const currentUserName = "{{ auth()->user()->name ?? '' }}";
const commentNameInput = document.getElementById('comment-name');

// Auto-fill the comment name with current user's name
if (commentNameInput && currentUserName) {
    commentNameInput.value = currentUserName;
}

// Update add comment button to ensure name is filled
if (addCommentBtn && commentModal) {
  addCommentBtn.addEventListener('click', () => {
    console.log('Add comment button clicked');
    // Reset validation error when opening modal
    if (commentValidationError) {
      commentValidationError.classList.remove('show');
    }

    // Ensure name field is filled with current user's name
    if (commentNameInput && currentUserName) {
        commentNameInput.value = currentUserName;
    }

    commentModal.style.display = 'flex';
    commentModal.style.opacity = '1';
    commentModal.style.visibility = 'visible';
  });
}
</script>
</body>
</html>
