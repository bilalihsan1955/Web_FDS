{{-- WP Admin → Pesan Masuk → Chatbot AI. Data & aksi: App\Chatbot\AdminPage --}}
<div class="wrap">
  <h1>Chatbot AI (Ollama)</h1>
  <p>Chatbot menjawab pertanyaan pengunjung berdasarkan ringkasan situs di <code>/llms.txt</code>, memakai model yang berjalan di server Ollama. Bila server Ollama tidak tersedia (mis. di hosting biasa), biarkan chatbot nonaktif.</p>

  @if($saved)
    <div class="notice notice-success is-dismissible"><p>Pengaturan chatbot disimpan.</p></div>
  @endif

  @if(empty($installed))
    <div class="notice notice-warning"><p>Server Ollama di <code>{{ $settings['ollama_url'] }}</code> tidak merespons atau belum ada model terpasang.</p></div>
  @else
    <div class="notice notice-info"><p>Terhubung ke Ollama. Model terpasang: <code>{{ implode(', ', $installed) }}</code></p></div>
  @endif

  @if($test)
    <div class="notice {{ $test['ok'] ? 'notice-success' : 'notice-error' }}">
      <p><strong>Uji {{ $test['model'] }}{{ $test['ok'] ? ' (' . $test['seconds'] . ' detik)' : '' }}:</strong></p>
      <p style="white-space: pre-line;">{{ $test['reply'] }}</p>
    </div>
  @endif

  <form method="post" action="{!! esc_url($action_url) !!}">
    @php(wp_nonce_field('fds_chatbot_save'))
    <input type="hidden" name="action" value="fds_chatbot_save">
    <table class="form-table" role="presentation">
      <tr>
        <th scope="row">Status</th>
        <td>
          <label><input type="checkbox" name="fds_chatbot[enabled]" value="1" @checked($settings['enabled'])> Tampilkan chatbot di situs</label>
          <p class="description">Endpoint: <code>{{ $endpoint }}</code></p>
        </td>
      </tr>
      <tr>
        <th scope="row"><label for="fds-chatbot-url">Server Ollama</label></th>
        <td>
          <input id="fds-chatbot-url" type="url" class="regular-text" name="fds_chatbot[ollama_url]" value="{{ $settings['ollama_url'] }}" @disabled($url_locked)>
          <p class="description">{{ $url_locked ? 'Dikunci oleh konstanta FDS_OLLAMA_URL di wp-config.php.' : 'Lokal: http://127.0.0.1:11434 (Docker). Produksi: alamat server VPS yang menjalankan Ollama.' }}</p>
        </td>
      </tr>
      <tr>
        <th scope="row"><label for="fds-chatbot-model">Model</label></th>
        <td>
          <select id="fds-chatbot-model" name="fds_chatbot[model]">
            @foreach($models as $model)
              <option value="{{ $model }}" @selected($settings['model'] === $model)>{{ $suggested[$model] ?? $model }}{{ in_array($model, $installed, true) ? '' : ' (belum terpasang)' }}</option>
            @endforeach
          </select>
        </td>
      </tr>
      <tr>
        <th scope="row"><label for="fds-chatbot-welcome">Sapaan pembuka</label></th>
        <td><textarea id="fds-chatbot-welcome" class="large-text" rows="3" name="fds_chatbot[welcome]">{{ $settings['welcome'] }}</textarea></td>
      </tr>
      <tr>
        <th scope="row"><label for="fds-chatbot-tokens">Panjang jawaban maks.</label></th>
        <td>
          <input id="fds-chatbot-tokens" type="number" min="64" max="2048" step="16" name="fds_chatbot[max_tokens]" value="{{ $settings['max_tokens'] }}"> token
          <p class="description">Makin panjang, makin lama jawaban di server tanpa GPU.</p>
        </td>
      </tr>
      <tr>
        <th scope="row"><label for="fds-chatbot-temp">Kreativitas (temperature)</label></th>
        <td><input id="fds-chatbot-temp" type="number" min="0" max="1.5" step="0.1" name="fds_chatbot[temperature]" value="{{ $settings['temperature'] }}"> <span class="description">0,2–0,4 disarankan agar jawaban tetap faktual.</span></td>
      </tr>
      <tr>
        <th scope="row"><label for="fds-chatbot-slots">Diproses bersamaan</label></th>
        <td>
          <input id="fds-chatbot-slots" type="number" min="1" max="8" step="1" name="fds_chatbot[max_concurrent]" value="{{ $settings['max_concurrent'] }}"> pertanyaan
          <p class="description">Pertanyaan lain diminta menunggu beberapa detik, supaya website tidak ikut lambat. Server tanpa GPU: 1. Naikkan hanya bila server model punya GPU dan OLLAMA_NUM_PARALLEL lebih dari 1.</p>
        </td>
      </tr>
      <tr>
        <th scope="row"><label for="fds-chatbot-cache">Simpan jawaban</label></th>
        <td>
          <input id="fds-chatbot-cache" type="number" min="0" max="720" step="1" name="fds_chatbot[cache_hours]" value="{{ $settings['cache_hours'] }}"> jam
          <p class="description">Pertanyaan pembuka yang sama dijawab seketika dari cache. 0 = nonaktif. Cache otomatis diperbarui saat data drone, kontak, atau pengaturan ini berubah.</p>
        </td>
      </tr>
    </table>
    @php(submit_button('Simpan Pengaturan'))
  </form>

  <form method="post" action="{!! esc_url($action_url) !!}">
    @php(wp_nonce_field('fds_chatbot_test'))
    <input type="hidden" name="action" value="fds_chatbot_test">
    @php(submit_button('Uji Model Aktif', 'secondary'))
  </form>
</div>
