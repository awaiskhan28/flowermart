 <div class="blog-item wow fadeInUp" data-wow-delay=".25s">
                            <div class="blog-item-img">
                                <img src="{{$blog->blog_image}}"  alt="{{ $blog->image_alt ?? $blog->name}}">
                                <span class="blog-date"><i class="far fa-calendar-alt"></i> {{Carbon\Carbon::parse($blog->created_at)->format('d,m,Y')}}</span>
                            </div>
                            <div class="blog-item-info">
                                {{-- <div class="blog-item-meta">
                                    <ul>
                                        <li><a href="#"><i class="far fa-user-circle"></i> By Alicia Davis</a></li>
                                        <li><a href="#"><i class="far fa-comments"></i> 2.5k Comments</a></li>
                                    </ul>
                                </div> --}}
                                <h4 class="blog-title mt-2 mb-1">
                                    <a href="{{route('blog-detail',['slug'=>$blog->slug])}}">{{$blog->name}}</a>
                                </h4>
                                <p class="mb-0">{!!Str::limit(strip_tags($blog->description,120))!!}</p>
                                <a class="theme-btn" href="{{route('blog-detail',['slug'=>$blog->slug])}}">Read More<i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>