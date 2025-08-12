<?php
$categories = [
  'Cinematic',
  'Electronic',
  'Ambient',
  'Hip-Hop',
  'Game',
  'UI/UX',
  'Nature',
  'Foley'
];

// Each pack has 8 sounds; only the first is previewable
$soundPacks = [
  [
    'id' => 'cinematic_impact_01',
    'title' => 'Cinematic Impacts Vol. 1',
    'category' => 'Cinematic',
    'price' => 12.00,
    'coverVideoUrl' => 'https://samplelib.com/lib/preview/mp4/sample-5s.mp4',
    'previewAudioUrl' => 'https://www2.cs.uic.edu/~i101/SoundFiles/StarWars60.wav',
    'sounds' => [
      'Impact Deep Boom (preview)',
      'Riser Metallic',
      'Whoosh Hit',
      'Sub Drop',
      'Trailer Slam',
      'Reverse Impact',
      'Crunch Hit',
      'Distorted Boom'
    ]
  ],
  [
    'id' => 'electro_glitch_01',
    'title' => 'Electro Glitches',
    'category' => 'Electronic',
    'price' => 9.00,
    'coverVideoUrl' => 'https://samplelib.com/lib/preview/mp4/sample-10s.mp4',
    'previewAudioUrl' => 'https://www2.cs.uic.edu/~i101/SoundFiles/ImperialMarch60.wav',
    'sounds' => [
      'Glitch Pop (preview)',
      'Data Zap',
      'Circuit Break',
      'Pixel Crackle',
      'Error Pulse',
      'Buzz Click',
      'Robot Stutter',
      'Digital Tear'
    ]
  ],
  [
    'id' => 'ambient_textures_01',
    'title' => 'Ambient Textures',
    'category' => 'Ambient',
    'price' => 11.00,
    'coverVideoUrl' => 'https://samplelib.com/lib/preview/mp4/sample-15s.mp4',
    'previewAudioUrl' => 'https://www2.cs.uic.edu/~i101/SoundFiles/BabyElephantWalk60.wav',
    'sounds' => [
      'Airy Pad (preview)',
      'Glass Swell',
      'Distant Haze',
      'Fog Drone',
      'Noir Space',
      'Warm Shimmer',
      'Subtle Wind',
      'Soft Hum'
    ]
  ],
  [
    'id' => 'hiphop_drums_01',
    'title' => 'Hip-Hop Drum Kit',
    'category' => 'Hip-Hop',
    'price' => 14.00,
    'coverVideoUrl' => 'https://samplelib.com/lib/preview/mp4/sample-20s.mp4',
    'previewAudioUrl' => 'https://www2.cs.uic.edu/~i101/SoundFiles/Front_Center.wav',
    'sounds' => [
      'Kick 808 (preview)',
      'Snare Crack',
      'Hi-hat Tight',
      'Clap Wide',
      'Rim Shot',
      'Perc Click',
      'Open Hat',
      'Crash FX'
    ]
  ],
  [
    'id' => 'game_sfx_01',
    'title' => 'Game SFX Essentials',
    'category' => 'Game',
    'price' => 10.00,
    'coverVideoUrl' => 'https://samplelib.com/lib/preview/mp4/sample-30s.mp4',
    'previewAudioUrl' => 'https://www2.cs.uic.edu/~i101/SoundFiles/CantinaBand60.wav',
    'sounds' => [
      'Coin Pickup (preview)',
      'Power Up',
      'Laser Shot',
      'Explosion Soft',
      'Jump Blip',
      'Damage Beep',
      'Level Up',
      'UI Click'
    ]
  ],
  [
    'id' => 'ui_clicks_01',
    'title' => 'UI Clicks & Taps',
    'category' => 'UI/UX',
    'price' => 6.00,
    'coverVideoUrl' => 'https://samplelib.com/lib/preview/mp4/sample-12s.mp4',
    'previewAudioUrl' => 'https://www2.cs.uic.edu/~i101/SoundFiles/PinkPanther30.wav',
    'sounds' => [
      'Click Soft (preview)',
      'Tap Wood',
      'Select Beep',
      'Deselect Pop',
      'Toggle On',
      'Toggle Off',
      'Menu Open',
      'Menu Close'
    ]
  ],
  [
    'id' => 'nature_loops_01',
    'title' => 'Nature Loops',
    'category' => 'Nature',
    'price' => 8.00,
    'coverVideoUrl' => 'https://samplelib.com/lib/preview/mp4/sample-7s.mp4',
    'previewAudioUrl' => 'https://www2.cs.uic.edu/~i101/SoundFiles/CymbalCrash.wav',
    'sounds' => [
      'Forest Birds (preview)',
      'Rain Soft',
      'River Flow',
      'Wind Trees',
      'Cave Drip',
      'Campfire',
      'Ocean Shore',
      'Thunder Distant'
    ]
  ],
  [
    'id' => 'foley_pack_01',
    'title' => 'Foley Essentials',
    'category' => 'Foley',
    'price' => 7.00,
    'coverVideoUrl' => 'https://samplelib.com/lib/preview/mp4/sample-9s.mp4',
    'previewAudioUrl' => 'https://www2.cs.uic.edu/~i101/SoundFiles/taunt.wav',
    'sounds' => [
      'Footstep Gravel (preview)',
      'Door Creak',
      'Cloth Rustle',
      'Key Jingle',
      'Chair Slide',
      'Glass Clink',
      'Paper Flip',
      'Bag Zip'
    ]
  ]
];

// Free sounds: reuse some packs as free or mark subset free
$freePacks = [
  'ui_clicks_01',
  'nature_loops_01'
];