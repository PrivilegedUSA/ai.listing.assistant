jQuery(function ($) {
    const $panel = $('.apla-panel');

    if (!$panel.length) {
        return;
    }

    let mediaFrame = null;

    const setStatus = function (message, type) {
        const $status = $panel.find('.apla-status');
        $status.removeClass('apla-status-error apla-status-success apla-status-working');

        if (!message) {
            $status.empty();
            return;
        }

        if (type) {
            $status.addClass('apla-status-' + type);
        }

        $status.text(message);
    };

    const formatAttributesForTextarea = function (attributes) {
        if (!Array.isArray(attributes) || !attributes.length) {
            return '';
        }

        return attributes.map(function (attribute) {
            const name = attribute && attribute.name ? String(attribute.name) : '';
            const options = attribute && Array.isArray(attribute.options) ? attribute.options : [];

            if (!name || !options.length) {
                return '';
            }

            return name + ': ' + options.join(' | ');
        }).filter(Boolean).join('\n');
    };

    const parseAttributesFromTextarea = function (value) {
        return String(value || '').split(/\r?\n/).map(function (line) {
            const trimmed = String(line || '').trim();

            if (!trimmed || trimmed.indexOf(':') === -1) {
                return null;
            }

            const parts = trimmed.split(':');
            const name = String(parts.shift() || '').trim();
            const optionsPart = parts.join(':').trim();
            const options = optionsPart.split('|').map(function (option) {
                return String(option || '').trim();
            }).filter(Boolean);

            if (!name || !options.length) {
                return null;
            }

            return {
                name: name,
                options: options
            };
        }).filter(Boolean);
    };

    const fillPreview = function (preview) {
        $panel.find('.apla-preview-title').val(preview.title || '');
        $panel.find('.apla-preview-short').val(preview.short_description || '');
        $panel.find('.apla-preview-long').val(preview.long_description || '');
        $panel.find('.apla-preview-bullets').val(Array.isArray(preview.bullet_highlights) ? preview.bullet_highlights.join('\n') : '');
        $panel.find('.apla-preview-tags').val(Array.isArray(preview.tags) ? preview.tags.join(', ') : '');
        $panel.find('.apla-preview-attributes').val(formatAttributesForTextarea(preview.attributes || []));
        $panel.find('.apla-preview-category').val(preview.category_suggestion || '');
        $panel.find('.apla-preview-seo-meta').val(preview.seo_meta_description || '');
        $panel.find('.apla-preview-sku-ideas').val(Array.isArray(preview.sku_ideas) ? preview.sku_ideas.join('\n') : '');

        const price = preview.price_suggestion || {};
        $panel.find('.apla-preview-price-low').val(price.low || '');
        $panel.find('.apla-preview-price-target').val(price.target || '');
        $panel.find('.apla-preview-price-high').val(price.high || '');
        $panel.find('.apla-preview-price-reasoning').val(price.reasoning || '');

        updateHiddenPriceValues();
        $panel.find('.apla-preview').removeClass('apla-hidden');
    };

    const clearPreview = function () {
        $panel.find('.apla-preview-title').val('');
        $panel.find('.apla-preview-short').val('');
        $panel.find('.apla-preview-long').val('');
        $panel.find('.apla-preview-bullets').val('');
        $panel.find('.apla-preview-tags').val('');
        $panel.find('.apla-preview-attributes').val('');
        $panel.find('.apla-preview-category').val('');
        $panel.find('.apla-preview-seo-meta').val('');
        $panel.find('.apla-preview-sku-ideas').val('');
        $panel.find('.apla-preview-price-low').val('');
        $panel.find('.apla-preview-price-target').val('');
        $panel.find('.apla-preview-price-high').val('');
        $panel.find('.apla-preview-price-reasoning').val('');
        $panel.find('.apla-category-suggestion-hidden').val('');
        $panel.find('.apla-price-low-hidden').val('');
        $panel.find('.apla-price-target-hidden').val('');
        $panel.find('.apla-price-high-hidden').val('');
        $panel.find('.apla-price-reasoning-hidden').val('');
        $panel.find('.apla-bullet-highlights-hidden').val('');
        $panel.find('.apla-attribute-suggestions-hidden').val('');
        $panel.find('.apla-seo-meta-hidden').val('');
        $panel.find('.apla-sku-ideas-hidden').val('');
        $panel.find('.apla-preview').addClass('apla-hidden');
    };

    const setTitleContent = function (content) {
        const value = String(content || '');
        const $title = $('#title');
        const $prompt = $('#title-prompt-text');

        $title.val(value).trigger('input').trigger('change').trigger('keyup');

        if ($prompt.length) {
            if (value.trim()) {
                $prompt.hide();
            } else {
                $prompt.show();
            }
        }
    };

    const setEditorContent = function (content) {
        if (typeof window.tinyMCE !== 'undefined' && window.tinyMCE.get('content')) {
            window.tinyMCE.get('content').setContent(content);
        }

        $('#content').val(content);
    };

    const setShortDescriptionContent = function (content) {
        if (typeof window.tinyMCE !== 'undefined' && window.tinyMCE.get('excerpt')) {
            window.tinyMCE.get('excerpt').setContent(content);
        }

        $('#excerpt').val(content);
        $('textarea[name="excerpt"]').val(content);
    };

    const applyTagsToPage = function (tagsValue) {
        const tags = String(tagsValue || '').trim();

        if (!tags) {
            return;
        }

        $('#tax-input-product_tag').val(tags);

        if ($('#new-tag-product_tag').length && !$('#new-tag-product_tag').val()) {
            $('#new-tag-product_tag').val(tags);
        }
    };

    const normalizeTermValue = function (value) {
        return String(value || '')
            .toLowerCase()
            .replace(/&/g, 'and')
            .replace(/[^a-z0-9]+/g, ' ')
            .trim();
    };

    const applyCategoryToPage = function (categoryName) {
        const desired = normalizeTermValue(categoryName);

        $panel.find('.apla-category-suggestion-hidden').val(categoryName || '');

        if (!desired) {
            return null;
        }

        let matched = false;

        $('#taxonomy-product_cat input[type="checkbox"]').each(function () {
            const $checkbox = $(this);
            const $label = $checkbox.closest('label');
            const labelText = normalizeTermValue($label.text());

            if (labelText === desired) {
                $checkbox.prop('checked', true).trigger('change');
                $checkbox.parents('li').children('label').find('input[type="checkbox"]').prop('checked', true);
                matched = true;
            }
        });

        return matched;
    };

    const updateHiddenPriceValues = function () {
        $panel.find('.apla-price-low-hidden').val($panel.find('.apla-preview-price-low').val());
        $panel.find('.apla-price-target-hidden').val($panel.find('.apla-preview-price-target').val());
        $panel.find('.apla-price-high-hidden').val($panel.find('.apla-preview-price-high').val());
        $panel.find('.apla-price-reasoning-hidden').val($panel.find('.apla-preview-price-reasoning').val());
    };

    const updateHiddenBulletValues = function () {
        $panel.find('.apla-bullet-highlights-hidden').val($panel.find('.apla-preview-bullets').val());
    };

    const updateHiddenAttributeValues = function () {
        const attributes = parseAttributesFromTextarea($panel.find('.apla-preview-attributes').val());
        $panel.find('.apla-attribute-suggestions-hidden').val(JSON.stringify(attributes));
    };

    const updateHiddenSeoMetaValue = function () {
        $panel.find('.apla-seo-meta-hidden').val($panel.find('.apla-preview-seo-meta').val());
    };

    const updateHiddenSkuIdeasValue = function () {
        $panel.find('.apla-sku-ideas-hidden').val($panel.find('.apla-preview-sku-ideas').val());
    };

    const maybeApplySuggestedSkuToPage = function (value) {
        const currentSku = String($('#_sku').val() || '').trim();

        if (currentSku) {
            return;
        }

        const firstSku = String(value || '').split(/\r?\n/).map(function (line) {
            return String(line || '').trim();
        }).filter(Boolean)[0] || '';

        if (!firstSku) {
            return;
        }

        $('#_sku').val(firstSku).trigger('input').trigger('change');
    };

    const buildBulletBlock = function (value) {
        const lines = String(value || '').split(/\r?\n/).map(function (line) {
            return String(line || '').trim();
        }).filter(Boolean);

        if (!lines.length) {
            return '';
        }

        return lines.map(function (line) {
            return '- ' + line.replace(/^-+\s*/, '');
        }).join('\n');
    };

    const appendBulletHighlightsToEditor = function (value) {
        const bulletBlock = buildBulletBlock(value);

        if (!bulletBlock) {
            return;
        }

        const currentContent = String($('#content').val() || '');
        const nextContent = currentContent.trim() ? currentContent.replace(/\s+$/, '') + '\n\n' + bulletBlock : bulletBlock;

        setEditorContent(nextContent);
    };

    const updateCustomImagePreview = function () {
        const imageUrl = $panel.find('#apla-custom-image-url').val();
        const $preview = $panel.find('.apla-custom-image-preview');
        const $remove = $panel.find('.apla-remove-image-button');

        if (imageUrl) {
            $preview.find('img').attr('src', imageUrl);
            $preview.removeClass('apla-hidden');
            $remove.removeClass('apla-hidden');
        } else {
            $preview.find('img').attr('src', '');
            $preview.addClass('apla-hidden');
            $remove.addClass('apla-hidden');
        }
    };

    const hasAnyImageSource = function () {
        const customImage = String($panel.find('#apla-custom-image-url').val() || '').trim();
        const featuredImageId = $('#_thumbnail_id').val();
        const featuredPreview = $('#postimagediv img').length > 0;

        return !!customImage || (!!featuredImageId && featuredImageId !== '-1') || featuredPreview;
    };

    const movePanelIntoPreferredSpot = function () {
        const $metabox = $('#apla_ai_listing_assistant');
        const $submitDiv = $('#submitdiv');
        const $imageDiv = $('#postimagediv');

        if (!$metabox.length || !$submitDiv.length) {
            return;
        }

        if ($imageDiv.length) {
            $metabox.insertBefore($imageDiv);
            return;
        }

        $metabox.insertAfter($submitDiv);
    };

    const maybeApplyCustomImageToProduct = function () {
        const shouldApply = $panel.find('.apla-apply-custom-image').is(':checked');
        const imageId = parseInt($panel.find('#apla-custom-image-id').val(), 10) || 0;

        if (!shouldApply || !imageId) {
            return;
        }

        if (typeof wp !== 'undefined' && wp.media && wp.media.featuredImage && typeof wp.media.featuredImage.set === 'function') {
            wp.media.featuredImage.set(imageId);
            return;
        }

        $('#_thumbnail_id').val(imageId);
    };

    $panel.on('click', '.apla-select-image-button', function (event) {
        event.preventDefault();

        if (mediaFrame) {
            mediaFrame.open();
            return;
        }

        mediaFrame = wp.media({
            title: aplaAdmin.i18n.selectImage,
            button: {
                text: aplaAdmin.i18n.useImage
            },
            library: {
                type: 'image'
            },
            multiple: false
        });

        mediaFrame.on('select', function () {
            const attachment = mediaFrame.state().get('selection').first().toJSON();
            $panel.find('#apla-custom-image-id').val(attachment.id || '');
            $panel.find('#apla-custom-image-url').val(attachment.url || '');
            movePanelIntoPreferredSpot();
            updateCustomImagePreview();
        });

        mediaFrame.open();
    });

    $panel.on('click', '.apla-remove-image-button', function (event) {
        event.preventDefault();
        $panel.find('#apla-custom-image-id').val('');
        $panel.find('#apla-custom-image-url').val('');
        movePanelIntoPreferredSpot();
        updateCustomImagePreview();
    });

    $('.apla-generate-button').on('click', function () {
        const productId = parseInt($panel.data('product-id'), 10) || 0;
        const customImageId = $panel.find('#apla-custom-image-id').val();
        const customImageUrl = $panel.find('#apla-custom-image-url').val();

        if (!hasAnyImageSource()) {
            setStatus(aplaAdmin.i18n.missingImage, 'error');
            return;
        }

        setStatus(aplaAdmin.i18n.generating, 'working');

        $.post(aplaAdmin.ajaxUrl, {
            action: 'apla_generate_draft',
            nonce: aplaAdmin.nonce,
            product_id: productId,
            custom_image_id: customImageId,
            custom_image_url: customImageUrl,
            notes: $('#apla-notes').val(),
            brand: $('#apla-brand').val(),
            size: $('#apla-size').val(),
            condition: $('#apla-condition').val(),
            tone: $('#apla-tone').val(),
            cost: $('#apla-cost').val()
        }).done(function (response) {
            if (!response.success || !response.data || !response.data.preview) {
                setStatus(aplaAdmin.i18n.error, 'error');
                return;
            }

            fillPreview(response.data.preview);
            setStatus('', '');
        }).fail(function (xhr) {
            const message = xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message
                ? xhr.responseJSON.data.message
                : aplaAdmin.i18n.error;

            setStatus(message, 'error');
        });
    });

    $('.apla-apply-button').on('click', function () {
        const fields = [];
        const hasPreviewContent = [
            $panel.find('.apla-preview-title').val(),
            $panel.find('.apla-preview-short').val(),
            $panel.find('.apla-preview-long').val(),
            $panel.find('.apla-preview-price-low').val(),
            $panel.find('.apla-preview-price-target').val(),
            $panel.find('.apla-preview-price-high').val(),
            $panel.find('.apla-preview-price-reasoning').val()
        ].some(function (value) {
            return String(value || '').trim() !== '';
        });

        if (!hasPreviewContent) {
            setStatus(aplaAdmin.i18n.nothingToApply, 'error');
            return;
        }

        $panel.find('.apla-apply-field:checked').each(function () {
            fields.push($(this).data('field'));
        });

        if (!fields.length) {
            setStatus(aplaAdmin.i18n.selectField, 'error');
            return;
        }

        if (fields.includes('title')) {
            setTitleContent($panel.find('.apla-preview-title').val());
        }

        if (fields.includes('short_description')) {
            setShortDescriptionContent($panel.find('.apla-preview-short').val());
        }

        if (fields.includes('long_description')) {
            setEditorContent($panel.find('.apla-preview-long').val());
        }

        if (fields.includes('bullet_highlights')) {
            updateHiddenBulletValues();

            if (!fields.includes('long_description')) {
                appendBulletHighlightsToEditor($panel.find('.apla-preview-bullets').val());
            } else {
                const bulletBlock = buildBulletBlock($panel.find('.apla-preview-bullets').val());
                if (bulletBlock) {
                    setEditorContent(String($panel.find('.apla-preview-long').val() || '').replace(/\s+$/, '') + '\n\n' + bulletBlock);
                }
            }
        } else {
            $panel.find('.apla-bullet-highlights-hidden').val('');
        }

        if (fields.includes('tags')) {
            applyTagsToPage($panel.find('.apla-preview-tags').val());
        }

        if (fields.includes('attributes')) {
            updateHiddenAttributeValues();
        } else {
            $panel.find('.apla-attribute-suggestions-hidden').val('');
        }

        updateHiddenPriceValues();

        maybeApplyCustomImageToProduct();

        setStatus(aplaAdmin.i18n.saved, 'success');
    });

    $panel.on('click', '.apla-clear-preview-button', function (event) {
        event.preventDefault();
        clearPreview();
        setStatus(aplaAdmin.i18n.previewCleared, 'success');
    });

    movePanelIntoPreferredSpot();
    updateCustomImagePreview();
});
