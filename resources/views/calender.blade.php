<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kalender App</title>
    
    <!-- TUI Calendar CSS -->
    <link rel="stylesheet" href="https://uicdn.toast.com/tui-calendar/latest/tui-calendar.css">
    <link rel="stylesheet" href="https://uicdn.toast.com/tui.date-picker/latest/tui-date-picker.css">
    
    <!-- Bootstrap für Modal -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        #calendar { height: 800px; }
        .modal-backdrop { display: none; }
    </style>
</head>
<body>
    <div class="container-fluid p-4">
        <h2 class="mb-3">Mein Kalender</h2>
        
        <div class="d-flex gap-2 mb-3">
            <button class="btn btn-primary" onclick="createNewEvent()">Neues Event</button>
            <a href="{{ route('export.pdf') }}" class="btn btn-success">PDF Export</a>
        </div>
        
        <div id="calendar"></div>
    </div>

    <!-- Event Modal -->
    <div class="modal fade" id="eventModal" tabindex="-1">
        <div class="modal-dialog">
            <form id="eventForm">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTitle">Event bearbeiten</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="eventId">
                        
                        <div class="mb-3">
                            <label>Titel*</label>
                            <input type="text" class="form-control" id="title" required>
                        </div>
                        
                        <div class="mb-3">
                            <label>Beschreibung</label>
                            <textarea class="form-control" id="description" rows="3"></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label>Startdatum & -zeit*</label>
                            <input type="datetime-local" class="form-control" id="start_datetime" required>
                        </div>
                        
                        <div class="mb-3">
                            <label>Enddatum & -zeit*</label>
                            <input type="datetime-local" class="form-control" id="end_datetime" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" id="deleteBtn" onclick="deleteEvent()" style="display:none;">Löschen</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Abbrechen</button>
                        <button type="submit" class="btn btn-primary">Speichern</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://uicdn.toast.com/tui.code-snippet/latest/tui-code-snippet.js"></script>
    <script src="https://uicdn.toast.com/tui.time-picker/latest/tui-time-picker.js"></script>
    <script src="https://uicdn.toast.com/tui.date-picker/latest/tui-date-picker.js"></script>
    <script src="https://uicdn.toast.com/tui-calendar/latest/tui-calendar.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Kalender initialisieren
        const calendar = new tui.Calendar('#calendar', {
            defaultView: 'month',
            taskView: false,
            scheduleView: ['time'],
            useCreationPopup: false,
            useDetailPopup: false,
            template: {
                monthDayname: function(dayname) {
                    return '<span class="calendar-week-dayname-name">' + dayname.label + '</span>';
                }
            }
        });

        // Events laden
        function loadEvents() {
            fetch('/events')
                .then(res => res.json())
                .then(events => {
                    calendar.clear();
                    calendar.createSchedules(events);
                });
        }

        // Formular verarbeiten
        document.getElementById('eventForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const eventId = document.getElementById('eventId').value;
            const method = eventId ? 'PUT' : 'POST';
            const url = eventId ? `/events/${eventId}` : '/events';
            
            const data = {
                title: document.getElementById('title').value,
                description: document.getElementById('description').value,
                start_datetime: document.getElementById('start_datetime').value,
                end_datetime: document.getElementById('end_datetime').value,
                _token: document.querySelector('input[name="_token"]').value
            };
            
            fetch(url, {
                method: method,
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(() => {
                bootstrap.Modal.getInstance(document.getElementById('eventModal')).hide();
                loadEvents();
            });
        });

        // Neues Event erstellen
        function createNewEvent() {
            document.getElementById('eventForm').reset();
            document.getElementById('eventId').value = '';
            document.getElementById('modalTitle').textContent = 'Neues Event';
            document.getElementById('deleteBtn').style.display = 'none';
            new bootstrap.Modal(document.getElementById('eventModal')).show();
        }

        // Event bearbeiten
        calendar.on('clickSchedule', function(e) {
            const schedule = e.schedule;
            
            document.getElementById('eventId').value = schedule.id;
            document.getElementById('title').value = schedule.title;
            document.getElementById('description').value = schedule.body || '';
            document.getElementById('start_datetime').value = schedule.start.toISOString().slice(0, 16);
            document.getElementById('end_datetime').value = schedule.end.toISOString().slice(0, 16);
            
            document.getElementById('modalTitle').textContent = 'Event bearbeiten';
            document.getElementById('deleteBtn').style.display = 'inline-block';
            
            new bootstrap.Modal(document.getElementById('eventModal')).show();
        });

        // Event löschen
        function deleteEvent() {
            const eventId = document.getElementById('eventId').value;
            
            if(confirm('Event wirklich löschen?')) {
                fetch(`/events/${eventId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                    }
                })
                .then(() => {
                    bootstrap.Modal.getInstance(document.getElementById('eventModal')).hide();
                    loadEvents();
                });
            }
        }

        // Beim Laden initialisieren
        loadEvents();
    </script>
</body>
</html>