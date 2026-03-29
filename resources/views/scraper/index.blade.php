<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>محرك جمع الدورات التعليمية - YouTube Course Scraper</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700&family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-bg: #f8fafc;
            --header-bg: #1e293b;
            --accent: #ef4444;
            --card-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
            --premium-gradient: linear-gradient(135deg, #1e293b 0%, #334155 100%);
        }

        body { font-family: 'Tajawal', sans-serif; background-color: var(--primary-bg); color: #1e293b; margin: 0; padding: 0; }
        .premium-header { background: var(--premium-gradient); padding: 20px 0 100px 0; color: white; text-align: center; }
        .header-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .yt-btn { background: #fee2e2; color: #dc2626; border: none; padding: 5px 15px; border-radius: 8px; font-weight: 700; font-size: 0.8rem; display: flex; align-items: center; gap: 8px; }

        .scraper-container { max-width: 900px; margin: -60px auto 40px auto; background: white; border-radius: 24px; padding: 40px; box-shadow: var(--card-shadow); border: 1px solid #f1f5f9; }
        .form-control { border-radius: 12px; border: 2px solid #e2e8f0; padding: 15px; transition: all 0.3s; font-size: 1rem; }
        .form-control:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1); }
        
        .btn-fetch { background-color: var(--accent); border: none; padding: 12px 40px; border-radius: 12px; color: white; font-weight: 700; transition: all 0.2s; width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px; }
        .btn-fetch:hover { background-color: #dc2626; transform: translateY(-2px); }
        .btn-stop { background: white; border: 2px solid #e2e8f0; padding: 10px; border-radius: 12px; color: #64748b; font-weight: 600; width: 100%; transition: all 0.2s; margin-top: 10px; }
        .btn-stop:hover { background: #f1f5f9; }

        .section-header { border-bottom: none; margin-bottom: 30px; }
        .filter-tabs { display: flex; gap: 10px; margin-bottom: 30px; overflow-x: auto; padding-bottom: 10px; }
        .tab-item { padding: 8px 18px; background: white; border: 2px solid #e2e8f0; border-radius: 50px; cursor: pointer; white-space: nowrap; font-weight: 600; transition: all 0.3s; color: #64748b; text-decoration: none; font-size: 0.85rem; }
        .tab-item:hover, .tab-item.active { background: var(--accent); border-color: var(--accent); color: white; }

        .course-card { background: white; border-radius: 16px; overflow: hidden; box-shadow: var(--card-shadow); height: 100%; transition: all 0.3s; border: 1px solid #f1f5f9; }
        .course-card:hover { transform: translateY(-5px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); border-color: var(--accent); }
        .card-image-wrapper { position: relative; aspect-ratio: 16/9; }
        .badge-vcount { position: absolute; top: 12px; left: 12px; background: #dc2626; color: white; padding: 3px 10px; border-radius: 6px; font-size: 0.65rem; font-weight: 700; }
        .badge-dur { position: absolute; bottom: 12px; right: 12px; background: rgba(0, 0, 0, 0.7); color: white; padding: 3px 8px; border-radius: 4px; font-size: 0.65rem; font-weight: 600; }

        .card-title { font-size: 0.95rem; font-weight: 700; line-height: 1.5; margin-bottom: 8px; color: #1e293b; height: 2.8rem; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; }
        .card-meta { display: flex; align-items: center; gap: 6px; margin-bottom: 15px; color: #64748b; font-size: 0.75rem; }
        .card-footer { display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #f1f5f9; padding-top: 12px; margin-top: auto; }
        .badge-cat { background: #fef2f2; color: #dc2626; padding: 2px 10px; border-radius: 6px; font-size: 0.7rem; font-weight: 700; }
        .card-views { color: #94a3b8; font-size: 0.7rem; }

        .spinner-border-sm { display: none; margin-left: 8px; }
        .loading .spinner-border-sm { display: inline-block; }

        .hover-opacity-100 { opacity: 0; transition: opacity 0.3s ease; }
        .course-card:hover .hover-opacity-100 { opacity: 1; }
        .transition-all { transition: all 0.3s ease; }
    </style>
</head>
<body>

    <header class="premium-header">
        <div class="container">
            <div class="header-top">
                <div class="yt-btn">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                    <span>YouTube Course Scraper</span>
                </div>
                <div class="text-white-50 small">أداة جمع الدورات التعليمية</div>
            </div>
            <h1 class="fw-bold mb-3">جمع الدورات التعليمية من يوتيوب</h1>
            <p class="text-white-50">أدخل التصنيفات واضغط ابدأ - النظام سيجمع الدورات تلقائياً باستخدام الذكاء الاصطناعي</p>
        </div>
    </header>

    <div class="container">
        <div class="scraper-container">
            <div class="row">
                <div class="col-md-9">
                    <label class="form-label fw-bold mb-3">أدخل التصنيفات (كل تصنيف في سطر جديد)</label>
                    <textarea id="categoriesInput" class="form-control" rows="5" placeholder="Marketing&#10;Programming&#10;Graphic Design&#10;Business&#10;Engineering"></textarea>
                </div>
                <div class="col-md-3 d-flex flex-column justify-content-end">
                    <button id="startBtn" class="btn-fetch">
                        <span class="spinner-border spinner-border-sm"></span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="white"><path d="M8 5v14l11-7z"/></svg>
                        ابدأ الجمع
                    </button>
                    <button id="stopBtn" class="btn-stop">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" style="vertical-align: middle; margin-left: 5px;"><path d="M6 6h12v12H6z"/></svg>
                        إيقاف
                    </button>
                </div>
            </div>
            <div id="statusAlert" class="alert d-none mt-3 py-2"></div>
        </div>

        <section class="mb-5">
            <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-3">
                <div>
                    <h3 class="fw-bold mb-1">الدورات المكتشفة</h3>
                    <p class="text-muted small mb-0">تم العثور على {{ $totalCount }} دورة في {{ $categoriesWithCounts->count() }} تصنيفات</p>
                </div>
                <div style="min-width: 300px;">
                    <form action="{{ route('scraper.index') }}" method="GET" class="input-group">
                        <input type="hidden" name="category" value="{{ request('category', 'All') }}">
                        <input type="text" name="search" class="form-control py-2 shadow-none border-end-0" placeholder="بحث في الدورات المخزنة..." value="{{ request('search') }}">
                        <button class="btn btn-outline-secondary border-start-0" type="submit">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                        </button>
                    </form>
                </div>
            </div>

            <div class="filter-tabs">
                <a href="{{ route('scraper.index', ['category' => 'All', 'search' => request('search')]) }}" class="tab-item {{ request('category') == 'All' || !request('category') ? 'active' : '' }}">
                    الكل ({{ $totalCount }})
                </a>
                @foreach($categoriesWithCounts as $cat)
                    <a href="{{ route('scraper.index', ['category' => $cat->category, 'search' => request('search')]) }}" class="tab-item {{ request('category') == $cat->category ? 'active' : '' }}">
                        {{ $cat->category }} ({{ $cat->count }})
                    </a>
                @endforeach
            </div>

            @if($courses->isEmpty())
                <div class="text-center py-5 bg-white rounded-4 border">
                    <p class="text-muted">لا يوجد دورات تطابق البحث أو التصنيف المختار. ابدأ عملية الجمع لاستكشاف المحتوى.</p>
                </div>
            @else
                <div class="row g-4">
                    @foreach($courses as $course)
                        <div class="col-md-6 col-lg-3">
                            <article class="course-card d-flex flex-column h-100">
                                <div class="card-image-wrapper">
                                    <span class="badge-vcount">{{ $course->video_count }} درس</span>
                                    <img src="{{ $course->thumbnail }}" class="w-100 card-img-top h-100" style="object-fit: cover;">
                                    <span class="badge-dur">{{ $course->duration }}</span>
                                    <a href="https://www.youtube.com/playlist?list={{ $course->playlist_id }}" target="_blank" class="position-absolute top-50 start-50 translate-middle btn btn-light rounded-circle p-3 shadow-lg opacity-0 hover-opacity-100 transition-all" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="#ef4444"><path d="M8 5v14l11-7z"/></svg>
                                    </a>
                                </div>
                                <div class="p-3 d-flex flex-column flex-grow-1">
                                    <h4 class="card-title">{{ $course->title }}</h4>
                                    <div class="card-meta">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                        {{ $course->channel_name }}
                                    </div>
                                    <div class="mt-auto pt-3 border-top">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="badge-cat">{{ $course->category }}</span>
                                            <span class="card-views">{{ $course->views }}</span>
                                        </div>
                                        <a href="https://www.youtube.com/playlist?list={{ $course->playlist_id }}" target="_blank" class="btn btn-sm btn-outline-danger w-100 mt-2 rounded-pill fw-bold" style="font-size: 0.75rem;">
                                            مشاهدة الدورة الآن
                                        </a>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                <div class="mt-5 d-flex justify-content-center">
                    {{ $courses->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </section>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#startBtn').on('click', function() {
                const cats = $('#categoriesInput').val();
                if (!cats.trim()) return alert('أدخل تصنيف واحد على الأقل');

                const $btn = $(this);
                const $status = $('#statusAlert');
                
                $btn.addClass('loading').prop('disabled', true);
                $status.removeClass('d-none alert-success alert-danger').addClass('alert-info').text('جاري المعالجة...');

                $.ajax({
                    url: '{{ route("scraper.fetch") }}',
                    method: 'POST',
                    data: { categories: cats, _token: $('meta[name="csrf-token"]').attr('content') },
                    success: function(res) {
                        $status.removeClass('alert-info').addClass('alert-success').text(res.message);
                        setTimeout(() => location.reload(), 2000);
                    },
                    error: function() {
                        $status.removeClass('alert-info').addClass('alert-danger').text('حدث خطأ أثناء الاتصال بالخادم.');
                        $btn.removeClass('loading').prop('disabled', false);
                    }
                });
            });

            $('#stopBtn').on('click', function() {
                alert('تم طلب إيقاف العملية (ميزة تجريبية)');
                location.reload();
            });
        });
    </script>
</body>
</html>
