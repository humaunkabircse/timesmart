<div class="card mt-4">
    <div class="card-header bg-light-subtle d-flex align-items-center">
        <h5 class="card-title mb-0 flex-grow-1">SEO Meta Tags (Optional)</h5>
        <div class="flex-shrink-0">
            <button class="btn btn-sm btn-info" type="button" data-bs-toggle="collapse" data-bs-target="#seoCollapse"
                aria-expanded="false" aria-controls="seoCollapse">
                <i class="ri-seo-line me-1"></i> Toggle SEO Fields
            </button>
        </div>
    </div>
    <div class="collapse" id="seoCollapse">
        <div class="card-body">
            <div class="row">
                <!-- General SEO -->
                <div class="col-md-12 mb-3">
                    <label for="seo_title" class="form-label">Meta Title</label>
                    <input type="text" class="form-control" id="seo_title" name="seo[title]"
                        value="{{ old('seo.title', $model->seo->title ?? '') }}" placeholder="Custom meta title...">
                    <small class="text-muted">If empty, the item name will be used.</small>
                </div>
                <div class="col-md-12 mb-3">
                    <label for="seo_description" class="form-label">Meta Description</label>
                    <textarea class="form-control" id="seo_description" name="seo[description]" rows="3"
                        placeholder="Custom meta description...">{{ old('seo.description', $model->seo->description ?? '') }}</textarea>
                </div>
                <div class="col-md-12 mb-3">
                    <label for="seo_keywords" class="form-label">Meta Keywords</label>
                    <input type="text" class="form-control" id="seo_keywords" name="seo[keywords]"
                        value="{{ old('seo.keywords', $model->seo->keywords ?? '') }}"
                        placeholder="keywords, separated, by, comma">
                </div>

                <hr my-3>

                <!-- OG & Twitter -->
                <div class="col-md-6 mb-3">
                    <label for="seo_og_title" class="form-label">OG Title</label>
                    <input type="text" class="form-control" id="seo_og_title" name="seo[og_title]"
                        value="{{ old('seo.og_title', $model->seo->og_title ?? '') }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="seo_twitter_title" class="form-label">Twitter Title</label>
                    <input type="text" class="form-control" id="seo_twitter_title" name="seo[twitter_title]"
                        value="{{ old('seo.twitter_title', $model->seo->twitter_title ?? '') }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="seo_og_description" class="form-label">OG Description</label>
                    <textarea class="form-control" id="seo_og_description" name="seo[og_description]"
                        rows="2">{{ old('seo.og_description', $model->seo->og_description ?? '') }}</textarea>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="seo_twitter_description" class="form-label">Twitter Description</label>
                    <textarea class="form-control" id="seo_twitter_description" name="seo[twitter_description]"
                        rows="2">{{ old('seo.twitter_description', $model->seo->twitter_description ?? '') }}</textarea>
                </div>
            </div>
        </div>
    </div>
</div>