<?php

// all the text used by the seeder. write your own here, then run:
// php artisan migrate:fresh --seed
//
// images: put .png or .jpg files in database/seeders/images and they get added to the first few posts

return [

    'passenger' => [
        'name' => 'Luke Skywalker',
        'bio' => 'Just an orphaned passenger trying to get home.',
    ],

    'attendant' => [
        'name' => 'C3P0',
        'bio' => 'Droid attendant at your service.',
    ],

    'other_users' => [
        ['name' => 'Chewbacca', 'bio' => 'rrrrrgghhh'],
        ['name' => 'Frozen Han Solo', 'bio' => 'Not too comfortable here'],
        ['name' => 'Glup Shitto', 'bio' => 'Im not even real lol.'],
        ['name' => 'Jar Jar Binks', 'bio' => 'Mesa never been off of Naboo before'],
        ['name' => 'Darth Maul', 'bio' => 'Just a Sith trying to find love'],
        ['name' => 'Obi Wan Kenobi', 'bio' => 'Order 66 Survivor'],

   
        ],

    // category has to be general, announcement or seat_swap
    'posts' => [
        ['category' => 'seat_swap', 'content' => 'Wookie in 7C smells terrible'],
        ['category' => 'general', 'content' => 'Flight attendant is fluent in 6 million forms of communication but still can\'t get me a coffee.'],
        ['category' => 'general', 'content' => 'This 777 sure cant do the Kessel run in less than 12 parsecs.'],
        ['category' => 'general', 'content' => '4,5,1,2,3,6,7,8 is the correct order, dont need to watch 9'],
        ['category' => 'seat_swap', 'content' => 'Will swap my middle seat for anything not next to a Gamorrean guard.'],
        ['category' => 'general', 'content' => 'Pretty sure the in-flight meal is just reheated bantha.'],
        ['category' => 'general', 'content' => 'Who brought a porg on board? It keeps screaming at the window.'],
        ['category' => 'seat_swap', 'content' => 'Looking for a window seat so I can watch the hyperspace jump.'],
        ['category' => 'general', 'content' => 'Turbulence feels like an asteroid field out there.'],
        ['category' => 'general', 'content' => 'Lost my lightsaber somewhere near row 9, it\'s the blue one.'],
    ],


    'passenger_posts' => [
        ['category' => 'general', 'content' => 'Anybody want to play Holochess?'],
    ],

    'attendant_posts' => [
        ['category' => 'announcement', 'content' => 'Has anyone seen a small blue droid?'],
    ],

    // picked at random for comments on posts
    'comments' => [
        'BOORING!!!!!',
        'Are we gonna make it to Endor on time?',
        'I have a bad feeling about this.',
        'rrraaaagghh',
        'These aren\'t the snacks I was looking for.',
        'Never tell me the odds of the wifi working.',
        'Laugh it up, fuzzball.',
        'Help me, cabin crew, you\'re my only hope.',
        'I find your lack of legroom disturbing.',
        'Same, the seat won\'t recline either.',
        'Who keeps kicking my seat? I know it\'s a Wookie.',
        'This is where the fun begins.',
        'Hello there.',
        'That\'s no moon, that\'s the drinks trolley.',
        'Do or do not, there is no inflight wifi.',
        'Who left a lightsaber in the overhead bin?',
        'Pretty sure the guy in 12B is a Sith.',
        'Seat 3A is crying again, I think it\'s Anakin.',
        'You were the chosen one! You were supposed to bring snacks!',
        'Anyone got a spare charger? My droid is dying.',
        'Captain says 20 more minutes. Captain has said that 4 times.',
    ],

    // picked at random for comments on lavatories
    'lavatory_comments' => [
        'Poo or poo not, there is no try.',
        'It\'s a trap! Out of toilet paper.',
        'Smells like the trash compactor in there.',
        'Lock is broken, the door will not hold.',
        'Clean and tidy, thanks crew.',
        'The tap only gives out cold water, it\'s like Hoth in there.',
        'Someone has been in there since we left Tatooine.',
        'Mirror is foggier than Dagobah.',
        'Hand dryer sounds like a TIE fighter.',
        'No soap, but plenty of sand. I hate sand.',
        'Booked a slot and it was actually free on time, nice.',
        'Door says vacant but I can hear breathing. Vader?',
    ],

];
