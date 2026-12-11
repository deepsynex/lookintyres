<div class="sticky top-0 z-50 flex items-center justify-center gap-4 bg-klever-orange px-4 py-2 text-sm font-medium text-white">
    <span>Viewing as {{ \App\Portal\Portal::user()?->name }} ({{ \App\Portal\Portal::company()->company_name }}) — Look In Tyres support session</span>
    <form method="POST" action="{{ route('portal.impersonate.stop') }}">
        @csrf
        <button type="submit" class="rounded-md bg-white/20 px-3 py-1 font-semibold hover:bg-white/30">Exit</button>
    </form>
</div>
