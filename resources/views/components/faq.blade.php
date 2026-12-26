<div class="block block-mode-hidden faq-admin-block">
    <div class="block-header block-header-default">
        <button type="button" class="btn-block-option pl-0 pr-2" data-toggle="block-option" data-action="content_toggle">
            <i class="si si-arrow-up"></i>
        </button>
        <h3 class="block-title">@lang('a.faq_title') <small>(@lang('a.notrequired'))</small></h3>
    </div>
    <div class="block-content">
        <p class="text-muted small">@lang('a.faq_optional')</p>

        <ul class="nav nav-tabs nav-tabs-block mb-3" role="tablist">
            @foreach($languages as $language)
                <li class="nav-item">
                    <a class="nav-link {{ $language->is_main == true ? 'active' : '' }}" href="#faq-tab-{{ $language->short }}" data-toggle="tab">
                        {{ $language->name }}
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="tab-content">
            @foreach($languages as $language)
                @php
                    $localeItems = isset($faq[$language->short]) && count($faq[$language->short])
                        ? $faq[$language->short]
                        : [null];
                @endphp
                <div class="tab-pane {{ $language->is_main == true ? 'active' : '' }}" id="faq-tab-{{ $language->short }}" role="tabpanel">
                    <div class="faq-locale-list" id="faq-list-{{ $language->short }}" data-next-index="{{ count($localeItems) }}">
                        @foreach($localeItems as $index => $item)
                            <div class="faq-item-row border rounded p-3 mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <strong>@lang('a.faq_question') #{{ $index + 1 }}</strong>
                                    <div>
                                        <button type="button" class="btn btn-sm btn-light" onclick="moveFaqRow(this, 'up')" title="@lang('a.faq_up')">↑</button>
                                        <button type="button" class="btn btn-sm btn-light" onclick="moveFaqRow(this, 'down')" title="@lang('a.faq_down')">↓</button>
                                        <button type="button" class="btn btn-sm btn-danger" onclick="removeFaqRow(this)" title="@lang('a.faq_remove')">&times;</button>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>@lang('a.faq_question') ({{ $language->name }})</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        name="faq[{{ $language->short }}][question][{{ $index }}]"
                                        value="{{ $item ? $item->question : '' }}"
                                        maxlength="500">
                                </div>
                                <div class="form-group mb-2">
                                    <label>@lang('a.faq_answer') ({{ $language->name }})</label>
                                    <textarea
                                        class="form-control faq-answer"
                                        name="faq[{{ $language->short }}][answer][{{ $index }}]"
                                        rows="5">{{ $item ? $item->answer : '' }}</textarea>
                                </div>
                                <div class="custom-control custom-switch">
                                    <input type="hidden" name="faq[{{ $language->short }}][is_active][{{ $index }}]" value="0">
                                    <input
                                        type="checkbox"
                                        class="custom-control-input"
                                        id="faq-active-{{ $language->short }}-{{ $index }}"
                                        name="faq[{{ $language->short }}][is_active][{{ $index }}]"
                                        value="1"
                                        {{ !$item || $item->is_active ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="faq-active-{{ $language->short }}-{{ $index }}">@lang('a.faq_active')</label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <button
                        type="button"
                        class="btn btn-sm btn-primary"
                        onclick="addFaqRow('{{ $language->short }}')">+ @lang('a.faq_add_question')</button>
                </div>
            @endforeach
        </div>
    </div>
</div>
