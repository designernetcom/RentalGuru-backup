{{-- Custom Pagination Component --}}
@if ($paginator->hasPages())
    <nav class="advanced-pagination" role="navigation" aria-label="Pagination Navigation">
        <div class="pagination-container">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <span class="page-item disabled">
                    <span class="page-link">
                        <i class="fas fa-chevron-left"></i>
                        <span class="sr-only">Previous</span>
                    </span>
                </span>
            @else
                <a class="page-item" href="{{ $paginator->previousPageUrl() }}" rel="prev">
                    <span class="page-link">
                        <i class="fas fa-chevron-left"></i>
                        <span class="sr-only">Previous</span>
                    </span>
                </a>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <span class="page-item disabled">
                        <span class="page-link dots">{{ $element }}</span>
                    </span>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="page-item active">
                                <span class="page-link current">{{ $page }}</span>
                            </span>
                        @else
                            <a class="page-item" href="{{ $url }}">
                                <span class="page-link">{{ $page }}</span>
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a class="page-item" href="{{ $paginator->nextPageUrl() }}" rel="next">
                    <span class="page-link">
                        <i class="fas fa-chevron-right"></i>
                        <span class="sr-only">Next</span>
                    </span>
                </a>
            @else
                <span class="page-item disabled">
                    <span class="page-link">
                        <i class="fas fa-chevron-right"></i>
                        <span class="sr-only">Next</span>
                    </span>
                </span>
            @endif
        </div>

        {{-- Page Info --}}
        <div class="pagination-info">
            <select class="page-size-selector" id="pageSizeSelector" onchange="changePageSize(this.value)">
                <option value="12" {{ request('per_page') == 12 ? 'selected' : '' }}>12 per page</option>
                <option value="24" {{ request('per_page') == 24 ? 'selected' : '' }}>24 per page</option>
                <option value="48" {{ request('per_page') == 48 ? 'selected' : '' }}>48 per page</option>
                <option value="96" {{ request('per_page') == 96 ? 'selected' : '' }}>96 per page</option>
            </select>
        </div>
    </nav>

    <style>
    .advanced-pagination {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 30px 0;
        padding: 20px 0;
        border-top: 1px solid #e9ecef;
    }

    .pagination-container {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .page-item {
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .page-link {
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 40px;
        height: 40px;
        padding: 8px 12px;
        color: #6c757d;
        background: white;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .page-item:hover .page-link {
        color: #1E3A8A;
        background: #f8f9fa;
        border-color: #1E3A8A;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(40, 167, 69, 0.15);
    }

    .page-item.active .page-link {
        color: white;
        background: linear-gradient(135deg, #1E3A8A 0%, #20c997 100%);
        border-color: #1E3A8A;
        font-weight: 600;
        box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
    }

    .page-item.disabled .page-link {
        color: #adb5bd;
        background: #f8f9fa;
        border-color: #dee2e6;
        cursor: not-allowed;
        opacity: 0.6;
    }

    .page-item.disabled:hover .page-link {
        transform: none;
        box-shadow: none;
    }

    .page-link.dots {
        border: none;
        background: transparent;
        cursor: default;
    }

    .page-link.current {
        position: relative;
        overflow: hidden;
    }

    .page-link.current::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        animation: shimmer 2s infinite;
    }

    @keyframes shimmer {
        0% { left: -100%; }
        100% { left: 100%; }
    }

    .pagination-info {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .page-size-selector {
        padding: 8px 12px;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        background: white;
        color: #495057;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .page-size-selector:focus {
        outline: none;
        border-color: #1E3A8A;
        box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.1);
    }

    .sr-only {
        position: absolute;
        width: 1px;
        height: 1px;
        padding: 0;
        margin: -1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
        border: 0;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .advanced-pagination {
            flex-direction: column;
            gap: 20px;
            text-align: center;
        }

        .pagination-container {
            flex-wrap: wrap;
            justify-content: center;
            gap: 8px;
        }

        .page-link {
            min-width: 35px;
            height: 35px;
            font-size: 13px;
        }
    }

    @media (max-width: 480px) {
        .pagination-container {
            gap: 4px;
        }

        .page-link {
            min-width: 30px;
            height: 30px;
            padding: 6px 8px;
            font-size: 12px;
        }

        /* Hide some page numbers on very small screens */
        .page-item:not(.active):not(:first-child):not(:last-child):not(:nth-last-child(2)):not(:nth-child(2)) {
            display: none;
        }
    }

    /* Loading state */
    .pagination-loading .page-link {
        opacity: 0.5;
        pointer-events: none;
    }

    .pagination-loading .page-link::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 16px;
        height: 16px;
        margin: -8px 0 0 -8px;
        border: 2px solid transparent;
        border-top: 2px solid #1E3A8A;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    /* Hover effects for better UX */
    .page-item {
        position: relative;
    }

    .page-item::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, #1E3A8A, #20c997);
        opacity: 0;
        border-radius: 6px;
        transition: opacity 0.3s ease;
        z-index: -1;
    }

    .page-item:hover::before {
        opacity: 0.1;
    }

    .page-item.active::before {
        opacity: 1;
    }
    </style>

    <script>
    function changePageSize(perPage) {
        const url = new URL(window.location.href);
        url.searchParams.set('per_page', perPage);
        url.searchParams.delete('page'); // Reset to first page
        window.location.href = url.toString();
    }

    // Add smooth page transitions
    document.addEventListener('DOMContentLoaded', function() {
        const pageLinks = document.querySelectorAll('.page-item:not(.disabled) a');
        
        pageLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                // Add loading state
                const pagination = document.querySelector('.advanced-pagination');
                if (pagination) {
                    pagination.classList.add('pagination-loading');
                }

                // Add smooth transition effect
                document.body.style.transition = 'opacity 0.3s ease';
                document.body.style.opacity = '0.8';
            });
        });
    });
    </script>
@endif