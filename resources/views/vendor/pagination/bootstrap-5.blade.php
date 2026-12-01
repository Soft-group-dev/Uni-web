@if ($paginator->hasPages())
<section id="pagination-2" class="pagination-2 section">
    <div class="container">
        <nav class="d-flex justify-content-center" aria-label="Page navigation">
            <ul>
                {{-- Previous Page --}}
                @if ($paginator->onFirstPage())
                    <li>
                        <span aria-label="Previous page" class="disabled">
                            <i class="bi bi-arrow-left"></i>
                            <span class="d-none d-sm-inline">Previous</span>
                        </span>
                    </li>
                @else
                    <li>
                        <a href="{{ $paginator->previousPageUrl() }}" aria-label="Previous page">
                            <i class="bi bi-arrow-left"></i>
                            <span class="d-none d-sm-inline">Previous</span>
                        </a>
                    </li>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($paginator->getUrlRange(1, $paginator->lastPage()) as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <li><a href="#" class="active">{{ $page }}</a></li>
                    @elseif($page == 1 || $page == $paginator->lastPage() || abs($page - $paginator->currentPage()) <= 2)
                        <li><a href="{{ $url }}">{{ $page }}</a></li>
                    @elseif(abs($page - $paginator->currentPage()) == 3)
                        <li class="ellipsis">...</li>
                    @endif
                @endforeach

                {{-- Next Page --}}
                @if ($paginator->hasMorePages())
                    <li>
                        <a href="{{ $paginator->nextPageUrl() }}" aria-label="Next page">
                            <span class="d-none d-sm-inline">Next</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </li>
                @else
                    <li>
                        <span aria-label="Next page" class="disabled">
                            <span class="d-none d-sm-inline">Next</span>
                            <i class="bi bi-arrow-right"></i>
                        </span>
                    </li>
                @endif
            </ul>
        </nav>
    </div>
</section>
<style>
    /* Pagination Container */
#pagination-2 {
    padding: 2rem 0;
    background-color: #f8f9fa;
}

/* Pagination nav ul */
#pagination-2 ul {
    list-style: none;
    display: flex;
    gap: 0.5rem;
    padding: 0;
    margin: 0;
}

/* Pagination links */
#pagination-2 ul li a,
#pagination-2 ul li span {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0.5rem 0.9rem;
    border-radius: 0.35rem;
    border: 1px solid #dee2e6;
    text-decoration: none;
    color: #495057;
    font-weight: 500;
    transition: all 0.3s ease;
    min-width: 40px;
}

/* Hover effect */
#pagination-2 ul li a:hover {
    background-color: #0d6efd;
    color: #fff;
    border-color: #0d6efd;
}

/* Active page */
#pagination-2 ul li a.active {
    background-color: #0d6efd;
    color: #fff;
    border-color: #0d6efd;
    pointer-events: none;
}

/* Disabled previous/next */
#pagination-2 ul li span.disabled {
    color: #adb5bd;
    border-color: #dee2e6;
    cursor: not-allowed;
}

/* Ellipsis style */
#pagination-2 ul li.ellipsis {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0 0.5rem;
    color: #6c757d;
    font-weight: bold;
}

/* Icons spacing */
#pagination-2 ul li i {
    margin: 0 0.25rem;
}

/* Responsive: hide text on small screens */
@media (max-width: 576px) {
    #pagination-2 ul li span.d-none.d-sm-inline,
    #pagination-2 ul li a span.d-none.d-sm-inline {
        display: none !important;
    }
}

</style>
@endif
    