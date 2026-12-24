@extends('layouts.backend')

@section('content')
    @include('layouts.components.breadcrumbs')
    @include('layouts.components.alert')

    <div class="content">
        <div class="block">
            <div class="block-content">
                <form method="get" action="/products/reviews" class="mb-4">
                    <div class="row align-items-end">
                        <div class="col-md-6 col-lg-5">
                            <label for="review-search">Поиск</label>
                            <input id="review-search" type="search" name="q" class="form-control" value="{{ $search }}" placeholder="Товар, имя, email или текст">
                        </div>
                        <div class="col-md-3 col-lg-3 mt-2 mt-md-0">
                            <label for="review-status">Статус</label>
                            <select id="review-status" name="status" class="form-control">
                                <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Все</option>
                                <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>На модерации</option>
                                <option value="published" {{ $status === 'published' ? 'selected' : '' }}>Опубликованные</option>
                            </select>
                        </div>
                        <div class="col-md-3 col-lg-4 mt-2 mt-md-0 text-md-right">
                            <button type="submit" class="btn btn-primary btn-sm">Найти</button>
                            <a href="/products/reviews" class="btn btn-light btn-sm">Сбросить</a>
                            <a href="/products/reviews/new" class="btn btn-primary btn-sm">Добавить отзыв</a>
                        </div>
                    </div>
                </form>

                <form method="post" action="/products/reviews/mass" id="reviews-mass-form">
                    @csrf
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="text-muted font-size-sm">
                            Найдено: {{ $reviews->total() }}
                        </div>
                        <div class="form-inline">
                            <select name="action" class="form-control form-control-sm mr-2">
                                <option value="">Массовое действие</option>
                                <option value="publish">Утвердить</option>
                                <option value="delete">Удалить</option>
                            </select>
                            <button type="submit" class="btn btn-outline-primary btn-sm" onclick="return confirmMassReviewAction()">Применить</button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-vcenter table-hover">
                            <thead class="thead-dark">
                                <tr>
                                    <th class="text-center" style="width: 42px;">
                                        <div class="custom-control custom-checkbox custom-control-primary d-inline-block">
                                            <input type="checkbox" class="custom-control-input" id="reviews-check-all">
                                            <label class="custom-control-label" for="reviews-check-all"></label>
                                        </div>
                                    </th>
                                    <th style="width: 55px;">ID</th>
                                    <th>Товар</th>
                                    <th>Ссылка</th>
                                    <th>Автор</th>
                                    <th>Email</th>
                                    <th style="min-width: 220px;">Текст</th>
                                    <th style="width: 70px;">Оценка</th>
                                    <th style="width: 115px;">Статус</th>
                                    <th style="width: 130px;">Дата</th>
                                    <th style="width: 120px;">Действия</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($reviews as $review)
                                    @php
                                        $frontUrl = env('APP_FRONT_URL');
                                        $productUrl = ($frontUrl ? rtrim($frontUrl, '/') : '') . '/product/' . $review->link;
                                    @endphp
                                    <tr>
                                        <td class="text-center">
                                            <div class="custom-control custom-checkbox custom-control-primary d-inline-block">
                                                <input type="checkbox" class="custom-control-input review-checkbox" id="review-{{ $review->id }}" name="selected[]" value="{{ $review->id }}">
                                                <label class="custom-control-label" for="review-{{ $review->id }}"></label>
                                            </div>
                                        </td>
                                        <td>{{ $review->id }}</td>
                                        <td>
                                            @if($review->product_id)
                                                <a href="/products/edit/{{ $review->product_id }}">{{ $review->product_title ?: $review->link }}</a>
                                            @else
                                                <span class="text-muted">Товар не найден</span>
                                            @endif
                                        </td>
                                        <td><a href="{{ $productUrl }}" target="_blank" rel="noopener">{{ $review->link }}</a></td>
                                        <td>{{ $review->user_name ?: '—' }}</td>
                                        <td>{{ $review->user_email ?: '—' }}</td>
                                        <td class="text-break">{{ $review->message }}</td>
                                        <td><span class="badge badge-warning">{{ $review->stars }}/5</span></td>
                                        <td>
                                            @if((int) $review->is_active === 1)
                                                <span class="badge badge-success">Опубликован</span>
                                            @else
                                                <span class="badge badge-warning">На модерации</span>
                                            @endif
                                        </td>
                                        <td>{{ $review->created_at ? date('d.m.Y H:i', strtotime($review->created_at)) : '—' }}</td>
                                        <td>
                                            <div class="btn-group">
                                                <a class="btn btn-sm btn-light" href="/products/reviews/edit/{{ $review->id }}" title="Редактировать">
                                                    <i class="fa fa-fw fa-pencil-alt"></i>
                                                </a>
                                                @if((int) $review->is_active !== 1)
                                                    <button type="submit" class="btn btn-sm btn-light" title="Утвердить" formaction="/products/reviews/approve/{{ $review->id }}" formmethod="post" formnovalidate>
                                                        <i class="fa fa-fw fa-check text-success"></i>
                                                    </button>
                                                @endif
                                                <button type="submit" class="btn btn-sm btn-light" title="Удалить" formaction="/products/reviews/delete/{{ $review->id }}" formmethod="post" formnovalidate onclick="return confirm('Удалить этот отзыв?')">
                                                    <i class="fa fa-fw fa-times text-danger"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="11" class="text-center">Отзывов пока нет.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{ $reviews->links() }}
                </form>
            </div>
        </div>
    </div>
@endsection

@section('js_after')
    <script>
        jQuery(function () {
            $('#reviews-check-all').on('change', function () {
                $('.review-checkbox').prop('checked', this.checked);
            });
        });

        function confirmMassReviewAction() {
            var action = $('#reviews-mass-form select[name="action"]').val();
            var selected = $('.review-checkbox:checked').length;

            if (!selected) {
                alert('Выберите хотя бы один отзыв.');
                return false;
            }

            return action !== 'delete' || confirm('Удалить выбранные отзывы?');
        }
    </script>
@endsection
