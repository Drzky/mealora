
@extends('mealora.customer.layouts.app')

@section('title', 'Detail Postingan Komunitas')

@section('content')

@php
    $author = $post->user ?? null;
    $comments = $comments ?? ($post->comments ?? collect());

    $authorName = $author->name ?? 'Pengguna MEALORA';
    $authorAvatar = $author->profile_photo ?? $author->avatar ?? null;

    $postImage = $post->image ?? null;
    $postCategory = $post->category ?? 'Cerita Kuliner';
    $postContent = $post->content ?? $post->description ?? '';

    $likesCount = $post->likes_count ?? 0;
    $commentsCount = $post->comments_count ?? $comments->count();

    $isLiked = $post->is_liked ?? false;

    $initial = strtoupper(substr($authorName, 0, 1));
@endphp

<style>
.community-show-page {
    max-width: 1100px;
    margin: 0 auto;
    padding-bottom: 45px;
}

.show-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
}

.show-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #64728D;
    font-size: 12px;
    font-weight: 800;
    text-decoration: none;
}

.show-back:hover {
    color: #2455D6;
}

.show-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 300px;
    gap: 22px;
    align-items: start;
}

.show-main {
    min-width: 0;
}

.show-card,
.show-sidebar-card {
    background: #fff;
    border: 1px solid #EDF0F6;
    border-radius: 17px;
    box-shadow: 0 5px 22px rgba(28,45,85,.035);
}

.show-card {
    padding: 24px;
    margin-bottom: 18px;
}

.show-post-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 19px;
}

.show-avatar {
    width: 47px;
    height: 47px;
    border-radius: 50%;
    flex-shrink: 0;
    overflow: hidden;
    background: linear-gradient(135deg,#2455D6,#6388EB);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    font-weight: 900;
}

.show-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.show-author {
    flex: 1;
    min-width: 0;
}

.show-author strong {
    display: block;
    color: #26334F;
    font-size: 13px;
    font-weight: 900;
}

.show-author span {
    display: block;
    color: #A0A9B9;
    font-size: 10px;
    margin-top: 5px;
}

.show-category {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 11px;
    background: #EEF3FF;
    color: #2455D6;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 800;
    margin-bottom: 13px;
}

.show-title {
    color: #202B45;
    font-family: 'Poppins', sans-serif;
    font-size: 22px;
    font-weight: 900;
    line-height: 1.5;
    margin: 0 0 13px;
    overflow-wrap: anywhere;
}

.show-description {
    color: #64728D;
    font-size: 13px;
    line-height: 1.9;
    white-space: pre-line;
    overflow-wrap: anywhere;
    margin: 0 0 20px;
}

.show-post-image {
    width: 100%;
    max-height: 500px;
    object-fit: contain;
    border-radius: 13px;
    background: #F3F5FA;
    margin-bottom: 18px;
}

.show-post-stats {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    color: #8490A5;
    font-size: 11px;
    padding: 13px 0;
    border-bottom: 1px solid #F0F2F7;
}

.show-post-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    padding-top: 12px;
}

.show-action {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    background: transparent;
    border: 0;
    border-radius: 9px;
    padding: 11px 8px;
    color: #64728D;
    font-size: 11px;
    font-weight: 800;
    cursor: pointer;
    text-decoration: none;
}

.show-action:hover {
    background: #F5F7FB;
    color: #2455D6;
}

.show-action.liked {
    color: #E45B65;
}

.show-section-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 19px;
}

.show-section-heading h2 {
    color: #202B45;
    font-size: 16px;
    font-weight: 900;
    margin: 0 0 4px;
}

.show-section-heading p {
    color: #8490A5;
    font-size: 10px;
    margin: 0;
}

.comment-count {
    background: #EEF3FF;
    color: #2455D6;
    padding: 7px 10px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 900;
}

.comment-form {
    margin-bottom: 24px;
}

.comment-input-area {
    display: flex;
    align-items: flex-start;
    gap: 11px;
}

.comment-textarea {
    width: 100%;
    min-height: 90px;
    box-sizing: border-box;
    border: 1px solid #E4E9F2;
    border-radius: 11px;
    padding: 12px 13px;
    color: #26334F;
    font-size: 12px;
    font-family: inherit;
    resize: vertical;
    outline: none;
}

.comment-textarea:focus {
    border-color: #2455D6;
    box-shadow: 0 0 0 3px rgba(36,85,214,.08);
}

.comment-submit {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    margin-top: 10px;
    margin-left: auto;
    background: #2455D6;
    color: #fff;
    border: 0;
    border-radius: 9px;
    padding: 11px 16px;
    font-size: 11px;
    font-weight: 800;
    cursor: pointer;
}

.comment-submit:hover {
    background: #173EA9;
}

.comment-list {
    display: flex;
    flex-direction: column;
    gap: 18px;
}

.comment-item {
    display: flex;
    align-items: flex-start;
    gap: 11px;
}

.comment-content {
    flex: 1;
    min-width: 0;
    background: #F7F9FD;
    border-radius: 12px;
    padding: 12px 14px;
}

.comment-content-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 10px;
    margin-bottom: 7px;
}

.comment-content-header strong {
    color: #26334F;
    font-size: 11px;
    font-weight: 900;
}

.comment-content-header span {
    color: #A0A9B9;
    font-size: 9px;
    white-space: nowrap;
}

.comment-content p {
    color: #64728D;
    font-size: 11px;
    line-height: 1.7;
    white-space: pre-line;
    overflow-wrap: anywhere;
    margin: 0;
}

.comment-reply {
    display: inline-block;
    margin-top: 9px;
    color: #2455D6;
    font-size: 10px;
    font-weight: 800;
    text-decoration: none;
}

.comment-reply:hover {
    text-decoration: underline;
}

.comment-empty {
    text-align: center;
    padding: 35px 15px;
    background: #F8FAFD;
    border-radius: 12px;
}

.comment-empty i {
    font-size: 26px;
    color: #AAB5C8;
    margin-bottom: 10px;
}

.comment-empty h3 {
    color: #26334F;
    font-size: 13px;
    margin-bottom: 5px;
}

.comment-empty p {
    color: #8490A5;
    font-size: 10px;
    margin: 0;
}

.show-sidebar-card {
    padding: 20px;
    margin-bottom: 17px;
}

.show-sidebar-card h3 {
    color: #202B45;
    font-size: 14px;
    font-weight: 900;
    margin: 0 0 15px;
}

.show-author-profile {
    text-align: center;
}

.show-author-profile .show-avatar {
    width: 75px;
    height: 75px;
    font-size: 24px;
    margin: 0 auto 12px;
}

.show-author-profile strong {
    display: block;
    color: #26334F;
    font-size: 13px;
    margin-bottom: 5px;
}

.show-author-profile span {
    color: #8490A5;
    font-size: 10px;
}

.show-sidebar-link {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 0;
    border-bottom: 1px solid #F0F2F7;
    color: #64728D;
    font-size: 11px;
    font-weight: 700;
    text-decoration: none;
}

.show-sidebar-link:last-child {
    border: 0;
}

.show-sidebar-link:hover {
    color: #2455D6;
}

.show-guideline {
    display: flex;
    align-items: flex-start;
    gap: 9px;
    margin-bottom: 13px;
}

.show-guideline:last-child {
    margin-bottom: 0;
}

.show-guideline i {
    color: #2455D6;
    margin-top: 2px;
}

.show-guideline p {
    color: #8490A5;
    font-size: 10px;
    line-height: 1.6;
    margin: 0;
}

.show-error {
    background: #FFF0F0;
    color: #D94A55;
    padding: 12px 14px;
    border-radius: 9px;
    font-size: 11px;
    margin-bottom: 15px;
}

@media(max-width: 900px) {
    .show-layout {
        grid-template-columns: 1fr;
    }
}

@media(max-width: 600px) {
    .show-card {
        padding: 17px;
    }

    .show-title {
        font-size: 18px;
    }

    .show-description {
        font-size: 12px;
    }

    .show-post-actions {
        gap: 3px;
    }

    .show-action {
        font-size: 10px;
        gap: 5px;
    }

    .comment-input-area {
        gap: 8px;
    }

    .comment-content-header {
        flex-direction: column;
        gap: 4px;
    }
}
</style>

<div class="community-show-page">

    {{-- HEADER --}}
    <div class="show-heading">

        <a href="{{ url('/komunitas') }}" class="show-back">
            <i class="fas fa-arrow-left"></i>
            Kembali ke Komunitas
        </a>

        <button type="button"
                class="show-action"
                style="flex:0;"
                onclick="shareCommunityPost()">
            <i class="fas fa-share-alt"></i>
            Bagikan
        </button>

    </div>

    <div class="show-layout">

        <main class="show-main">

            {{-- DETAIL POST --}}
            <article class="show-card">

                {{-- AUTHOR --}}
                <div class="show-post-header">

                    <div class="show-avatar">
                        @if($authorAvatar)
                            <img src="{{ asset('storage/'.$authorAvatar) }}"
                                 alt="{{ $authorName }}">
                        @else
                            {{ $initial }}
                        @endif
                    </div>

                    <div class="show-author">
                        <strong>{{ $authorName }}</strong>

                        <span>
                            <i class="far fa-clock"></i>
                            {{ $post->created_at
                                ? $post->created_at->diffForHumans()
                                : '-' }}
                        </span>
                    </div>

                    @if(auth()->id() === ($post->user_id ?? null))
                        <a href="{{ url('/komunitas/'.$post->id.'/edit') }}"
                           class="show-action"
                           style="flex:0;">
                            <i class="fas fa-pen"></i>
                            Edit
                        </a>
                    @endif

                </div>

                {{-- POST CONTENT --}}
                <div class="show-category">
                    <i class="fas fa-tag"></i>
                    {{ $postCategory }}
                </div>

                <h1 class="show-title">
                    {{ $post->title ?? 'Cerita Kuliner' }}
                </h1>

                <div class="show-description">{{ $postContent }}</div>

                {{-- IMAGE --}}
                @if($postImage)
                    <img src="{{ asset('storage/'.$postImage) }}"
                         alt="{{ $post->title ?? 'Foto postingan' }}"
                         class="show-post-image">
                @endif

                {{-- STATS --}}
                <div class="show-post-stats">

                    <span>
                        <i class="fas fa-heart" style="color:#E45B65"></i>
                        <strong id="likeCount">{{ $likesCount }}</strong> suka
                    </span>

                    <span>
                        <strong>{{ $commentsCount }}</strong> komentar
                    </span>

                </div>

                {{-- ACTIONS --}}
                <div class="show-post-actions">

                    <form action="{{ url('/komunitas/'.$post->id.'/like') }}"
                          method="POST"
                          style="flex:1;">
                        @csrf

                        <button type="submit"
                                class="show-action {{ $isLiked ? 'liked' : '' }}"
                                style="width:100%;">
                            <i class="{{ $isLiked ? 'fas' : 'far' }} fa-heart"></i>
                            {{ $isLiked ? 'Disukai' : 'Suka' }}
                        </button>
                    </form>

                    <a href="#comments" class="show-action">
                        <i class="far fa-comment"></i>
                        Komentar
                    </a>

                    <button type="button"
                            class="show-action"
                            onclick="shareCommunityPost()">
                        <i class="fas fa-share-alt"></i>
                        Bagikan
                    </button>

                </div>

            </article>

            {{-- COMMENTS --}}
            <section class="show-card" id="comments">

                <div class="show-section-heading">
                    <div>
                        <h2>Diskusi Komunitas</h2>
                        <p>Berikan tanggapan atau bagikan pendapatmu.</p>
                    </div>

                    <span class="comment-count">
                        {{ $commentsCount }} Komentar
                    </span>
                </div>

                @if($errors->any())
                    <div class="show-error">
                        <strong>Komentar belum dapat dikirim:</strong>
                        <ul style="margin:6px 0 0;padding-left:18px;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- COMMENT FORM --}}
                <form action="{{ url('/komunitas/'.$post->id.'/comments') }}"
                      method="POST"
                      class="comment-form">

                    @csrf

                    <div class="comment-input-area">

                        @php
                            $currentUser = auth()->user();
                            $currentAvatar = $currentUser->profile_photo ?? $currentUser->avatar ?? null;
                            $currentInitial = strtoupper(substr($currentUser->name ?? 'C', 0, 1));
                        @endphp

                        <div class="show-avatar">
                            @if($currentAvatar)
                                <img src="{{ asset('storage/'.$currentAvatar) }}"
                                     alt="Foto profil">
                            @else
                                {{ $currentInitial }}
                            @endif
                        </div>

                        <textarea name="content"
                                  class="comment-textarea"
                                  placeholder="Tulis komentar atau tanggapanmu..."
                                  maxlength="2000"
                                  required>{{ old('content') }}</textarea>

                    </div>

                    @error('content')
                        <span style="display:block;color:#D94A55;font-size:10px;margin-top:7px;">
                            {{ $message }}
                        </span>
                    @enderror

                    <div style="display:flex;justify-content:flex-end;">
                        <button type="submit" class="comment-submit">
                            <i class="fas fa-paper-plane"></i>
                            Kirim Komentar
                        </button>
                    </div>

                </form>

                {{-- COMMENT LIST --}}
                <div class="comment-list">

                    @forelse($comments as $comment)

                        @php
                            $commentUser = $comment->user ?? null;
                            $commentName = $commentUser->name ?? 'Pengguna MEALORA';
                            $commentAvatar = $commentUser->profile_photo ?? $commentUser->avatar ?? null;
                            $commentInitial = strtoupper(substr($commentName, 0, 1));
                        @endphp

                        <article class="comment-item">

                            <div class="show-avatar">
                                @if($commentAvatar)
                                    <img src="{{ asset('storage/'.$commentAvatar) }}"
                                         alt="{{ $commentName }}">
                                @else
                                    {{ $commentInitial }}
                                @endif
                            </div>

                            <div class="comment-content">

                                <div class="comment-content-header">
                                    <strong>{{ $commentName }}</strong>

                                    <span>
                                        {{ $comment->created_at
                                            ? $comment->created_at->diffForHumans()
                                            : '-' }}
                                    </span>
                                </div>

                                <p>{{ $comment->content ?? $comment->comment ?? '' }}</p>

                                @if(auth()->id() === ($comment->user_id ?? null))
                                    <form action="{{ url('/komunitas/'.$post->id.'/comments/'.$comment->id) }}"
                                          method="POST"
                                          style="margin-top:9px;"
                                          onsubmit="return confirm('Yakin ingin menghapus komentar ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                style="background:none;border:0;color:#D94A55;font-size:10px;font-weight:800;cursor:pointer;padding:0;">
                                            <i class="fas fa-trash"></i>
                                            Hapus Komentar
                                        </button>

                                    </form>
                                @endif

                            </div>

                        </article>

                    @empty

                        <div class="comment-empty">
                            <i class="far fa-comments"></i>
                            <h3>Belum Ada Komentar</h3>
                            <p>Jadilah orang pertama yang memulai diskusi!</p>
                        </div>

                    @endforelse

                </div>

                @if(method_exists($comments, 'links'))
                    <div style="margin-top:20px;">
                        {{ $comments->links() }}
                    </div>
                @endif

            </section>

        </main>

        {{-- SIDEBAR --}}
        <aside>

            {{-- AUTHOR INFO --}}
            <section class="show-sidebar-card show-author-profile">

                <h3>Penulis Postingan</h3>

                <div class="show-avatar">
                    @if($authorAvatar)
                        <img src="{{ asset('storage/'.$authorAvatar) }}"
                             alt="{{ $authorName }}">
                    @else
                        {{ $initial }}
                    @endif
                </div>

                <strong>{{ $authorName }}</strong>

                <span>Anggota Komunitas MEALORA</span>

            </section>

            {{-- POST INFORMATION --}}
            <section class="show-sidebar-card">

                <h3>Informasi Postingan</h3>

                <a href="#"
                   class="show-sidebar-link">
                    <i class="fas fa-tag"></i>
                    {{ $postCategory }}
                </a>

                <div class="show-sidebar-link">
                    <i class="fas fa-heart"></i>
                    {{ $likesCount }} Suka
                </div>

                <div class="show-sidebar-link">
                    <i class="fas fa-comments"></i>
                    {{ $commentsCount }} Komentar
                </div>

                <div class="show-sidebar-link">
                    <i class="far fa-calendar-alt"></i>
                    {{ $post->created_at
                        ? $post->created_at->format('d M Y')
                        : '-' }}
                </div>

            </section>

            {{-- COMMUNITY RULES --}}
            <section class="show-sidebar-card">

                <h3>Panduan Diskusi</h3>

                <div class="show-guideline">
                    <i class="fas fa-check-circle"></i>
                    <p>Berikan komentar yang sopan dan membangun.</p>
                </div>

                <div class="show-guideline">
                    <i class="fas fa-check-circle"></i>
                    <p>Hindari komentar yang mengandung penghinaan.</p>
                </div>

                <div class="show-guideline">
                    <i class="fas fa-check-circle"></i>
                    <p>Bagikan pengalaman berdasarkan pendapat pribadi.</p>
                </div>

                <div class="show-guideline">
                    <i class="fas fa-check-circle"></i>
                    <p>Hormati perbedaan selera makanan setiap pengguna.</p>
                </div>

            </section>

            <a href="{{ url('/komunitas') }}"
               class="show-sidebar-link"
               style="justify-content:center;background:#EEF3FF;color:#2455D6;border-radius:9px;padding:13px;">
                <i class="fas fa-arrow-left"></i>
                Kembali ke Komunitas
            </a>

        </aside>

    </div>

</div>

<script>
function shareCommunityPost() {

    const url = window.location.href;

    if (navigator.share) {

        navigator.share({
            title: @json($post->title ?? 'Postingan Komunitas MEALORA'),
            text: 'Lihat postingan ini di Komunitas MEALORA!',
            url: url
        }).catch(function () {});

    } else if (navigator.clipboard) {

        navigator.clipboard.writeText(url)
            .then(function () {
                alert('Link postingan berhasil disalin!');
            })
            .catch(function () {
                prompt('Salin link postingan:', url);
            });

    } else {

        prompt('Salin link postingan:', url);

    }

}
</script>

@endsection
