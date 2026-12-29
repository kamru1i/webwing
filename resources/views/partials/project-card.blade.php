<article class="ww-project-card" data-project-item data-category="{{ $project->category }}" data-search="{{ mb_strtolower($project->title.' '.$project->client_name.' '.$project->category.' '.$project->summary.' '.implode(' ', $project->tech_stack ?? [])) }}">
  <a href="{{ route('projects.show', $project->slug) }}" class="ww-project-card-media">
    <img src="{{ asset($project->cover_image) }}" alt="{{ $project->title }}" />
    <span class="ww-project-year">{{ $project->project_year }}</span>
  </a>
  <div class="ww-project-card-body">
    <div class="ww-project-card-meta">
      <span>{{ $project->category }}</span>
      <span>•</span>
      <span>{{ $project->client_name }}</span>
    </div>
    <h3 class="ww-project-card-title">
      <a href="{{ route('projects.show', $project->slug) }}">{{ $project->title }}</a>
    </h3>
    <p class="ww-project-card-summary">{{ $project->summary }}</p>
    <div class="ww-project-card-footer">
      @if (! empty($project->results[0]))
        <span class="ww-project-metric">
          <strong>{{ $project->results[0]['value'] }}</strong> {{ $project->results[0]['label'] }}
        </span>
      @else
        <span></span>
      @endif
      <a href="{{ route('projects.show', $project->slug) }}" class="ww-text-link">Read Case Study →</a>
    </div>
  </div>
</article>
