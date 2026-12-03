<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('gantangan:close-registrations')->hourly();
