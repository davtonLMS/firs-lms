@extends('layouts.HrCommunity')
@section('content')

    <div class="dasboard-top-wrapper"></div>

    <!-- Page Content  -->
    <div id="content" class="mt-md-4 px-5">
        <nav id="navbar" class="navbar navbar-expand-lg navbar-light bg-light d-none display border">
            <div class="container-fluid">
                <button id="sidebarCollapse" class="btn bg-trans d-inline-block d-lg-none ml-auto" type="button">
                    <i alt="menu" class="fas fa-align-justify text-consolidated"></i>
                </button>
            </div>
        </nav>

        <div class="row mx-lg-2 mt-5 px-lg-5">
            <div class="col-lg-8">
                <div class="d-flex">
                    <div class="col px-0">
                        <h5 class="text-green text-uppercase">{{ $pagename }}</h5>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mx-lg-2 mb-5 px-lg-5">
            <div class="col-lg-8 mx-auto pl-4">
                <div class="card--dashboard mt-4">

                    <div class="row mx-md-0 px-3">
                        <div class="col-md-12 col-12 py-3 cursor start-post" data-toggle="modal" data-target="#albums-modal">
                            <div class="px-4 p-2 bg-ash">
                                <p class="mt-1 mb-0 font-14 font-weight-500"> <i class="font-14 mr-2 fa fa-edit"></i> Start a post</p>
                            </div>
                        </div>

{{--                        <div class="col-md-2 col-2 py-3 border-right display_image_upload cursor fileinput-button" data-toggle="modal" data-target="#albums-modal" data-op="mu">--}}
{{--                            <div class="text-center">--}}
{{--                                <img src="{{ asset('hr/img/pic.svg') }}" alt="upload picture" class="mt-2" width="25">--}}
{{--                            </div>--}}
{{--                        </div>--}}

                        <div class="col-md-3 col-2 pt-1 cursor fileinput-button" data-toggle="modal" data-target="#albums-modal">
                            <p class="font-14 font-weight-500 d-flex align-items-center"><i class="fa fa-image text-green font-20 ml-3 mr-2"></i> Photo </p>
                        </div>

                        <div class="col-md-3 col-2 pt-1 cursor fileinput-button" data-toggle="modal" data-target="#albums-modal">
                            <p class="font-14 font-weight-500 d-flex align-items-center"><i  class="fab fa-youtube blog-video font-20 ml-3 mr-2"></i> Video </p>
                        </div>


                    </div>

                </div>

                <div class="card-content px-0">
                    @for($m=0; $m<count($posts); $m++)
                        @php  $item = $posts[$m]; @endphp
                        @if(is_object($item->user))
                            <div class="card--dashboard my-3">

                                <div class="row mb-4">
                                    <div class="col-md-12 my-2 pt-2">
                                        <div class="px-4 row">
                                            <div class="col-9 d-flex">
                                                <div class="mr-2">
                                                    <img src="{{ showImg($item->user->image) }}" style="width: 30px;" class="mt-1" />
                                                </div>
                                                <?php
                                                $religion = is_object($item->religion) ? $item->religion->name : '';
                                                $lives_in = is_object($item->state) ? $item->state->name : '';

                                                ?>
                                                <div class="info cursor"
                                                     data-name="{{ $item->user->firstname.' '.$item->user->lastname }}"
                                                     data-occupation="{{ $item->user->jobtitle }}"
                                                     data-industry = "{{ is_object($item->user->industry) ? $item->user->industry->name : '' }}"
                                                     data-business = "{{ $item->user->business_name }}"
                                                     data-avatar = "{{ showImg($item->user->image) }}"
                                                     data-joined = "{{ date('Y-m-d', strtotime($item->user->created_at)) }}"
                                                     data-url = "{{ url('messages?u='.$item->user->uuid) }}"
                                                     data-user='{{ $item->user->id }}'>
                                                    <p class="font-weight-bold mb-0 font-14">{{ $item->user->firstname.' '.$item->user->lastname }}</p>
                                                    <p class="font-weight-light font-14">{{ $item->created_at->diffForHumans() }}</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="px-4">
                                            <p class="font-14 font-weight-light">{{ $item->content }}</p>
                                        </div>

                                        <div class="row">
                                            <div class="col">
                                                @if(is_object($item->images))
                                                    @for($i=0; $i < count($item->images); $i++)
                                                        @if($i == 0)
                                                            <div class="col-12 img-p{{ $m + 1 }} post-image">
                                                                <a href="{{ asset($item->images[$i]->image) }}" data-lightbox="img-p{{ $m + 1 }}" class="content">
                                                                    <div class="content-overlay"></div>
                                                                    <img src="{{ asset($item->images[$i]->image) }}" class="img-fluid mt-2 comm-img" />
                                                                    <div class="content-details fadeIn-top">
                                                                        <h3>VIEW IMAGES</h3>
                                                                    </div>
                                                                </a>
                                                            </div>
                                                        @else
                                                            <div class="col-12 img-p{{ $m + 1 }} post-image">
                                                                <a href="{{ asset($item->images[$i]->image) }}" data-lightbox="img-p{{ $m + 1 }}" >
                                                                    <img class="img-fluid mt-2 comm-img" src="{{ asset($item->images[$i]->image) }}">
                                                                </a>
                                                            </div>
                                                        @endif
                                                    @endfor
                                                @endif
                                            </div>
                                        </div>

                                        <div class="like-share row my-3 px-4">
                                            <?php $like = App\Models\Like::where(['user_id'=>Auth::id(),'community_id'=>$item->id])->first();

                                            if(!is_object($like)) {
                                                $like_btn = 'fa-thumbs-up';
                                                $like_txt = 'Like';
                                            } else {
                                                $like_btn = 'fa-thumbs-down';
                                                $like_txt = 'Unlike';
                                            }
                                            ?>
                                            <div class=" col text-left">
                                                <a class="like" href="#" data-user='2' data-post='<?php echo $item->id; ?>' data-id="<?php echo $item->id; ?>">
                                                    <span class="icon" id="icon-<?php echo $item->id; ?>">

                                                        <i class="fa <?php echo $like_btn; ?>"></i>

                                                    </span>
                                                    <span class="like-unlike" id="like-unlike-<?php echo $item->id; ?>"><?php echo $like_txt; ?></span>
                                                </a>
                                            </div>
                                            <div class="share col text-left">
                                                <a href="#" class="share_link" data-title="<?php echo $item->content; ?>" data-post='<?php echo $item->id; ?>' >
                                                    <span><i class="fa fa-share"></i></span>
                                                    <span>Share</span>
                                                </a>
                                            </div>
                                            <div class="like-share-value text-right">
                                                <span class="mr-1 fs-12 likes-val"><span class="num-likes" id="num-likes-<?php echo $item->id; ?>"><?php echo $item->likes->count(); ?></span> <span class="text-likes">likes</span></span>
                                                <span class="mr-1 fs-12 comments-val">
                                                    <span class="num-comments" id="num-<?php echo $item->id; ?>"><?php echo $item->replies->count(); //+ //$item->sub_reply; ?></span>
                                                    <span class="text-comments">comments</span>
                                                </span>

                                            </div>
                                            <div class=" col text-left">
                                                    <a class="like" onclick="return confirm('Are you sure?')" href="/community/post/delete/<?php echo $item->id; ?>" >
                                                        <span class="icon" id="icon-trash"><i class="fa fa-trash"></i></span>
                                                        <span class="like-unlike" >Delete</span>
                                                    </a>
                                                </div>
                                        </div>

                                        <hr>

                                        <div class="px-4 row mt-3">
                                            <div class="col-lg-12 col-12 d-flex">
                                                <img src="{{ showImg($user->image) }}" style="width: 30px" class="mt-1 mr-2" />
                                                <input type="text"
                                                       placeholder="Add a comment"
                                                       class="form-control mt-2 comment-text"
                                                       id="input-{{ $item->id }}"
                                                       data-img="{{ showImg($user->image) }}"
                                                       data-name="{{ $user->firstname.' '.$user->lastname }}"/>
                                                <button class="btn btn-sm btn-green mt-2 comment-send"
                                                        data-id="{{ $item->id }}"
                                                        data-load="p{{ $item->id }}">Send</button>
                                            </div>
                                            <div class="col-12 comment_reply mx-auto" id="<?php echo $item->id; ?>">
                                                <div class="d-flex">
                                                    <div class="p-2 position-relative">
                                                        <p class="weight-semi-bold mb-1" id="comment-reply-name"></p>
                                                        <p class="font-13 font-weight-light mb-1" id="comment-reply-text"></p>
                                                        <p class="d-none" id="comment-reply-post-id"></p>
                                                        <p class="d-none" id="comment-reply-comment-id"></p>
                                                    </div>
                                                    <div class="ml-auto mt-2">
                                                        <a href="#" class="hide-comment"><i class="mdi mdi-close"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="px-4 row mt-3 post" style="overflow-y:auto;max-height: 280px" id="post_{{ $item->id }}">
                                            @if(is_object($item->replies))

                                                @for($count=0; $count < count($item->replies); $count++)
                                                    @php $key = $item->replies[$count]; @endphp
                                                    @if(is_object($key->user))
                                                        @php $commenter = $key->user; @endphp
                                                        <div class="col-12 blog_comment p{{ $count + 1 }}" id="<?php echo $key->id; ?>" commentpostid="<?php echo $item->id; ?>">
                                                            <div class="d-flex">
                                                                <div class="mr-2">
                                                                    <img src="{{ showImg($commenter->image) }}" style="width: 30px" class="mt-1" />
                                                                </div>
                                                                <div
                                                                    class="p-2 position-relative info cursor"
                                                                    data-name="{{ $commenter->firstname.' '.$commenter->lastname }}"
                                                                    data-occupation="{{ $commenter->profession }}"
                                                                    data-religion = "{{ is_object($commenter->religion) ? $commenter->religion->name : '' }}"
                                                                    data-lives = "{{ is_object($commenter->state) ? $commenter->state->name : '' }}"
                                                                    data-avatar = "{{ showImg($commenter->image) }}"
                                                                    data-joined = "{{ date('Y-m-d', strtotime($commenter->created_at)) }}"
                                                                    data-user = {{ $commenter->id }}
                                                                >
                                                                    <p class="weight-semi-bold mb-1" id="comment-name">{{ $commenter->firstname.' '.$commenter->lastname }}</p>
                                                                    <p class="font-13 font-weight-light mb-1" id="comment-text">{{ $key->content }}</p>
                                                                </div>

                                                                <div class="ml-auto">
                                                                    <a href="#" class="show-comment">Reply</a>
                                                                </div>

                                                            </div>

                                                            <!-- REPLIES REPLY-->

                                                            <div class="replies">
                                                                <?php
                                                                $reply_replies = App\Models\Reply::where('community_replies_id',$key->id)->get();
                                                                if(is_object($reply_replies) && count($reply_replies) > 0){ ?>
                                                                <?php for($rep=0; $rep < count($reply_replies); $rep++){
                                                                $rep_key = $reply_replies[$rep]; ?>
                                                                <?php if(is_object($rep_key->user)){ ?>
                                                                <div class="col-12 reply r1" id="reply-1">
                                                                    <div class="d-flex">
                                                                        <div class="mr-2">
                                                                            <img src="<?php echo showImg($rep_key->user->image) ?>" style="width: 30px;" class="mt-1" />
                                                                        </div>
                                                                        <div class="p-2 position-relative info cursor"
                                                                             data-name="{{ $rep_key->user->firstname.' '.$rep_key->user->lastname }}"
                                                                             data-occupation="{{ $rep_key->user->profession }}"
                                                                             data-religion = "{{ is_object($rep_key->user->religion) ? $rep_key->user->religion->name : '' }}"
                                                                             data-lives = "{{ is_object($rep_key->user->state) ? $rep_key->user->state->name : '' }}"
                                                                             data-avatar = "{{ showImg($rep_key->user->image) }}"
                                                                             data-joined = "{{ date('Y-m-d', strtotime($rep_key->user->created_at)) }}"
                                                                             data-user = {{ $rep_key->user->id }}
                                                                        >
                                                                            <p class="weight-semi-bold mb-1" id="reply-name"><?php echo $rep_key->user->firstname.' '.$rep_key->user->lastname; ?> </p>
                                                                            <p class="font-13 font-weight-light mb-1" id="reply-text"><?php echo $rep_key->content; ?>  </p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <?php } ?>
                                                                <?php } ?>

                                                                <div class="w-100 text-center mt-1 mb-3">
                                                                    <a href="#" class="btn btn-green loadReply" data-id="r1" id="r1">
                                                                        <i class="mdi mdi-chevron-down mdi-24px"></i>
                                                                    </a>
                                                                </div>
                                                                <?php } ?>
                                                            </div>


                                                        </div>
                                                    @endif
                                                @endfor

                                            @endif
                                        </div>
                                        <div class="w-100 text-center mt-4">
                                            <a href="#" class="btn btn-green loadMore" data-id="p1">Load More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endfor
                </div>

                <div class="w-100 text-center mt-4">
                    <a href="#" class="btn btn-primary btn-large w-50 loadPost" >More Posts</a>
                </div>
            </div>


            <aside class="col-lg-4 pr-4">
                <!-- widget popular posts -->
                <div class="card--dashboard mt-4" style="display: block">

                    <h5 class="mb-4 pt-4 px-4 font-18 text-green font-weight-400">Interest Groups</h5>


                    @foreach($groups as $grpItem)
                    <div class="row mb-3 interest-item">
                        <div class="col-md-12">
                            <div class="px-4 row">
                                <div class="col-12">
                                    <div class="cursor d-flex align-items-center">
                                        <i class="intrest-color-1 fa fa-circle mr-2"></i>
                                        <p class="font-weight-500 mb-0 font-16">{{ $grpItem->name }}</p>
                                    </div>
                                    <div class="mr-2">
                                        @if(Auth::user()->role->slug == 'staff')
                                            <a href="{{ url('sf/community?ig='.$grpItem->slug) }}" class="btn btn-outline-dark btn-round font-14 pl-3 py-1 ml-4 mt-2">View <i data-feather="chevron-right"></i></a>
                                        @else
                                            <a href="{{ url('hr/community?ig='.$grpItem->slug) }}" class="btn btn-outline-dark btn-round font-14 pl-3 py-1 ml-4 mt-2">View <i data-feather="chevron-right"></i></a>
                                        @endif

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach

{{--                    <div class="row mb-3 interest-item">--}}
{{--                        <div class="col-md-12">--}}
{{--                            <div class="px-4 row">--}}
{{--                                <div class="col-12">--}}
{{--                                    <div class="info cursor d-flex align-items-center" data-user='1'>--}}
{{--                                        <i class="intrest-color-1 fa fa-circle mr-2"></i>--}}
{{--                                        <p class="font-weight-500 mb-0 font-16">Fashion</p>--}}
{{--                                    </div>--}}
{{--                                    <div class="mr-2">--}}
{{--                                        <button class="btn btn-outline-dark btn-round font-14 pl-3 py-1 ml-4 mt-2">View <i data-feather="chevron-right"></i></button>--}}

{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}

{{--                    <div class="row mb-3 interest-item">--}}
{{--                        <div class="col-md-12">--}}
{{--                            <div class="px-4 row">--}}
{{--                                <div class="col-12">--}}
{{--                                    <div class="info cursor d-flex align-items-center" data-user='1'>--}}
{{--                                        <i class="intrest-color-1 fa fa-circle mr-2"></i>--}}
{{--                                        <p class="font-weight-500 mb-0 font-16">Sport</p>--}}
{{--                                    </div>--}}
{{--                                    <div class="mr-2">--}}
{{--                                        <button class="btn btn-outline-dark btn-round font-14 pl-3 py-1 ml-4 mt-2">View <i data-feather="chevron-right"></i></button>--}}

{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}

{{--                    <div class="row mb-3 interest-item">--}}
{{--                        <div class="col-md-12">--}}
{{--                            <div class="px-4 row">--}}
{{--                                <div class="col-12">--}}
{{--                                    <div class="info cursor d-flex align-items-center" data-user='1'>--}}
{{--                                        <i class="intrest-color-1 fa fa-circle mr-2"></i>--}}
{{--                                        <p class="font-weight-500 mb-0 font-16">Fitness</p>--}}
{{--                                    </div>--}}
{{--                                    <div class="mr-2">--}}
{{--                                        <button class="btn btn-outline-dark btn-round font-14 pl-3 py-1 ml-4 mt-2">View <i data-feather="chevron-right"></i></button>--}}

{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}

{{--                    <div class="row mb-3 interest-item">--}}
{{--                        <div class="col-md-12">--}}
{{--                            <div class="px-4 row">--}}
{{--                                <div class="col-12">--}}
{{--                                    <div class="info cursor d-flex align-items-center" data-user='1'>--}}
{{--                                        <i class="intrest-color-1 fa fa-circle mr-2"></i>--}}
{{--                                        <p class="font-weight-500 mb-0 font-16">Obasa</p>--}}
{{--                                    </div>--}}
{{--                                    <div class="mr-2">--}}
{{--                                        <button class="btn btn-outline-dark btn-round font-14 pl-3 py-1 ml-4 mt-2">View <i data-feather="chevron-right"></i></button>--}}

{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
                </div>
            </aside>
        </div>
    </div>


    <!-- Share Modal -->
    <div class="modal" id="share" tabindex="-1" role="dialog" aria-labelledby="shareModal" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Share this page </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <h6 class="modal-course-title"></h6>
                    <h6 class="modal-course-url"></h6>
                    <div class="footer-link mx-auto text-center py-4">


                        <a class="fb mr-3"
                           href="#"
                           id="fb_box"
                           target="_blank">
                            <i class="mdi mdi-36px mdi-facebook"></i>
                        </a>

                        <a onclick="javascript:window.open(this.href, '',
                            'menubar=no,toolbar=no,resizable=yes,scrollbars=yes,height=600,width=600');
                            return false;"
                           href=""
                           id="twit_box"
                           class="twit mr-3" style="text-transform: none;">
                            <i class="mdi mdi-36px mdi-twitter"></i>
                        </a>
                        <a
                            target="_blank"
                            class="whatsapp mr-3"
                            id="whatsapp_box"
                            href=""
                        >
                            <i class="mdi mdi-36px mdi-whatsapp"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

{{--    <div class="modal fade" id="albums-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">--}}
{{--        <div class="modal-dialog modal-dialog-centered" role="document">--}}
{{--            <div class="modal-content">--}}
{{--                <div class="modal-header">--}}
{{--                    <a href="#" class="hide_upload none"><img src="{{ asset('hr/img/back_button.png') }}" alt="go back" /> Back</a>--}}
{{--                    <h5 class="mx-auto mb-0 mt-1">--}}
{{--                        Start a post</h5>--}}
{{--                    <button type="button" id="btnRemoveAll" class="close ml-0" data-dismiss="modal" aria-label="Close">--}}
{{--                    <span aria-hidden="true">--}}
{{--                        <img src="{{ asset('hr/img/modal_cancel.svg') }}" alt="close modal" />--}}
{{--                    </span>--}}
{{--                    </button>--}}
{{--                </div>--}}

{{--                <div class="modal-body">--}}
{{--                    <div class="text_upload">--}}
{{--                        <form>--}}
{{--                            <textarea class="form-control border-0" placeholder="What do you want to talk about?" rows="5" id="media-text"></textarea>--}}
{{--                        </form>--}}
{{--                    </div>--}}

{{--                    <form id="create-media" method="POST" >--}}
{{--                        <div class="">--}}
{{--                            <div class="card-body" style="">--}}
{{--                                <div class="right-seciont w-100 has-slimscroll">--}}

{{--                                    <div class="modal-uploader" style="height: 250px">--}}
{{--                                        <div id="actions" class="columns is-multiline no-mb">--}}
{{--                                            <div class="column is-12">--}}
{{--                                                    <span class="button has-icon is-solid grey-button fileinput-button">--}}
{{--                                                            <i class="mdi mdi-plus"></i>--}}
{{--                                                        </span>--}}
{{--                                                <button type="submit" class="button start is-hidden">--}}
{{--                                                    <span>Upload</span>--}}
{{--                                                </button>--}}
{{--                                                <button type="reset" class="button is-solid grey-button cancel">--}}
{{--                                                    <span>Clear all</span>--}}
{{--                                                </button>--}}
{{--                                                <span class="file-count">--}}
{{--                                                            <span id="modal-uploader-file-count">0</span> file(s) selected--}}
{{--                                                    </span>--}}
{{--                                            </div>--}}

{{--                                            <div class="column is-12 is-hidden">--}}
{{--                                                <!-- The global file processing state -->--}}
{{--                                                <div class="fileupload-process">--}}
{{--                                                    <div id="total-progress" class="progress progress-striped active" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">--}}
{{--                                                        <div class="progress-bar progress-bar-success" style="width:0%;" data-dz-uploadprogress></div>--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}
{{--                                            </div>--}}

{{--                                        </div>--}}

{{--                                        <div class="columns is-multiline" id="previews">--}}

{{--                                            <div id="template" class="column is-4 is-template">--}}
{{--                                                <div class="preview-box">--}}
{{--                                                    <!-- This is used as the file preview template -->--}}
{{--                                                    <!-- <div class="remove-button" data-dz-remove>--}}
{{--                                                        <i class="mdi mdi-close"></i>--}}
{{--                                                    </div> -->--}}
{{--                                                    <div>--}}
{{--                                                        <span class="preview"><img src="" data-dz-thumbnail alt=""/></span>--}}
{{--                                                    </div>--}}
{{--                                                    <div class="preview-body">--}}
{{--                                                        <div class="item-meta">--}}
{{--                                                            <div>--}}
{{--                                                                <p class="name" data-dz-name></p>--}}
{{--                                                                <strong class="error text-danger" data-dz-errormessage></strong>--}}
{{--                                                            </div>--}}
{{--                                                            <small class="size" data-dz-size></small>--}}
{{--                                                        </div>--}}
{{--                                                        <div class="upload-item-progress">--}}
{{--                                                            <div class="progress active" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">--}}
{{--                                                                <div class="progress-bar progress-bar-success" data-dz-uploadprogress></div>--}}
{{--                                                            </div>--}}
{{--                                                        </div>--}}
{{--                                                        <div class="upload-item-actions is-hidden">--}}
{{--                                                            <button class="button start is-hidden">--}}
{{--                                                                <span>Start</span>--}}
{{--                                                            </button>--}}
{{--                                                            <button data-dz-remove class="button cancel is-hidden">--}}
{{--                                                                <span>Cancel</span>--}}
{{--                                                            </button>--}}
{{--                                                            <button data-dz-remove class="button delete is-hidden">--}}
{{--                                                                <span>Delete</span>--}}
{{--                                                            </button>--}}
{{--                                                        </div>--}}
{{--                                                    </div>--}}

{{--                                                </div>--}}
{{--                                            </div>--}}

{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </form>--}}


{{--                </div>--}}
{{--                <div class="modal-footer">--}}
{{--                    <div class="mr-auto">--}}
{{--                        <img src="{{ asset('hr/img/pic.svg') }}" class="img-fluid cursor display_image_upload fileinput-button" />--}}
{{--                    </div>--}}
{{--                    <button type="submit" id="d-sub" class="button is-solid accent-button close-modal">Post</button>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}

    <div class="modal fade mt-5" id="albums-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <a href="#" class="hide_upload none"><img src="img/back_button.png" alt="go back" /> Back</a>
                    <h5 class="mx-left mb-0 mt-1 font-weight-500 px-1 font-18">
                        Create a post </h5>
                    <button type="button" id="btnRemoveAll" class="close ml-0" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">
                            <img src=" {{ asset('hr/img/modal_cancel.svg') }}" alt="close modal" /></span>
                    </button>
                </div>

                <div class="modal-body">
                    <div class="text_upload">

                        <div class="px-2 row mb-3">
                            <div class="col-9 d-flex align-items-center">
                                <div class="mr-2">
                                    <img src="{{ showImg(Auth::user()->image) }}" class="mt-1" />
                                </div>
                                <div class="info cursor" data-user='1' data-toggle="popover">
                                    <p class="font-weight-bold mb-0 font-14">{{ Auth::user()->firstname.' '.Auth::user()->lastname }}</a>
                                </div>
                            </div>
                        </div>

                        <form>
                            <textarea class="form-control border-0 example2 font-16" placeholder="What do you want to talk about?" rows="4" id="media-text"></textarea>
                        </form>
                    </div>

                    <form id="create-media" method="POST" >
                        <div class="">
                            <div class="card-body" style="">
                                <div class="right-seciont w-100 has-slimscroll">

                                    <div class="modal-uploader" style="max-height: 200px">
                                        <div id="actions" class="columns is-multiline no-mb">
                                            <div class="column is-12 d-none">
                                                        <span class="button has-icon is-solid grey-button fileinput-button">
                                                                <i class="fa fa-plus"></i>
                                                            </span>
                                                <button type="submit" class="button start is-hidden">
                                                    <span>Upload</span>
                                                </button>
                                                <button type="reset" class="button is-solid grey-button cancel">
                                                    <span>Clear all</span>
                                                </button>
                                                <span class="file-count">
                                                                <span id="modal-uploader-file-count">0</span> file(s) selected
                                                        </span>
                                            </div>

                                            <div class="column is-12 is-hidden">
                                                <!-- The global file processing state -->
                                                <div class="fileupload-process">
                                                    <div id="total-progress" class="progress progress-striped active" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
                                                        <div class="progress-bar progress-bar-success" style="width:0%;" data-dz-uploadprogress></div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>

                                        <div class="columns is-multiline" id="previews">

                                            <div id="template" class="column is-4 is-template">
                                                <div class="preview-box">
                                                    <!-- This is used as the file preview template -->
                                                    <div class="remove-button" data-dz-remove>
                                                        <i class="fa fa-times"></i>
                                                    </div>
                                                    <div>
                                                        <span class="preview"><img src="" data-dz-thumbnail alt=""/></span>
                                                    </div>
                                                    <div class="preview-body d-none">
                                                        <div class="item-meta">
                                                            <div>
                                                                <p class="name" data-dz-name></p>
                                                                <strong class="error text-danger" data-dz-errormessage></strong>
                                                            </div>
                                                            <small class="size" data-dz-size></small>
                                                        </div>
                                                        <div class="upload-item-progress">
                                                            <div class="progress active" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
                                                                <div class="progress-bar progress-bar-success" data-dz-uploadprogress></div>
                                                            </div>
                                                        </div>
                                                        <div class="upload-item-actions is-hidden">
                                                            <button class="button start is-hidden">
                                                                <span>Start</span>
                                                            </button>
                                                            <button data-dz-remove class="button cancel is-hidden">
                                                                <span>Cancel</span>
                                                            </button>
                                                            <button data-dz-remove class="button delete is-hidden">
                                                                <span>Delete</span>
                                                            </button>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>


                </div>
                <div class="modal-footer">
                    <div class="mr-auto">
                        <img src="img/pic.svg" class="img-fluid cursor display_image_upload fileinput-button" />
                        <!-- <img src="img/video.svg" class="mb-1 mx-4 img-fluid cursor display_image_upload fileinput-button" /> -->
                    </div>
                    <!-- <button type="button" class="btn btn-green px-4 py-2" id="d-sub">Post</button> -->
                    <button type="submit" id="d-sub" class="button is-solid btn-green close-modal btn-round">Post</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Share Modal -->
    <div class="modal" id="share" tabindex="-1" role="dialog" aria-labelledby="shareModal" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Share this page </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <h6 class="modal-course-title"></h6>
                    <h6 class="modal-course-url"></h6>
                    <div class="footer-link mx-auto text-center py-4">
                        <a class="fb mr-3" href="#"><i class="mdi mdi-36px mdi-facebook"></i></a>
                        <a class="twit mr-3" href="#"><i class="mdi mdi-36px mdi-twitter"></i></a>
                        <a class="insta mr-3" href="#"><i class="mdi mdi-36px mdi-instagram"></i></a>
                        <a class="google mr-3" href="#"><i class="mdi mdi-36px mdi-email"></i></a>
                        <a class="whatsapp mr-3" href="#"><i class="mdi mdi-36px mdi-whatsapp"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Info Modal -->
    <div class="modal" id="info" tabindex="-1" role="dialog" aria-labelledby="shareModal" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content" style="background: transparent;">
                <div class="modal-body">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #fff;margin-top: -20px;font-size: xx-large;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <div class="row bootstrap snippets">
                        <div class="col-md-12">
                            <div class="panel widget">
                                <div class="widget-header bg-success"></div>
                                <div class="widget-body text-center bg-white">
                                    <img alt="Profile Picture" id="avatar" class="widget-img img-circle img-border-light" src="">
                                    <h4 class="" id="fullname"></h4>
                                    <p class="text-muted mar-btm" id="email"></p>
                                    <p class="text-muted mar-btm" id="staffid"></p>
                                    <p class="text-muted mar-btm" id="department"></p>
                                    <div class="pad-ver">
                                        <a href="" class="btn btn-success" style="font-size: 14px">Send Message</a>
                                        <!-- <button class="btn btn-primary" style="font-size: 14px" id="about-business" style="display: none;">About Business</button> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

@endsection
