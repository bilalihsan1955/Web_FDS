<search>
  <form method="get" class="search-form" action="{!! esc_url(home_url('/')) !!}">
    <label for="fds-search-widget">
      <span class="sr-only">
        {{ _x('Search for:', 'label', 'fds') }}
      </span>

      <input
        id="fds-search-widget"
        type="search"
        placeholder="{{ html_entity_decode(_x('Search &hellip;', 'placeholder', 'fds'), ENT_QUOTES | ENT_HTML5, 'UTF-8') }}"
        value="{{ fds_clean_string(get_search_query(false)) }}"
        name="s"
        autocorrect="off"
        autocapitalize="none"
        spellcheck="false"
        enterkeyhint="search"
      >
    </label>

    <button type="submit">{{ _x('Search', 'submit button', 'fds') }}</button>
  </form>
</search>
