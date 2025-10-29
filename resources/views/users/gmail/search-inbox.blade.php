@if (count($emails))
    <table class="table table-inbox table-hover" id="gmail-search-result">
        <tbody>
            @foreach ($emails as $email)
                <tr class="{{ $email['unread'] ? 'unread active' : '' }}"
                    data-href="{{ route('gmail.message.show', $email['id']) }}" style="cursor: pointer;">
                    <td class="inbox-small-cells">
                        <input type="checkbox" class="mail-checkbox" />
                    </td>
                    <td class="inbox-small-cells"><i class="fa fa-star"></i></td>
                    <td class="view-message dont-show">{{ $email['from'] }}</td>
                    <td class="view-message">
                        {{ $email['subject'] }} {{ Str::limit($email['body'], 100) }}
                    </td>
                    <td class="view-message inbox-small-cells">
                        <i class="fa fa-paperclip"></i>
                    </td>
                    <td class="view-message text-right">
                        {{ \Carbon\Carbon::parse($email['date'])->format('h:i A') }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@else
    <div class="text-center p-3">
        <strong>No emails found for your search.</strong>
    </div>
@endif

<script>
    $(document).on('click', 'tr[data-href]', function() {
        window.location = $(this).data('href');
    });
</script>
