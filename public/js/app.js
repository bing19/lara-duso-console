jQuery('#add-news-category-submitter').click(function(){
	$('.add-news-cated-container').addClass('block');
	$('.add-news-cated-container').addClass('block-mode-loading');
	let name = $('#add-news-category-custom').val();
	let is_checked = $('#add-news-category-is-active').attr('checked');
	let check;

	if (typeof is_checked !== typeof undefined && is_checked !== false) {
		check = '';
	}else{
		check = 'selected';
	}

	$.get("/news/store/cat/"+ name, function(data) {
		$('#news_ids').append('<option value="'+ data +'" ' + check + '>' + name + '</option>');
		$('#add-news-category-custom').val('');
		$('.add-news-cated-container').removeClass('block-mode-loading');
		$('.add-news-cated-container').removeClass('block');
	});
});


$('body').on('click', function (e) {
    $('[data-toggle="popover"]').each(function () {
        //the 'is' for buttons that trigger popups
        //the 'has' for icons within a button that triggers a popup
        if (!$(this).is(e.target) && $(this).has(e.target).length === 0 && $('.popover').has(e.target).length === 0) {
            $(this).popover('hide');
        }
    });
});

function changeWhereToGetPics(color, folder){
	if (color == 'text-info') {
		$('#selector-text-info').show();
		$('#selector-text-primary').hide();
		$('#selector-text-warning').hide();
	}
	if (color == 'text-primary') {
		$('#selector-text-info').hide();
		$('#selector-text-primary').show();
		$('#selector-text-warning').hide();
	}
	if (color == 'text-warning') {
		$('#selector-text-info').hide();
		$('#selector-text-primary').hide();
		$('#selector-text-warning').show();
	}
}

dragula([document.querySelector('#drag-landing')], {
	isContainer: function (el) {
		return false; 
	},
	moves: function (el, source, handle, sibling) {
		return true; 
	},
	accepts: function (el, target, source, sibling) {
		draggerIndexes();
		return true; 
	},
	invalid: function (el, handle) {
		return false; 
	},
	direction: 'horizontal',
	copy: false,
	copySortSource: true,
	revertOnSpill: false,
	removeOnSpill: false,
	mirrorContainer: document.body,
	ignoreInputTextSelection: true
});

function draggerIndexes()
{
	$('#drag-landing .card-block').each(function(){
		$(this).attr('data-getter', $(this).index());
	})
}

$(document).ready(function(){
	draggerIndexes();
});

$('a.select-block').click(function(){
	if ($('#drag-landing').hasClass('nothing')) {
		$('#drag-landing').removeClass('nothing');
		$('#drag-landing').html('');
	}else{
		if ($('#drag-landing').is(':empty')) {
			$('#drag-landing').addClass('nothing');
			$('#drag-landing').html('<img src="/blocks/landing-nothing.png" style="width: 90%;opacity: 0.7;">');
		}
	}
	$('.prepareLandingJson').removeClass('btn-success').addClass('btn-info');
	let component = $(this).data('component');
	$.post("/products/landing/new/block/" + component, {_token: $('[name="csrf-token"]').attr('content')}, function(data) {
		$("#drag-elements").append(data);
	});
})

function searchProducts(){
	if ($('#q').val() !== '') {
		window.location.href = '/products/search/' + $('#q').val()
	}
}

function modalMediaLanding(fTarget, IdValTarget, InputValTarget){
    $('#modal-media-gallery').modal('show');

    $.get("/render-media-gallery/" + fTarget, function(data) {
        if (data.length === 0) {
            $("#media-gallery").html('');
            $('#media-gallery').append('<p>' + $('meta[name="no-files-found"]').attr('content') + '</p>');
        }else{
            $("#media-gallery").html('');
            $.each(data, function( index, value ) {
                $('#media-gallery').append('<div class="gallery-image" data-dismiss="modal" onclick="galleryImageSelectLanding(`' + IdValTarget + '`, `' + InputValTarget + '`, `' + value + '`);" style="background: url(' + value + '); background-size: cover; background-position: center;"></div>');
            });
        }
	});
}

function galleryImageSelectLanding(id, inp, img){
    $(id).css('background', 'url(' + img + ') no-repeat center').css('background-size', 'cover');
    $(inp).val(img);
};

function prepareLandingJson(e){
	let ids = getLandingIds();
	ids = prepareLandingJsonStr(ids);
	$(e).removeClass('btn-info').addClass('btn-success');
	$('input[name="landing_json"]').val(JSON.stringify(ids))
}

setInterval(function(){
	prepareLandingJson('.prepareLandingJson')
}, 2500)

function getLandingIds(){
	let ids = [];
	$('#drag-elements > div[draggable="true"]').each(function(){
		ids.push($(this).data('block'));
	});
	return ids;
}

function prepareLandingJsonStr(el){
	let vals = [];
	$.each(el, function(i, val){
		vals[i] = {
			input:$(`#${val}-input`).val(), 
			head_ru:$(`#${val}-head-ru`).val(), 
			head_ua:$(`#${val}-head-ua`).val(),
			subhead_ru:$(`#${val}-subhead-ru`).val(),
			subhead_ua:$(`#${val}-subhead-ua`).val(),
			block_id:$(`#${val}-id`).val(),
			fixed_height:$(`#${val}-fixed-height`).val(),
			bg_color:$(`#${val}-bg-color`).val(),
			text_color:$(`#${val}-text-color`).val()
		};
	});
	return vals;
}

function addNewCharacteristic(langs, names, txt1, txt2){
	let characteristic = '';
	characteristic += '<li class="char-list-item mb-2"><a class="remove-charact" onclick="$(this).parent().remove()">&times;</a>';

	$.each(langs, function(i, lang){
		characteristic += '<div class="pl-3 pr-3 pb-3 pt-2" style="border-radius: 4px; background: #f1f1f1">';
		characteristic += '<label class="form-control-label"><small>'+ names[i] +'</small></label>';
		characteristic += '<div class="row">';

		characteristic += '<div class="col-12 col-md-5"><input required type="text" name="charsname_'+lang+'[]" class="form-control form-control-sm" placeholder="'+txt1+'"></div>';
		characteristic += '<div class="col-12 col-md-7"><input required type="text" name="charsval_'+lang+'[]" class="form-control form-control-sm" placeholder="'+txt2+'"></div>';

		characteristic += '</div>';
		characteristic += '</div>';
	});

	characteristic += '</li>';

	$('#chars-listing').append(characteristic);
}

$("#silent_search").keyup(function(){
	let before = $(this).val();

	setTimeout(function(){
		let now = $("#silent_search").val();

		if (now == '') {
			$('#silent_searchresults').html('');
		}
		
		if (now == before) {
			if (now.length > 1) {
				$.post("/live-search/" + now, {_token: window.Laravel.csrfToken},
					function(d){
						if (d.length > 0) {
							$('#silent_searchresults').html('');
							$.each(d, function(i, e){
								let result = '';
								result += '<div class="livesearch-result-block">';
								result += '<a href="javascript:;" onclick="funcAddToList(`'+e.id+'`, `' + e.currency + '`, `' + e.title + '`, `' + e.price + '`)">';
								result += '<img src="' + e.avatar_cube + '" width="40">';
								result += '<div class="livesearch-result-block-inner">';
								result += '<div class="name">' + e.title;
								result += '</div>';
								result += '<div class="price" style="">' + e.price + ' ' + e.currency + '</div>';
								result += '</div>';
								result += '</a>';
								result += '</div>';

								$('#silent_searchresults').append(result);
							})
                        } else {
                        	let nf = $('#silent_searchresults').data('nothing');
							$('#silent_searchresults').html('<div class="data-nothing">' + nf + '</div>');
                        }
					}
				);
			}
		}
		return;
	}, 400)
})

$("#silent_search2").keyup(function(){
	let before = $(this).val();

	setTimeout(function(){
		let now = $("#silent_search2").val();

		if (now == '') {
			$('#silent_searchresults2').html('');
		}
		
		if (now == before) {
			if (now.length > 1) {
				$.post("/live-search/" + now, {_token: window.Laravel.csrfToken},
					function(d){
						if (d.length > 0) {
							$('#silent_searchresults2').html('');
							$.each(d, function(i, e){
								let result = '';
								result += '<div class="livesearch-result-block">';
								result += '<a href="javascript:;" onclick="funcAddToList2(`'+e.id+'`, `' + e.currency + '`, `' + e.title + '`, `' + e.price + '`)">';
								result += '<img src="' + e.avatar_cube + '" width="40">';
								result += '<div class="livesearch-result-block-inner">';
								result += '<div class="name">' + e.title;
								result += '</div>';
								result += '<div class="price" style="">' + e.price + ' ' + e.currency + '</div>';
								result += '</div>';
								result += '</a>';
								result += '</div>';

								$('#silent_searchresults2').append(result);
							})
                        } else {
                        	let nf = $('#silent_searchresults2').data('nothing');
							$('#silent_searchresults2').html('<div class="data-nothing">' + nf + '</div>');
                        }
					}
				);
			}
		}
		return;
	}, 400)
})

function funcAddToList2(id, currency, title, price){
	$('#silent_searchresults2').html('');
	$("#silent_search2").val('');
	$("#silent_searchselected2").append('<span class="badge badge-info pl-2 pr-2 mr-1"><span class="pr-2" style="cursor: pointer;font-weight: 600" onclick="$(this).parent().remove()">×</span>'+title+' - <strong>'+price+' '+currency+'</strong><input type="hidden" name="variations[]" value="'+id+'"></span>');
}

function funcAddToList(id, currency, title, price){
	$('#silent_searchresults').html('');
	$("#silent_search").val('');
	$("#silent_searchselected").append('<span class="badge badge-info pl-2 pr-2 mr-1"><span class="pr-2" style="cursor: pointer;font-weight: 600" onclick="$(this).parent().remove()">×</span>'+title+' - <strong>'+price+' '+currency+'</strong><input type="hidden" name="similar[]" value="'+id+'"></span>');
}