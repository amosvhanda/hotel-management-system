@if ($room_numbers->isEmpty())
    <p class="text-secondary mb-0">No free room numbers for these dates. Change the stay dates or free a room first.</p>
@else
    <p class="text-secondary mb-3">Pick a room number to assign to this booking.</p>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Room number</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($room_numbers as $room_number)
                    <tr>
                        <td class="fw-semibold">{{ $room_number->room_no }}</td>
                        <td class="text-end">
                            <a href="{{ route('assign_room_store', [$booking->id, $room_number->id]) }}" class="btn btn-sm btn-primary">
                                <i class="bx bx-check"></i> Assign
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
