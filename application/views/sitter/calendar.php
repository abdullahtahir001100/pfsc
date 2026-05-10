<!doctype html>
<html>

    <head>
        <title>Calendar – <?= $site_settings->site_name?></title>
        <?php $this->load->view('includes/site-master'); ?>
        <style>
        .fc-time {
            display: none;
        }
        </style>
    </head>

    <body id="home-page">
        <?php get_header(); ?>
        <main>


            <section id="dash" class="new_calendar">
                <div id="schedule">
                    <div class="contain">
                        <div class="head">
                            <!-- <h1 class="secHeading">Calendar</h1> -->
                        </div>
                        <div class="blk">
                            <div id="calendar"></div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- dash -->


            <!-- Calendar -->
            <link type="text/css" rel="stylesheet" href="<?= base_url('assets/css/fullcalendar.min.css') ?>">
            <script type="text/javascript" src="<?= base_url('assets/js/moment.min.js') ?>"></script>
            <script type="text/javascript" src="<?= base_url('assets/js/fullcalendar.min.js') ?>"></script>
            <script type="text/javascript">
            $(function() {
                $('#calendar').fullCalendar({
                    header: {
                        left: 'prev, next today',
                        center: 'title',
                        right: 'month, basicWeek, basicDay'
                    },
                    // defaultDate: '2019-10-04',
                    navLinks: true, // can click day/week names to navigate views
                    editable: true,
                    eventLimit: true, // allow "more" link when too many events
                    events: [
                        <?php foreach ($rows as $key => $row): ?> {
                            title: '<?= $row->title.' with '.$row->mem_name?>',
                            start: '<?= $row->start_date?>',
                            end: '<?= $row->end_date?>',
                            url: '<?= site_url(($row->status != 2 && $row->completed != 2 ? 'request':'booking').'-detail/'.$row->encoded_id)?>'
                        },
                        <?php endforeach ?>
                        /*{
                                title: 'All Day Event',
                                start: '2020-10-12'
                            },
                            {
                                title: 'Long Event',
                                start: '2020-10-06',
                                end: '2020-10-08'
                            },
                            {
                                id: 999,
                                title: 'Repeating Event',
                                start: '2020-10-16T16:00:00'
                            },
                            {
                                id: 999,
                                title: 'Repeating Event',
                                start: '2020-10-22T16:00:00'
                            },
                            {
                                title: 'Conference',
                                start: '2020-10-04',
                                end: '2020-10-04'
                            },
                            {
                                title: 'Meeting',
                                start: '2020-10-29T10:30:00',
                                end: '2020-10-28T12:30:00'
                            },
                            {
                                title: 'Lunch',
                                start: '2020-10-31T12:00:00'
                            },
                            {
                                title: 'Meeting',
                                start: '2020-10-04T14:30:00'
                            },
                            {
                                title: 'Happy Hour',
                                start: '2020-10-04T17:30:00'
                            },
                            {
                                title: 'Dinner',
                                start: '2020-10-04T20:00:00'
                            },
                            {
                                title: 'Birthday Party',
                                start: '2020-10-19T07:00:00'
                            },
                            {
                                title: 'Click for Google',
                                url: 'http://google.com/',
                                start: '2020-10-04'
                            }*/
                    ]
                });
            });
            </script>
        </main>
        <?php $this->load->view('includes/footer');?>
    </body>

</html>