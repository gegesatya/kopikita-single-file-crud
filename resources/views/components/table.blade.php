@props([
  'title' => null,
  'headers' => [],
  'pagination' => null,
  'empty' => 'Belum ada data.'
])

<div class="card">
  @if($title)
    <h5 class="card-header">{{ $title }}</h5>
  @endif

  <div class="table-responsive text-nowrap">
    <table {{ $attributes->merge(['class' => 'table table-hover']) }}>
      @if(!empty($headers))
        <thead>
          <tr>
            @foreach($headers as $header)
              <th>{{ $header }}</th>
            @endforeach
          </tr>
        </thead>
      @endif

      <tbody class="table-border-bottom-0">
        @if(trim((string) $slot) === '')
          <tr>
            <td colspan="{{ max(count($headers), 1) }}" class="text-center py-4 text-muted">{{ $empty }}</td>
          </tr>
        @else
          {{ $slot }}
        @endif
      </tbody>
    </table>
  </div>

  @if($pagination && $pagination->hasPages())
    <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
      <div class="text-muted small">
        Menampilkan {{ $pagination->firstItem() }} sampai {{ $pagination->lastItem() }} dari {{ $pagination->total() }} data
      </div>
      <div>
        {{ $pagination->links() }}
      </div>
    </div>
  @endif
</div>
