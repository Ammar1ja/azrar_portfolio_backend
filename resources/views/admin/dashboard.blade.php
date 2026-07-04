<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Azrar Admin</title>
<style>
:root{--ink:#06060b;--ink2:#0c0c16;--ink3:#12121f;--line:#232338;--fog:#8c8ca6;--chalk:#f1f1f8;--grad:linear-gradient(120deg,#6c8cff,#a06cff)}
*{box-sizing:border-box}
body{margin:0;background:var(--ink);color:var(--chalk);font-family:system-ui,'Segoe UI',Roboto,sans-serif;line-height:1.5}
header{position:sticky;top:0;z-index:5;display:flex;align-items:center;justify-content:space-between;
  padding:16px 24px;background:rgba(6,6,11,.9);backdrop-filter:blur(8px);border-bottom:1px solid var(--line)}
header b{font-size:18px}
header .links{display:flex;align-items:center;gap:16px}
header a{color:var(--fog);text-decoration:none;font-size:14px}
header a:hover{color:var(--chalk)}
header form{margin:0}
header button.logout{background:none;border:0;color:var(--fog);font-size:14px;cursor:pointer;padding:0}
header button.logout:hover{color:#ff9aa6}
.wrap{max-width:1000px;margin:0 auto;padding:26px 20px 80px}
.msg{background:#13241a;border:1px solid #2c5;color:#bff5cf;padding:12px 16px;border-radius:10px;margin-bottom:20px}
.card{background:var(--ink2);border:1px solid var(--line);border-radius:16px;padding:22px;margin-bottom:22px}
.card h2{margin:0 0 4px;font-size:17px}
.card .hint{color:var(--fog);font-size:13px;margin:0 0 16px}
label{display:block;font-size:12px;color:var(--fog);margin:12px 0 5px;letter-spacing:.02em;text-transform:uppercase}
input[type=text],input[type=email],textarea,input[type=file]{width:100%;padding:10px 12px;border-radius:9px;border:1px solid var(--line);
  background:var(--ink3);color:#fff;font-size:14px;font-family:inherit}
textarea{min-height:70px;resize:vertical}
.row{display:grid;grid-template-columns:1fr 1fr;gap:14px}
button{cursor:pointer;border:0;border-radius:9px;padding:10px 16px;font-weight:600;font-size:14px;color:#fff;background:var(--grad)}
button.danger{background:transparent;border:1px solid #5a2530;color:#ff9aa6}
.svc{border:1px solid var(--line);border-radius:12px;padding:16px;margin-top:14px;background:#0a0a12}
.svc>summary{cursor:pointer;font-weight:600;list-style:none}
.svc>summary::-webkit-details-marker{display:none}
.proj{border:1px dashed var(--line);border-radius:10px;padding:14px;margin-top:12px}
.proj .ttl{font-weight:600;display:flex;align-items:center}
.proj .meta{color:var(--fog);font-size:12px;margin-top:2px}
.inline{display:flex;gap:10px;align-items:center;flex-wrap:wrap;margin-top:10px}
.thumb{width:54px;height:40px;object-fit:cover;border-radius:6px;border:1px solid var(--line);margin-right:8px}
details.editbox{margin-top:10px}
details.editbox>summary{cursor:pointer;color:#9bb0ff;font-size:13px}
small.note{color:var(--fog)}
hr{border:0;border-top:1px solid var(--line);margin:22px 0}
.err{color:#ff8a8a;font-size:13px;margin-top:8px}
</style>
</head>
<body>
<header>
  <b>Azrar Admin</b>
  <div class="links">
    <a href="{{ config('app.frontend_url') }}" target="_blank" rel="noopener">View site ↗</a>
    <span>·</span>
    <span>{{ auth()->user()->email }}</span>
    <form method="post" action="{{ route('admin.logout') }}">@csrf
      <button type="submit" class="logout">Log out</button>
    </form>
  </div>
</header>

<div class="wrap">

@if (session('status'))
  <div class="msg">{{ session('status') }}</div>
@endif

@if ($errors->any())
  <div class="msg" style="background:#241313;border-color:#5a2530;color:#ffb3bd">
    {{ $errors->first() }}
  </div>
@endif

{{-- ============ MAIN PAGE TEXT ============ --}}
<div class="card">
  <h2>Main page text</h2>
  <p class="hint">The text on the landing (hub) screen. In the title you can use <code>&lt;br&gt;</code> for a line break and <code>&lt;em&gt;word&lt;/em&gt;</code> to highlight a word in the gradient.</p>
  <form method="post" action="{{ route('admin.text.save') }}">@csrf
    <label>Eyebrow (small line above title)</label>
    <input type="text" name="hub_eyebrow" value="{{ old('hub_eyebrow', $settings['hub_eyebrow']) }}">
    <label>Title (HTML allowed)</label>
    <input type="text" name="hub_title_html" value="{{ old('hub_title_html', $settings['hub_title_html']) }}">
    <label>Subtitle</label>
    <textarea name="hub_sub">{{ old('hub_sub', $settings['hub_sub']) }}</textarea>
    <label>Footer text</label>
    <input type="text" name="footer_text" value="{{ old('footer_text', $settings['footer_text']) }}">
    <div class="inline"><button type="submit">Save text</button></div>
  </form>
</div>

@foreach ($houses as $house)
{{-- ============ HOUSE ============ --}}
<div class="card">
  <h2>{{ $house->name }}</h2>
  <p class="hint">Description and services for this house.</p>

  <form method="post" action="{{ route('admin.house.save', $house) }}">@csrf
    <div class="row">
      <div><label>Name</label><input type="text" name="name" value="{{ $house->name }}"></div>
      <div><label>Eyebrow</label><input type="text" name="eyebrow" value="{{ $house->eyebrow }}"></div>
    </div>
    <label>Description (shown under the house on the hub &amp; at the top inside)</label>
    <textarea name="intro">{{ $house->intro }}</textarea>
    <div class="inline"><button type="submit">Save description</button></div>
  </form>

  <hr>
  <h2 style="font-size:15px">Services</h2>

  @foreach ($house->services as $service)
    <details class="svc">
      <summary>{{ $service->title }} &nbsp;<small class="note">({{ $service->projects->count() }} projects)</small></summary>

      {{-- edit / delete service --}}
      <details class="editbox"><summary>Edit / delete this service</summary>
        <form method="post" action="{{ route('admin.service.edit', $service) }}">@csrf
          <label>Service title</label><input type="text" name="title" value="{{ $service->title }}">
          <label>Short description</label><input type="text" name="descr" value="{{ $service->descr }}">
          <div class="inline"><button type="submit">Save service</button></div>
        </form>
        <form method="post" action="{{ route('admin.service.delete', $service) }}" style="margin-top:10px"
              onsubmit="return confirm('Delete this service and ALL its projects?')">
          @csrf @method('DELETE')
          <button class="danger" type="submit">Delete service</button>
        </form>
      </details>

      {{-- existing projects --}}
      @foreach ($service->projects as $project)
        <div class="proj">
          <div class="ttl">
            @if ($project->img)
              <img class="thumb" src="{{ \Illuminate\Support\Str::startsWith($project->img, 'http') ? $project->img : asset('storage/'.$project->img) }}" alt="">
            @endif
            {{ $project->title }}
          </div>
          <div class="meta">{{ $project->year }} · {{ $project->category }}
            @if ($project->video) · 🎬 video @endif
            @if ($project->url) · 🔗 link @endif
          </div>

          <details class="editbox"><summary>Edit / delete</summary>
            <form method="post" action="{{ route('admin.project.edit', $project) }}" enctype="multipart/form-data">@csrf
              <div class="row">
                <div><label>Title</label><input type="text" name="title" value="{{ $project->title }}"></div>
                <div><label>Year</label><input type="text" name="year" value="{{ $project->year }}"></div>
              </div>
              <div class="row">
                <div><label>Tag (small label on card)</label><input type="text" name="tag" value="{{ $project->tag }}"></div>
                <div><label>Category</label><input type="text" name="category" value="{{ $project->category }}"></div>
              </div>
              <label>Short description (card)</label><input type="text" name="descr" value="{{ $project->descr }}">
              <label>Lead (longer text on detail page)</label><textarea name="lead">{{ $project->lead }}</textarea>
              <div class="row">
                <div><label>🎬 Video link (embed URL)</label><input type="text" name="video" value="{{ $project->video }}"></div>
                <div><label>🔗 Live project link</label><input type="text" name="url" value="{{ $project->url }}"></div>
              </div>
              <label>Replace image (optional — leave empty to keep current)</label>
              <input type="file" name="image" accept="image/*">
              <div class="inline"><button type="submit">Save project</button></div>
            </form>
            <form method="post" action="{{ route('admin.project.delete', $project) }}" style="margin-top:10px"
                  onsubmit="return confirm('Delete this project?')">
              @csrf @method('DELETE')
              <button class="danger" type="submit">Delete project</button>
            </form>
          </details>
        </div>
      @endforeach

      {{-- add project --}}
      <details class="editbox"><summary>＋ Add a project to this service</summary>
        <form method="post" action="{{ route('admin.project.add', $service) }}" enctype="multipart/form-data">@csrf
          <div class="row">
            <div><label>Title</label><input type="text" name="title"></div>
            <div><label>Year</label><input type="text" name="year"></div>
          </div>
          <div class="row">
            <div><label>Tag</label><input type="text" name="tag"></div>
            <div><label>Category</label><input type="text" name="category"></div>
          </div>
          <label>Short description (card)</label><input type="text" name="descr">
          <label>Lead (longer text on detail page)</label><textarea name="lead"></textarea>
          <div class="row">
            <div><label>🎬 Video link (embed URL)</label><input type="text" name="video"></div>
            <div><label>🔗 Live project link</label><input type="text" name="url"></div>
          </div>
          <label>Image (upload from your computer)</label><input type="file" name="image" accept="image/*">
          <div class="inline"><button type="submit">Add project</button></div>
        </form>
      </details>
    </details>
  @endforeach

  {{-- add service --}}
  <details class="editbox" style="margin-top:16px"><summary>＋ Add a new service to {{ $house->name }}</summary>
    <form method="post" action="{{ route('admin.service.add', $house) }}">@csrf
      <label>Service title</label><input type="text" name="title">
      <label>Short description</label><input type="text" name="descr">
      <div class="inline"><button type="submit">Add service</button></div>
    </form>
  </details>
</div>
@endforeach

<p style="color:var(--fog);font-size:13px">Tip: after big changes, open the site in a new tab and refresh to see them live.</p>
</div>
</body>
</html>
