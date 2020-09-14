@extends('layouts.Community')
@section('content')

    <div class="dasboard-top-wrapper">

    </div>

    <!-- Page Content  -->
    <div id="content" class="mt-md-4">

        <nav id="navbar" class="navbar navbar-expand-lg navbar-light bg-light d-none display border">
            <div class="container-fluid">
                <button id="sidebarCollapse" class="btn bg-trans d-inline-block d-lg-none ml-auto" type="button">
                    <i alt="menu" class="fas fa-align-justify text-consolidated"></i>
                </button>
            </div>
        </nav>


        <div class="row mx-md-2 mt-5">
            <div class="col-lg-8">
                <div class="d-flex">
                    <div class="col px-0">
                        <h5 class="text-green text-uppercase">{{ $pagename }}</h5>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mx-md-2 mb-5">
            <div class="col-lg-8 mx-auto">
                <div class="card--dashboard mt-4">
                    <div class="row justify-content-center mx-md-0">
                        <div class="col-md-8 col-6 border-right py-3 cursor" data-toggle="modal" data-target="#albums-modal">
                            <div class="px-md-4">
                                <p class="mt-1 mb-0"> <img src="{{ asset('hr/img/writing.svg') }}" alt="start post" class="mb-2"> Start a post</p>
                            </div>
                        </div>

                        <div class="col-md-2 col-2 py-3 border-right display_image_upload cursor fileinput-button" data-toggle="modal" data-target="#albums-modal" data-op="mu">
                            <div class="text-center">
                                <img src="{{ asset('hr/img/pic.svg') }}" alt="upload picture" class="mt-2" width="25">
                            </div>
                        </div>

                        {{--                        <div class="col-md-2 col-2 py-3 display_image_upload cursor fileinput-button" data-toggle="modal" data-target="#albums-modal" data-op="mu">--}}
                        {{--                            <div class="text-center">--}}
                        {{--                                <img src="img/video.svg" alt="upload video" class="mt-lg-2 mt-1">--}}
                        {{--                            </div>--}}
                        {{--                        </div>--}}
                    </div>
                </div>

                <div class="card-content">
                    @for($m=0; $m<count($posts); $m++)
                        @php  $item = $posts[$m]; @endphp
                        @if(is_object($item->user))
                            <div class="card--dashboard mt-4">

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

                                            //                                    dd($like);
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


            <aside class="col-md-4">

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


    <div class="modal fade" id="albums-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <a href="#" class="hide_upload none"><img src="{{ asset('hr/img/back_button.png') }}" alt="go back" /> Back</a>
                    <h5 class="mx-auto mb-0 mt-1">
                        Start a post</h5>
                    <button type="button" id="btnRemoveAll" class="close ml-0" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        <img src="{{ asset('hr/img/modal_cancel.svg') }}" alt="close modal" />
                    </span>
                    </button>
                </div>

                <div class="modal-body">
                    <div class="text_upload">
                        <form>
                            <textarea class="form-control border-0" placeholder="What do you want to talk about?" rows="5" id="media-text"></textarea>
                        </form>
                    </div>

                    <form id="create-media" method="POST" >
                        <div class="">
                            <div class="card-body" style="">
                                <div class="right-seciont w-100 has-slimscroll">

                                    <div class="modal-uploader" style="height: 250px">
                                        <div id="actions" class="columns is-multiline no-mb">
                                            <div class="column is-12">
                                                    <span class="button has-icon is-solid grey-button fileinput-button">
                                                            <i class="mdi mdi-plus"></i>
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
                                                    <!-- <div class="remove-button" data-dz-remove>
                                                        <i class="mdi mdi-close"></i>
                                                    </div> -->
                                                    <div>
                                                        <span class="preview"><img src="" data-dz-thumbnail alt=""/></span>
                                                    </div>
                                                    <div class="preview-body">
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
                        <img src="{{ asset('hr/img/pic.svg') }}" class="img-fluid cursor display_image_upload fileinput-button" />
                    </div>
                    <button type="submit" id="d-sub" class="button is-solid accent-button close-modal">Post</button>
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
                                        <a href="message.html" class="btn btn-success" style="font-size: 14px">Send Message</a>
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

    <!--Notification Modal-->
    <div  aria-hidden="true" class="onboarding-modal modal fade animated" id="notifications" role="dialog" tabindex="-1">
        <div class="modal-dialog modal-right" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title text-left text-green">Notifications</h6>
                    <button   class="close pr-3 ml-0" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"><img src="img/modal_cancel.svg" alt="close modal" /></span> </button>
                </div>

                <div class="onboarding-content with-radient px-3 pt-3">

                    <div class="row">
                        <div class="col-lg-2">
                            <img src="img/notify.png" alt="notify" />
                        </div>

                        <div class="col-lg-9">
                            <p class="font-weight-500 mb-1">Dui nulla id massa turpis.</p>
                            <p class="font-13 mb-2">Gravida odio id commodo libero, aliquam. Tempus bibendum vestibulum aliquet morbi amet.</p>
                            <p class="font-12"><img class="img-fluid mr-2" src="img/notification_time.png" alt="Time received 20 mins ago"/>20 mins ago</p>
                        </div>
                    </div>
                    <hr class="mb-3 mt-0" />
                    <div class="row">
                        <div class="col-lg-2">
                            <img src="img/notify.png" alt="notify" />
                        </div>

                        <div class="col-lg-9">
                            <p class="font-weight-500 mb-1">Dui nulla id massa turpis.</p>
                            <p class="font-13 mb-2">Gravida odio id commodo libero, aliquam. Tempus bibendum vestibulum aliquet morbi amet.</p>
                            <p class="font-12"><img class="img-fluid mr-2" src="img/notification_time.png" alt="Time received 20 mins ago"/>20 mins ago</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(34==44)

    <!-- Page Content  -->
    <div id="content" class="mt-md-4">

        <nav id="navbar" class="navbar navbar-expand-lg navbar-light bg-light d-none display border">
            <div class="container-fluid">
                <button id="sidebarCollapse" class="btn bg-trans d-inline-block d-lg-none ml-auto" type="button">
                    <i alt="menu" class="fas fa-align-justify text-consolidated"></i>
                </button>
            </div>
        </nav>


        <div class="row mx-md-2 mt-5">
            <div class="col-lg-8">
                <div class="d-flex">
                    <div class="col px-0">
                        <h5 class="text-green text-uppercase">Community</h5>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mx-md-2 mb-5">
            <div class="col-lg-8 mx-auto">
                <div class="card--dashboard mt-4">
                    <div class="row justify-content-center mx-md-0">
                        <div class="col-md-8 col-6 border-right py-3 cursor" data-toggle="modal" data-target="#albums-modal">
                            <div class="px-md-4">
                                <p class="mt-1 mb-0"> <img src="img/writing.svg" alt="start post" class="mb-2"> Start a post</p>
                            </div>
                        </div>

                        <div class="col-md-2 col-2 py-3 border-right cursor fileinput-button" data-toggle="modal" data-target="#albums-modal">
                            <div class="text-center">
                                <img src="img/pic.svg" alt="upload picture" class="mt-2" width="25">
                            </div>
                        </div>

                        <!-- <div class="col-md-2 col-2 py-3 display_image_upload cursor fileinput-button" data-toggle="modal" data-target="#albums-modal" data-op="mu">
                            <div class="text-center">
                                <img src="img/video.svg" alt="upload video" class="mt-lg-2 mt-1">
                            </div>
                        </div> -->
                    </div>
                </div>

                <div class="card-content px-0">

                    <div class="card--dashboard mt-4">

                        <div class="row mb-4">
                            <div class="col-md-12 my-2 pt-2">
                                <div class="px-4 row">
                                    <div class="col-9 d-flex">
                                        <div class="mr-2">
                                            <img src="images/course_img.png" class="mt-1" />
                                        </div>
                                        <div class="info cursor" data-user='1'>
                                            <p class="font-weight-bold mb-0 font-14">Brandee Sanders</a>
                                            <p class="font-weight-light font-14">5 mins ago</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="px-4">
                                    <p class="font-14 font-weight-light">I am Post 1</p>
                                </div>
                                <div class="row">
                                    <div class="col col-image" id="col-image-1">
                                        <div class="col-12 img-p1 post-image">
                                            <a href="images/Business-Day-online.jpg" data-lightbox="img-p1" class="content">
                                                <div class="content-overlay"></div>
                                                <img src="images/Business-Day-online.jpg" class="img-fluid mt-2 comm-img" />
                                                <div class="content-details fadeIn-top">
                                                    <h3>VIEW 3+ IMAGES</h3>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-12 img-p1 post-image">
                                            <a href="images/Hotel-du-Golf.jpg" data-lightbox="img-p1" ><img class="img-fluid mt-2 comm-img" src="images/Hotel-du-Golf.jpg"></a>
                                        </div>
                                        <div class="col-12 img-p1 post-image">
                                            <a href="images/Bioviva-Spa-1.jpg" data-lightbox="img-p1" ><img class="img-fluid mt-2 comm-img" src="images/Bioviva-Spa-1.jpg"></a>
                                        </div>
                                    </div>
                                </div>

                                <div class="like-share row my-3 px-4">
                                    <div class=" col text-left">
                                        <a class="like" href="#" data-user='1' data-post='1' data-id="1">
                                            <span class="icon" id="icon-1"><i class="fa fa-thumbs-up"></i></span>
                                            <span class="like-unlike" id="like-unlike-1">Like</span>
                                        </a>
                                    </div>
                                    <div class="share col text-left">
                                        <a href="#" class="share_link" data-post='1' data-user='1' data-id="1">
                                            <span><i class="fa fa-share"></i></span>
                                            <span>Share</span>
                                        </a>
                                    </div>
                                    <div class="like-share-value text-right">
                                        <span class="mr-1 fs-12 likes-val"><span class="num-likes" id="num-likes-1">1</span> <span class="text-likes"></span></span>
                                        <span class="mr-1 fs-12 comments-val" ><span class="num-comments" id="num-comment-1">0</span> <span class="text-comments"></span></span>
                                    </div>
                                </div>

                                <hr>

                                <div class="px-4 row mt-3">
                                    <div class="col-lg-12 col-12 d-flex lead emoji-picker-container">
                                        <img src="images/course_img.png" class="mt-1 mr-2" />
                                        <input type="text" placeholder="Add a comment" class="form-control mt-2 comment-text example1" id="input-comment-1" data-img="course_img.png" data-name="Kelvin Sam" />
                                        <button class="btn btn-sm btn-green mt-2 comment-send" data-id="comment-1" data-load="p1">Send</button>
                                    </div>
                                    <div class="col-12 comment_reply mx-auto" id="p1">
                                        <div class="d-flex">
                                            <div class="p-2 position-relative info cursor" data-user='1'>
                                                <p class="weight-semi-bold mb-1" id="comment-reply-name"></p>
                                                <p class="font-14 font-weight-light mb-1" id="comment-reply-text"></p>
                                                <p class="d-none" id="comment-reply-post-id"></p>
                                                <p class="d-none" id="comment-reply-comment-id"></p>
                                            </div>
                                            <div class="ml-auto mt-2">
                                                <a href="#" class="hide-comment"><i class="mdi mdi-close"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-center my-2">
                                    <button class="btn btn-sm btn-green show-drop" id="comment-1">Show Comment</button>
                                </div>

                                <div class="px-4 row mt-3 post" style="overflow-y:auto;max-height: 280px; display: none;" id="comment-1">

                                    <div class="col-12 blog_comment p1" id="comment-1">
                                        <div class="d-flex">
                                            <div class="mr-2">
                                                <img src="images/course_img.png" class="mt-1" />
                                            </div>
                                            <div class="p-2 position-relative info cursor" data-user='1'>
                                                <p class="weight-semi-bold mb-1" id="comment-name">Brandee Sanderssss </p>
                                                <p class="font-14 font-weight-light mb-1" id="comment-text">Comment 6 </p>
                                            </div>
                                            <div class="ml-auto">
                                                <a href="#" class="show-comment">Reply</a>
                                            </div>
                                        </div>
                                        <div class="replies">
                                            <div class="col-12 reply r1" id="reply-1">
                                                <div class="d-flex">
                                                    <div class="mr-2">
                                                        <img src="images/course_img.png" class="mt-1" />
                                                    </div>
                                                    <div class="p-2 position-relative info cursor" data-user='1'>
                                                        <p class="weight-semi-bold mb-1" id="reply-name">Brandee Colly </p>
                                                        <p class="font-14 font-weight-light mb-1" id="reply-text">Reply 1  </p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 reply r1" id="reply-1">
                                                <div class="d-flex">
                                                    <div class="mr-2">
                                                        <img src="images/course_img.png" class="mt-1" />
                                                    </div>
                                                    <div class="p-2 position-relative info cursor" data-user='1'>
                                                        <p class="weight-semi-bold mb-1" id="reply-name">Brandee Colly </p>
                                                        <p class="font-14 font-weight-light mb-1" id="reply-text">Reply 1  </p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 reply r1" id="reply-1">
                                                <div class="d-flex">
                                                    <div class="mr-2">
                                                        <img src="images/course_img.png" class="mt-1" />
                                                    </div>
                                                    <div class="p-2 position-relative info cursor" data-user='1'>
                                                        <p class="weight-semi-bold mb-1" id="reply-name">Brandee Colly </p>
                                                        <p class="font-14 font-weight-light mb-1" id="reply-text">Reply 1  </p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 reply r1" id="reply-1">
                                                <div class="d-flex">
                                                    <div class="mr-2">
                                                        <img src="images/course_img.png" class="mt-1" />
                                                    </div>
                                                    <div class="p-2 position-relative info cursor" data-user='1'>
                                                        <p class="weight-semi-bold mb-1" id="reply-name">Brandee Colly </p>
                                                        <p class="font-14 font-weight-light mb-1" id="reply-text">Reply 1  </p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 reply r1" id="reply-1">
                                                <div class="d-flex">
                                                    <div class="mr-2">
                                                        <img src="images/course_img.png" class="mt-1" />
                                                    </div>
                                                    <div class="p-2 position-relative info cursor" data-user='1'>
                                                        <p class="weight-semi-bold mb-1" id="reply-name">Brandee Colly </p>
                                                        <p class="font-14 font-weight-light mb-1" id="reply-text">Reply 1  </p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 reply r1" id="reply-1">
                                                <div class="d-flex">
                                                    <div class="mr-2">
                                                        <img src="images/course_img.png" class="mt-1" />
                                                    </div>
                                                    <div class="p-2 position-relative info cursor" data-user='1'>
                                                        <p class="weight-semi-bold mb-1" id="reply-name">Brandee Colly </p>
                                                        <p class="font-14 font-weight-light mb-1" id="reply-text">Reply 1  </p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 reply r1" id="reply-1">
                                                <div class="d-flex">
                                                    <div class="mr-2">
                                                        <img src="images/course_img.png" class="mt-1" />
                                                    </div>
                                                    <div class="p-2 position-relative info cursor" data-user='1'>
                                                        <p class="weight-semi-bold mb-1" id="reply-name">Brandee Colly </p>
                                                        <p class="font-14 font-weight-light mb-1" id="reply-text">Reply 1  </p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 reply r1" id="reply-1">
                                                <div class="d-flex">
                                                    <div class="mr-2">
                                                        <img src="images/course_img.png" class="mt-1" />
                                                    </div>
                                                    <div class="p-2 position-relative info cursor" data-user='1'>
                                                        <p class="weight-semi-bold mb-1" id="reply-name">Brandee Colly </p>
                                                        <p class="font-14 font-weight-light mb-1" id="reply-text">Reply 1  </p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="w-100 text-center mt-1 mb-3">
                                                <a href="#" class="btn btn-green loadReply" data-id="r1" id="r1"><i class="mdi mdi-chevron-down mdi-24px"></i></a>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12 blog_comment p1" id="comment-2">
                                        <div class="d-flex">
                                            <div class="mr-2">
                                                <img src="images/course_img.png" class="mt-1" />
                                            </div>
                                            <div class="p-2 position-relative info cursor" data-user='1'>
                                                <p class="weight-semi-bold mb-1" id="comment-name">Nats </p>
                                                <p class="font-14 font-weight-light mb-1" id="comment-text">Comment New </p>
                                            </div>
                                            <div class="ml-auto">
                                                <a href="#" class="show-comment">Reply</a>
                                            </div>
                                        </div>
                                        <div class="replies">
                                            <div class="col-12 reply" id="reply-2">
                                                <div class="d-flex">
                                                    <div class="mr-2">
                                                        <img src="images/course_img.png" class="mt-1" />
                                                    </div>
                                                    <div class="p-2 position-relative info cursor" data-user='1'>
                                                        <p class="weight-semi-bold mb-1" id="reply-name">Brandee David </p>
                                                        <p class="font-14 font-weight-light mb-1" id="reply-text">Reply 100  </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="w-100 text-center mt-4">
                                    <a href="#" class="btn btn-green loadMore" data-id="p1" id="p1">Load More</a>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="card--dashboard mt-4">

                        <div class="row mb-4">
                            <div class="col-md-12 my-2 pt-2">
                                <div class="px-4 row">
                                    <div class="col-9 d-flex">
                                        <div class="mr-2">
                                            <img src="images/course_img.png" class="mt-1" />
                                        </div>
                                        <div class="info cursor" data-user='1'>
                                            <p class="font-weight-bold mb-0 font-14">Yemi Fash</p>
                                            <p class="font-weight-light font-14">5 mins ago</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="px-4">
                                    <p class="font-14 font-weight-light">I am Post 2</p>
                                </div>
                                <div class="row">
                                    <div class="col col-image" id="col-image-2">
                                    </div>
                                </div>

                                <div class="like-share row my-3 px-4">
                                    <div class=" col text-left">
                                        <a class="like" href="#" data-user='1' data-post='2' data-id="2">
                                            <span class="icon" id="icon-2"><i class="fa fa-thumbs-up"></i></span>
                                            <span class="like-unlike" id="like-unlike-2">Like</span>
                                        </a>
                                    </div>
                                    <div class="share col text-left">
                                        <a href="#" class="share_link" data-post='2' data-user='1' data-id="2">
                                            <span><i class="fa fa-share"></i></span>
                                            <span>Share</span>
                                        </a>
                                    </div>
                                    <div class="like-share-value text-right">
                                        <span class="mr-1 fs-12 likes-val"><span class="num-likes" id="num-likes-2">1</span> <span class="text-likes"></span></span>
                                        <span class="mr-1 fs-12 comments-val" ><span class="num-comments" id="num-comment-2">0</span> <span class="text-comments"></span></span>
                                    </div>
                                </div>

                                <hr>

                                <div class="px-4 row mt-3">
                                    <div class="col-lg-12 col-12 d-flex">
                                        <img src="images/course_img.png" class="mt-1 mr-2" />
                                        <input type="text" placeholder="Add a comment" class="form-control mt-2 comment-text example1" id="input-comment-2" data-img="course_img.png" data-name="Kelvin Sam"/>
                                        <button class="btn btn-sm btn-green mt-2 comment-send" data-id="comment-2" data-load="p2">Send</button>
                                    </div>
                                    <div class="col-12 comment_reply mx-auto" id="p2">
                                        <div class="d-flex">
                                            <div class="p-2 position-relative info cursor" data-user='1'>
                                                <p class="weight-semi-bold mb-1" id="comment-reply-name"></p>
                                                <p class="font-14 font-weight-light mb-1" id="comment-reply-text"></p>
                                                <p class="d-none" id="comment-reply-post-id"></p>
                                                <p class="d-none" id="comment-reply-comment-id"></p>
                                            </div>
                                            <div class="ml-auto mt-2">
                                                <a href="#" class="hide-comment"><i class="mdi mdi-close"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-center my-2">
                                    <button class="btn btn-sm btn-green show-drop" id="comment-2">Show Comment</button>
                                </div>

                                <div class="px-4 row mt-3 post" style="overflow-y:auto;max-height: 280px;display: none;" id="comment-2">

                                    <div class="col-12 blog_comment p2" id="comment-2">
                                        <div class="d-flex">
                                            <div class="mr-2">
                                                <img src="images/course_img.png" class="mt-1" />
                                            </div>
                                            <div class="p-2 position-relative info cursor" data-user='1'>
                                                <p class="weight-semi-bold mb-1" id="comment-name">James Smart </p>
                                                <p class="font-14 font-weight-light mb-1" id="comment-text">Comment 26 </p>
                                            </div>
                                            <div class="ml-auto">
                                                <a href="#" class="show-comment">Reply</a>
                                            </div>
                                        </div>
                                        <div class="replies">
                                        </div>
                                    </div>
                                </div>
                                <div class="w-100 text-center mt-4">
                                    <a href="#" class="btn btn-green loadMore" data-id="p2" id="p2">Load More</a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="w-100 text-center mt-4">
                    <a href="#" class="btn btn-green btn-large w-50 loadPost" >More Posts</a>
                </div>
            </div>

            <aside class="col-md-4">
                <!-- widget popular posts -->
                <section class="widget widget_popular_posts mt-4">
                    <h5 class="mb-4 text-green">Interest Groups</h5>
                    <!-- widget cources list -->
                    <ul class="widget-cources-list list-unstyled">
                        <li class="mb-3">
                            <a href="">
                                <i class="fa fa-angle-right mr-2" style="margin-top: 3px"></i>
                                <h6>Category 1</h6>
                            </a>
                        </li>
                        <li class="mb-3">
                            <a href="">
                                <i class="fa fa-angle-right mr-2" style="margin-top: 3px"></i>
                                <h6>Category 2</h6>
                            </a>
                        </li>
                        <li class="mb-3">
                            <a href="">
                                <i class="fa fa-angle-right mr-2" style="margin-top: 3px"></i>
                                <h6>Category 3</h6>
                            </a>
                        </li>
                        <li class="mb-3">
                            <a href="">
                                <i class="fa fa-angle-right mr-2" style="margin-top: 3px"></i>
                                <h6>Category 4</h6>
                            </a>
                        </li>
                        <li class="mb-3">
                            <a href="">
                                <i class="fa fa-angle-right mr-2" style="margin-top: 3px"></i>
                                <h6>Ask the experts Q&A</h6>
                            </a>
                        </li>

                    </ul>
                </section>

                <section class="widget widget_popular_posts">
                    <img src="https://alpherwoman.com/images/2eduV4nuypr4kL1TLsSUxQbP1AsIJYlAH5BMol5U.jpeg" width="100%">
                </section>
            </aside>
        </div>
    </div>

    @endif

@endsection
