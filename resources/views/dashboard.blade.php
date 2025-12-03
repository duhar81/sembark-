<!-- resources/views/dashboard.blade.php -->
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Dashboard - URL Shortner</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    body{font-family:Arial,Helvetica,sans-serif;background:#f6f7f9;margin:0;padding:20px}
    .topbar{display:flex;justify-content:space-between;align-items:center;background:#fff;padding:12px 16px;border-radius:6px;margin-bottom:18px;box-shadow:0 1px 2px rgba(0,0,0,.05)}
    .container{display:grid;grid-template-columns:1fr 420px;gap:18px}
    .card{background:#fff;padding:16px;border-radius:6px;box-shadow:0 1px 2px rgba(0,0,0,.04)}
    h1,h2{margin:0 0 10px 0}
    .btn{display:inline-block;padding:8px 12px;border-radius:4px;border:1px solid #1a73e8;background:#1a73e8;color:#fff;text-decoration:none}
    input[type=text],select{width:100%;padding:8px;border:1px solid #ccc;border-radius:4px}
    table{width:100%;border-collapse:collapse;margin-top:10px}
    table th, table td{border:1px solid #e6e6e6;padding:8px;text-align:left;font-size:14px}
    .small{font-size:13px;color:#666}
    .right{float:right}
    form > div{margin-bottom:8px}
    .muted{color:#666;font-size:13px}
  </style>
</head>
<body>
<!-- show flash message if new short url created -->
@if(session('short_created'))
  @php $s = session('short_created'); @endphp
  <div style="margin:12px 0;padding:12px;border-radius:6px;background:#e7f7ff;border:1px solid #bfe9ff;">
    <strong>Short URL created:</strong>
    <div style="margin-top:8px">
      <a href="{{ $s['url'] }}" target="_blank" style="font-weight:600;color:#0b66f6">{{ $s['url'] }}</a>
    </div>
    <div class="small" style="margin-top:6px;color:#666">Original: {{ \Illuminate\Support\Str::limit($s['original'], 140) }}</div>
  </div>
@endif
<!-- Success/Error flashes (put above the invite form) -->
@if(session('invite_success'))
  <div style="background:#e6ffed;border:1px solid #b7f0c9;padding:10px;border-radius:6px;margin-bottom:8px;">
    {{ session('invite_success') }}
  </div>
@endif

@if(session('invite_error'))
  <div style="background:#ffe7e7;border:1px solid #f1b6b6;padding:10px;border-radius:6px;margin-bottom:8px;color:#900;">
    {{ session('invite_error') }}
  </div>
@endif

  <div class="topbar">
    <div>
      <strong>URL Shortner</strong>
      <div class="small muted">Welcome, {{ $user->name }}</div>
    </div>
    <div>
      <a href="{{ route('logout') }}" class="btn" onclick="event.preventDefault();document.getElementById('logout-form').submit();">Logout →</a>
      <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>
    </div>
  </div>

  <div class="container">
    <!-- Left column: Generate + Listings -->
    <div>
      <div class="card">
        <h2>Generate Short URL</h2>
        <form method="POST" action="{{ route('shorturls.store') }}">
          @csrf
          <div>
            <input type="text" name="original_url" placeholder="e.g. https://example.com/very/long/url" required>
          </div>
          <div>
            <button class="btn">Generate</button>
          </div>
        </form>
      </div>

      <div class="card" style="margin-top:14px">
        <h2>Generated Short URLs</h2>
        @if($shortUrls->isEmpty())
          <div class="muted">No short URLs found.</div>
        @else
          <table>
            <thead>
              <tr><th>Short</th><th>Original</th><th>Clicks</th><th>Created</th></tr>
            </thead>
            <tbody>
              @foreach($shortUrls as $s)
                <tr>
                  <td><a href="{{ route('shorturls.resolve', $s->code) }}" target="_blank">{{ url('/s/'.$s->code) }}</a></td>
                  <td class="small">{{ \Illuminate\Support\Str::limit($s->original_url, 80) }}</td>
                  <td>{{ $s->clicks }}</td>
                  <td class="small">{{ $s->created_at ? $s->created_at->format('Y-m-d') : '' }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        @endif
      </div>
    </div>

    <!-- Right column: Team members & Invite -->
    <div>
      <div class="card">
        <h2>Team Members <span class="small">({{ $teamMembers->count() }})</span></h2>
        <table>
          <thead><tr><th>Name</th><th>Email</th><th>Role</th></tr></thead>
          <tbody>
            @foreach($teamMembers as $m)
              <tr>
                <td>{{ $m->name }}</td>
                <td class="small">{{ $m->email }}</td>
                <td class="small">{{ optional($m->role)->name ?? '—' }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div class="card" style="margin-top:14px">
        <h2>Invite New Team Member</h2>
        <form method="POST" action="{{ route('invite.send') }}">
          @csrf
          <div>
            <input type="text" name="name" placeholder="User Name">
          </div>
          <div>
            <input type="email" name="email" placeholder="ex. sample@example.com" required>
          </div>
          <div>
            <select name="role" required>
              <option value="Member">Member</option>
              <option value="Sales">Sales</option>
              <option value="Manager">Manager</option>
            </select>
          </div>
          <div>
            <input type="hidden" name="company_id" value="{{ $company->id }}">
            <button class="btn">Send Invitation</button>
          </div>
        </form>
      </div>
    </div>
  </div>
<div class="card" style="margin-top:12px">
  <h3>Pending Invitations</h3>
  @if($pendingInvites->isEmpty())
    <div class="muted">No pending invitations.</div>
  @else
    <table>
      <thead><tr><th>Email</th><th>Role</th><th>Sent</th></tr></thead>
      <tbody>
        @foreach($pendingInvites as $inv)
          <tr>
            <td class="small">{{ $inv->email }}</td>
            <td class="small">{{ $inv->role }}</td>
            <td class="small">{{ $inv->created_at ? $inv->created_at->diffForHumans() : '' }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  @endif
</div>

</body>
</html>
