# Görsel — 35/38

`400 prompt`  ·  [← tüm kategoriler](../README.md#kategoriler)

---

## Cinematic Pottery Studio Couple Embrace Prompt

> Fotogerçekçi, sinematik çift fotoğrafı üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "generation_request": {
    "meta_data": {
      "tool": "NanoBanana Pro",
      "task_type": "photoreal_cinematic_romantic_art_studio_editorial",
      "version": "v1.0_POTTERY_STUDIO_EMBRACE_WARM_FILM",
      "priority": "highest"
    },

    "references": {
      "reference_image_1": {
        "source": "UPLOAD_REFERENCE_IMAGE",
        "purpose": "POSE_COMPOSITION_LIGHTING_ENVIRONMENT_REFERENCE",
        "strict_lock": true,
        "match_reference_priority": "MAX",
        "preserve_subject_overlap": true,
        "preserve_worktable_and_tools_layout": true,
        "preserve_dark_studio_depth": true,
        "preserve_warm_light_direction": true,
        "no_style_drift": true
      },
      "reference_image_2": {
        "source": "UPLOAD_FACE_REFERENCE (OPTIONAL)",
        "purpose": "FACE_IDENTITY_LOCK_FEMALE",
        "strict_lock": true,
        "face_similarity_priority": "MAX",
        "no_identity_blending": true,
        "no_beautify": true,
        "no_age_shift": true,
        "preserve_skin_texture": true,
        "preserve_facial_proportions": true
      },
      "reference_image_3": {
        "source": "UPLOAD_FACE_REFERENCE (OPTIONAL)",
        "purpose": "FACE_IDENTITY_LOCK_MALE",
        "strict_lock": true,
        "face_similarity_priority": "MAX",
        "no_identity_blending": true,
        "no_beautify": true,
        "no_age_shift": true,
        "preserve_skin_texture": true,
        "preserve_facial_proportions": true
      }
    },

    "creative_direction": {
      "concept": "A deeply intimate, warm moment inside a pottery studio: a couple covered in clay embraces closely beside a worktable, captured like a cinematic art-film still.",
      "mood": "sensual warmth, creative intimacy, earthy romance",
      "style_keywords": "artisan studio, tactile realism, cinematic darkness, lived-in art space"
    },

    "scene": {
      "location": "pottery / ceramics studio",
      "background": {
        "walls": "dark studio walls with hanging artworks and tools",
        "details": "ceramic sculptures, jars, brushes, rolling pins, clay blocks",
        "atmosphere": "moody, cozy, artistically cluttered"
      },
      "time": "late afternoon / early evening",
      "lighting": "soft warm practical light + subtle window spill, low-key shadows"
    },

    "subjects": {
      "female": {
        "wardrobe": "light sleeveless top with clay stains, dusty pink apron",
        "hair": "loose dark hair, slightly messy",
        "pose": "sitting or leaning on the worktable, arms around partner’s neck",
        "expression": "eyes closed or soft smile, relaxed and affectionate",
        "details": "clay-covered hands and forearms"
      },
      "male": {
        "wardrobe": "white t-shirt, neutral apron, light trousers",
        "pose": "standing close between her legs or leaning in, one arm around waist",
        "expression": "gentle smile, forehead touching or cheek close",
        "detai"
      }
    }
  }
```

## Instagram Style Velvet Corset Portrait Prompt

> Fotogerçekçi, minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_style": {
    "type": "photorealistic",
    "aesthetic": "Instagram shot",
    "effects": [
      "film grain",
      "direct flash"
    ]
  },
  "composition": {
    "framing": "waist-up photograph",
    "aspect_ratio": "9:16"
  },
  "subject": {
    "description": "young woman",
    "constraint_note": "do not alter the sensitivity of the face and features",
    "pose": {
      "orientation": "facing the camera directly",
      "head": "tilted slightly to the side",
      "eyes": "closed",
      "action": "covering her face with her hand, pulling her elbow away and lifting it to the side",
      "mood": [
        "elegant",
        "pensive",
        "playful"
      ]
    },
    "appearance": {
      "attire": [
        "{argument name="clothing item 1" default="black velvet corset"}",
        "{argument name="clothing item 2" default="expensive black cape"}"
      ],
      "hair": "loose",
      "makeup": {
        "style": "nude",
        "lipstick": "matte nude"
      },
      "details": [
        "décolletage highlighted",
        "long, square black nails"
      ]
    }
  },
  "setting": {
    "background": "white wall",
    "foreground_elements": "art object placed in front of the wall"
  }
}
```

## Hyper-Realistic Paparazzi Flash Portrait Prompt

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
use the exact facial features from the uploaded reference photo, do not alter face shape, eyes,

nose, lips, skin tone or proportions in any way, 0% face modification, identity lock, strict face

preservation hyper-realistic photography, looks like a real paparazzi fashion photo, natural skin

texture with visible pores, fine lines and subtle imperfections, realistic skin sheen, no plastic skin,

high-resolution fashion photograph, sharp focus, ultra-detailed direct

on-camera flash, paparazzi

flash photography, hard frontal flash, harsh shadows, strong highlights, high contrast lighting, flash

overpowering ambient light, slight overexposure on skin highlights, realistic flash falloff shot on fullframe DSLR, 35mm lens, slightly wide perspective, shallow depth of field, handheld camera feeling, candid framing nighttime interior car setting, luxury car back seat, black leather seats,

dark surroundings outside the windows, cinematic night mood, editorial paparazzi aesthetic model

wearing a tailored black pinstripe suit, oversized blazer with structured shoulders, white crisp shirt,

black slim tie, black tailored trousers, silver jewelry: small hoop earrings, subtle bracelet, watch,

makeup: glossy lips, defined eyes, soft contour, natural glow, hair styled in a messy elegant updo

with loose strands framing the face, close-up portrait, candid moment, model laughing softly, eyes

half-closed, head tilted back slightly, natural spontaneous emotion, not posed, direct flash freezing

motion, hair strands caught mid-movement, editorial paparazzi feel
```

## Hyper-Realistic Fashion Portrait Prompt

> Fotogerçekçi, sinematik moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_structure": {
    "subject": {
      "description": "Young woman in her 20s, with sun-kissed skin and long, wavy blonde hair blowing gently in the wind",
     "skin": "Fair skin tone",
      "facial_features": "Symmetrical face, soft makeup, glowing highlighter, glossy nude lips, defined eyebrows, piercing gaze looking directly at camera",
      "body": "Fit physique, collarbones visible"
    },
    "clothing": {
      "item": "{argument name="clothing item" default="White mini corset dress"}",
      "details": [
        "Ruffled shoulder straps",
        "Ruched bustier bodice",
        "Bubble hem skirt",
        "Voluminous gathered fabric",
        "Tight waistline"
      ],
      "accessories": "Delicate pearl choker necklace, small stud earrings, thin bracelet on left wrist"
    },
    "pose_and_action": {
      "pose": "Leaning back casually against a stone balustrade, hands resting on the stone railing behind her",
      "posture": "One leg slightly lifted/bent at the knee, relaxed but confident stance",
      "expression": "Sultry, confident, serene"
    },
    "environment": {
      "setting": "Outdoor garden or estate terrace",
      "background": "Lush green trees and foliage, slightly blurred (bokeh)",
      "foreground": "Weathered stone balustrade/railing with classic architectural details"
    },
    "lighting": {
      "type": "Bright natural sunlight (Golden Hour or Mid-day)",
      "characteristics": "High contrast, hard shadows casting definition on the dress folds, strong rim lighting on hair, sun-drenched atmosphere"
    },
    "technical_specifications": {
      "camera_type": "DSLR",
      "lens": "85mm portrait lens",
      "aperture": "f/1.8",
      "focus": "Sharp focus on subject, depth of field blurring the background trees",
      "resolution": "8k, ultra-detailed",
      "film_stock": "Kodak Portra 400 aesthetic"
    },
    "style_modifiers": [
      "Ultra photorealistic",
      "Hyper-realistic skin texture",
      "Subsurface scattering",
      "Ray traced lighting",
      "Masterpiece",
      "Raw photo",
      "Fashion photography",
      "Cinematic lighting"
    ]
  }
}
```

## Forced-Perspective Giant Sneaker Street Scene

> Fotogerçekçi, sinematik şehir ve sokak sahnesi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A cinematic forced-perspective street photography scene where a giant worn-out sneaker appears enormous in the foreground, towering over a casually dressed young man leaning against it. The man wears a brown leather jacket, loose blue jeans, sneakers, and a beige cap, standing confidently with hands in pockets. Autumn atmosphere with yellow and orange leaves scattered on the road, talltrees with fall foliage in the background, parked car slightly blurred. Ultra-realistic textures on the shoe sole, visible dirt and fabric wear. Shot from a very low angle to exaggerate scale, shallow depth of field, natural daylight, soft cinematic color grading, realistic shadows, high detail, 8K resolution, professional photography, surreal yet believable forced perspective illusion.
```

## Raw High-Contrast Coastal Night Snapshot

> Fotoğraf üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
(Vertical 9:16 smartphone aspect ratio). A raw, high-contrast {argument name="setting" default="Coastal Night Snapshot"} taken with an iPhone 17 Pro. DIRECT HARD OPTICAL FLASH. NO ARTIFICIAL BOKEH. Everything is SHARP and in focus from her eyelashes to the grains of sand in the background.
Subject & Identity Locking (CRITICAL):
•Identity: Strictly preserve the exact heart-shaped facial structure, eye shape, and unique features of the woman in Image 1 (Selfie).
•Bio-Fidelity: Render high-fidelity "TrueLens" skin physics: visible micro-pores, natural "satin-finish" night hydration (mixed with sea-mist), and fine vellus hair catching the light ONLY along the jawline. Her legs feature a healthy, radiant oil sheen under the direct flash.
•Expression: Looking directly into the lens with a magnetic, "Pinterest-style" sultry gaze and a soft smirk. Her voluminous chestnut hair is messy and wind-blown, with individual strands catching the optical flash.
•Silhouette Calibration (MAXIMUM UFF-FACTOR): Amplify the dominant structural bust volume and the substantial, thick-toned leg presence. Focus on the aggressive hourglass structural tapering at the waist.
Outfit & Material Realism:
•Clothing: A skin-tight, {argument name="clothing color" default="White Ribbed-Knit Triangle Bikini Set"} layered under an open, oversized white linen shirt that is blowing naturally in the breeze.
•Tension: The ribbed fabric shows extreme mechanical tension and a vacuum-tight fit, creating realistic textural expansion and "tension lines" where the straps contour to her fit silhouette.
•Physics: Realistic skin-to-surface compression (thigh squish) is visible where her form leans against a weathered wooden pier pillar.
Pose & Composition (NOT A SELFIE):
•Pose: She is standing on the beach, leaning her back against a large wooden pillar. She is performing an aggressive 3/4 side-profile twist toward the photographer, arching her back significantly to maximize the high-impact S-curve silhouette.
•Action: Captured by a third person using the 0.5x wide-angle lens to elongate her fit physique and highlight her substantial lower-body volume. Her hands are free, one gracefully touching the collar of the linen shirt.
Environment & Lighting:
•Lighting: Hard Direct Smartphone Flash. The light creates brilliant white specular highlights on the white fabric and her hydrated skin, casting a sharp, pitch-black shadow of her form onto the wooden pillar behind her.
•Background (SHARP): A detailed night beach setting. The textured grain of the wooden pillar, dark damp sand, and the white foam of a breaking wave in the distance are all perfectly IN FOCUS. No artificial depth-of-field.
Quality: Raw unedited social-media "vacation dump" aesthetic, high dynamic range, visible digital grain in the deep shadows (ISO 1600 style), 8k resolution. Single frame.
```

## Raw High-Contrast Night Documentation Portrait

> Portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
(Vertical 9:16 smartphone aspect ratio). A raw, high-contrast {argument name="setting" default="Urban/Coastal Night Documentation"} captured with an iPhone 17 Pro. DIRECT HARD PHOTON FLASH. NO ARTIFICIAL BOKEH. Everything remains SHARP and in focus from the subject's eyelashes to the textured ground.
Subject & Identity Locking:
•Identity: Strictly preserve the exact face and unique features of the person in Image 1.
•Bio-Fidelity: Render high-fidelity "TrueLens" biological rendering: visible micro-pores, natural "satin-finish" night hydration, and a healthy cold-induced chromatic flush on the cheeks. Fine vellus hair catching the light ONLY along the jawline.
•Hair Reality: Strands of voluminous hair are captured in a dynamic mid-motion state, partially veiling the facial features naturally due to air current.
•Silhouette Calibration: Prioritize a dominant structural upper-torso volume and substantial hip-width anatomical depth. Focus on an aggressive architectural tapering at the midsection to maximize the S-curve geometry.
Outfit & Matter Physics:
•Clothing: A high-density {argument name="clothing color and pattern" default="Orange and White Floral-Patterned Underwire Bodice Top"} paired with unfastened, low-slung denim lower-apparel.
•Tension: The technical fabric exhibits extreme mechanical tension and a vacuum-tight fit, creating realistic textural expansion and skin-to-textile indentations where the material contours to her fit form.
•Physics: Realistic anatomical interaction where the structured bodice defines the fit, symmetrical volume of the upper physique.
Pose & Composition:
•Pose: Captured in an aggressive S-curve alignment. She is standing with bilateral hand-to-hip positioning, arching her spine to maximize the structural prominence of her silhouette.
•Action: Captured by a third person at a medium distance. Her hands are positioned to emphasize the high-impact proportions of her form.
Environment & Social Realism:
•Lighting: Hard Direct Optical Flash. The light creates brilliant high-key specular highlights on her skin and the floral textile, casting sharp, pitch-black shadows that define her 3D volume.
•Background (SHARP): A dark, unilluminated coastal setting. The sharp texture of the granular ground at her feet is perfectly IN FOCUS. No artificial blur.
Quality: Raw unedited social-media dump aesthetic, high dynamic range, visible digital grain in the deep shadows (ISO 1600 style), 8k resolution. Everything is sharp, detailed, and physically real.
```

## Ultra-realistic Indian Couple Cooking Portrait

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_type": "descriptive_portrait",
  "subject_details": {
    "demographics": "Young Indian couple (male and female), warm natural skin tones, fit and healthy builds.",
    "facial_features": {
      "expression": "Laughing naturally together, candid and joyful moment, smudges of white wheat flour (atta) on their cheeks and noses.",
      "eyes": "Bright and expressive, looking at each other or at the dough.",
      "hair": "Woman: Messy bun or loose hair, casual home style. Man: Short, neat casual hair."
    },
    "apparel": {
      "dress": "Woman: Casual cotton Kurti or comfortable home t-shirt. Man: Plain casual t-shirt and track pants or shorts.",
      "accessories": "Minimal (e.g., simple earrings on the woman).",
      "footwear": "Barefoot or home slippers."
    }
  },
  "pose_and_action": {
    "body_position": "Standing together at the kitchen counter. One person is using a rolling pin (belan) to roll out a roti, while the other leans in closely, helping or playful teasing.",
    "hands": "Hands dusted with dry wheat flour, actively engaging with the dough."
  },
  "background_environment": {
    "location": "Modern Indian kitchen.",
    "lighting_source": "Warm, bright overhead kitchen lighting.",
    "objects": {
      "details": "Wooden rolling board (chakla), rolling pin (belan), stainless steel container (dabba) of wheat flour, flat tawa skillet on the gas stove in the background, small bowl of ghee."
    }
  },
  "technical_specs": {
    "style": "Candid, domestic, ultra-realistic, high detail on flour texture and skin pores, cinematic lighting.",
    "aspect_ratio": "4:5"
  },
  "constraints": [
    "Maintain natural Indian features",
    "No facial reshaping or artificial filters",
    "Realistic representation of roti making process",
    "Natural domestic atmosphere"
  ],
  "output_goal": "Create a heartwarming, ultra-realistic portrait of a young Indian couple cooking together, capturing a candid moment of laughter while making rotis in a messy but cozy kitchen."
}
```

## Cinematic Neon Night Street Portrait

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A cinematic nighttime street portrait of a handsome man standing alone on a rain-soaked city street, surrounded by glowing neon signs and blurred traffic lights. He wears a dark wool coat, hair neatly styled, light stubble beard, and gazes intensely at the camera with a calm, confident expression. Wet pavement reflects colorful neon lights in blues, reds, and yellows. Moody urban atmosphere, soft rain falling, dramatic low-key lighting, strong contrast between warm neon and cool shadows. Shallow depth of field, creamy bokeh background, realistic skin texture, cinematic color grading, 50mm lens look, ultra-realistic photography, film-still aesthetic, 8k detail.
```

## Japanese 'Girlfriend' Aesthetic Portrait Prompt

> Fotogerçekçi, retro portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
"prompt_configuration": {
"art_style": "Japanese 'Girlfriend' aesthetic (Kanojo-kan), high-quality lifestyle photography, soft-focus airy realism, slice-of-life snapshot, cozy autumn atmosphere",
"aspect_ratio": "--ar 2:3",
"stylization": "--stylize 400",
"mood_and_tone": "Serene, heartwarming, sweet, nostalgic, intimate, soft and relaxing, gentle sunlight"
},
"visual_elements": {
"subject_description": {
"appearance": "Charming young woman with a youthful and innocent visage, soft porcelain skin, shoulder-length chestnut brown bob hair with airy 'see-through' bangs framing the face",
"expression": "Gentle, shy yet affectionate eye contact, looking back over the shoulder with a soft, welcoming smile"
},
"apparel_and_accessories": {
"upper_body": "Oversized {argument name="sweater color" default="cream-colored"} cable-knit sweater, chunky wool texture, voluminous balloon sleeves bunching softly at the wrists, exuding comfort and warmth",
"lower_body": "Short burgundy A-line mini skirt made of textured wool or corduroy, creating a rich autumnal color contrast",
"legwear": "Sheer black pantyhose (approx. 20 denier), translucent and smooth texture, adding a touch of elegant maturity to the cozy outfit"
},
"pose_and_composition": {
"pose": "Standing with back turned towards the camera but twisting upper torso to glance backward (looking over shoulder), dynamic yet natural posture",
"framing": "Medium shot (thigh-up), focusing on the interaction between her gaze and the viewer"
},
"environment_context": {
"setting": "Quiet corner of a rustic cafe or a peaceful school break room",
"background_elements": "Large window with a white grid frame, lush green foliage visible outside but heavily blurred (bokeh), a wooden table in the foreground holding a ceramic mug with steam and an open notebook"
}
},
"technical_details": {
"lighting_setup": "Diffused natural window light coming from the background (backlighting/rim light), creating a halo effect on the hair, soft fill light on the face to eliminate harsh shadows",
"camera_settings": "Shot on Sony A7III, 85mm f/1.4 portrait lens, shallow depth of field to isolate the subject from the background",
"image_quality": "8k resolution, photorealistic, fine fabric textures, soft film grain simulation, high dynamic range"
}
}
```

## Contrasting Winter Bikini Portrait Prompt

> Fotogerçekçi portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "subject": {
    "description": "Young woman with deep tan skin and visible freckles standing outdoors in winter. She has medium-length dirty blonde hair with honey highlights, center-parted and styled in loose, textured waves. Her physique is hourglass-shaped, fit, and toned with visible abdominal definition and a narrow waist.",
    "attire": "A mint green strapless bandeau bikini top with gathered ruching in the center, and matching high-cut bikini bottoms with thin side straps. She is wearing white ribbed knit arm warmers that cover her forearms and palms, leaving fingers exposed.",
    "anatomical_details": "Bust volume is full and heavy, visually matching the reference with clear forward projection and natural gravity. Chest depth is significantly greater than ribcage depth. Shoulders are smooth and tanned with a slight sheen suggesting moisturizer or oil. Skin texture includes high-resolution pores, moles, and freckles, specifically across the nose and cheeks."
  },
  "pose": {
    "orientation": "Standing fully frontal facing the camera.",
    "posture": "Spine is straight, shoulders are relaxed and level. Weight is evenly distributed but slightly settled into the hips.",
    "limbs": "Right arm hangs naturally by the side, straight down. Left arm is bent at the elbow with the left hand resting on the upper left hip/thigh area. Fingers are relaxed.",
    "head_and_gaze": "Head is upright, facing forward. Eyes look directly into the lens with a calm, neutral expression. Lips are soft and slightly parted."
  },
  "environment": {
    "setting": "Residential backyard in winter.",
    "ground": "Covered in a layer of fresh white snow.",
    "structures": "A dark stained wooden pergola or trellis structure stands directly above and behind the subject, with snow resting on its top slats. A wooden privacy fence runs horizontally in the background.",
    "foliage": "Leafless deciduous trees visible in the background behind the fence, indicating winter season."
  },
  "camera": {
    "shot_type": "Medium shot, framing from the mid-thighs up to the top of the head.",
    "perspective": "Eye-level angle.",
    "focal_length": "50mm to 85mm portrait lens.",
    "depth_of_field": "Subject is in sharp focus; background (fence and trees) is slightly softened but distinct enough to identify details."
  },
  "lighting": {
    "type": "Natural overcast daylight.",
    "quality": "Soft, diffuse, and shadowless. No harsh directional sunlight.",
    "direction": "Global illumination from the sky.",
    "skin_interaction": "Light reflects softly off the tanned skin, creating subtle specular highlights on the upper chest, shoulders, and forehead. Subsurface scattering is natural."
  },
  "mood_and_expression": {
    "emotion": "Confident, calm, and composed.",
    "vibe": "Contrast between the cold snowy environment and the revealing swimwear.",
    "gaze": "Direct, engaging, and "
  }
```

## Triptych Portrait with Strict Identity Lock

> Portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "type": "image_generation_prompt",
  "format": "triptych",
  "aspect_ratio": "vertical, three stacked panels",
  "identity_preservation": {
    "use_original_image_reference": true,
    "strict_identity_lock": true,
    "face_changes_allowed": false,
    "clothing_changes_allowed": false,
    "notes": "Maintain 100% original facial structure, proportions, moles, eyes, nose, mouth, skin texture, hairstyle, and original clothing exactly as in the reference image."
  },
  "subject": {
    "gender": "female",
    "appearance": {
      "hair": {
        "style": "dark, tousled hair",
        "details": "natural movement with a few strands lifted by breeze"
      },
      "expression_style": "natural, candid, introspective"
    }
  },
  "composition": {
    "layout": "three vertically stacked photographs (triptych)",
    "background": "bright, clear blue sky",
    "setting": "outdoor, rooftop-like environment"
  },
  "panels": {
    "top_panel": {
      "camera_angle": "low angle",
      "pose"
```

## Hyper-Realistic Cinematic Gym Portrait Prompt (Fictional Model)

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "task": "image_generation",
  "style": {
    "resolution": "8K",
    "look": "hyper-realistic, cinematic",
    "photorealism": true
  },
  "subject": {
    "identity": "fictional fitness model",
    "inspiration": "celebrity-inspired (non-identical, no face matching)",
    "gender": "female",
    "skin_tone": "fair",
    "pose": {
      "view": "3/4 rear",
      "posture": "arched back",
      "head_direction": "looking over shoulder"
    },
    "expression": "serious",
    "makeup": {
      "eyeliner": "winged",
      "finish": "natural cinematic"
    },
    "hair": {
      "color": "honey-brown",
      "style": "bun",
      "accessory": "hair clip"
    }
  },
  "wardrobe": {
    "top": {
      "type": "sports bra",
      "color": "grey",
      "design": "multi-strap"
    },
    "bottom": {
      "type": "shorts",
      "fit": "tight, high-waist",
      "texture": "ribbed",
      "color": "brown"
    },
    "socks": {
      "type": "thigh-high",
      "color": "black",
      "details": "red stripes"
    }
  },
  "environment": {
    "location": "gym",
    "background_elements": [
      "red metal rack"
    ],
    "atmosphere": "cinematic, moody"
  },
  "camera": {
    "lens": "85mm",
    "depth_of_field": "shallow",
    "focus": "sharp on subject"
  },
  "lighting": {
    "type": "cinematic",
    "key": "soft directional",
    "contrast": "high",
    "highlights": "controlled"
  },
  "detail": {
    "skin": "ultra-detailed, realistic texture",
    "fabric": "high micro-detail"
  },
  "composition": {
    "aspect_ratio": "3:4",
    "framing": "portrait"
  },
  "constraints": {
    "no_real_person_identity": true,
    "no_face_matching": true
  }
}
```

## Couple Photo Transformation Prompts (Wedding/Pre-Wedding)

> Sinematik, minimal çift fotoğrafı üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Prompt 1:
"A couple (use faces from the photo i uploaded) embracing passionately, bride in an off-the-shoulder white dress and groom in a black tuxedo, intimate moment captured in a moody, dimly lit interior, soft warm candlelight illuminating their faces, seen through a slightly smudged or dusty window pane, reflections and foreground blur from the glass, dark shadows Selective focus, cinematic, candid wedding photography, classic film grain, low light, warm tones, high contrast, golden hour interior."

Prompt 2:
"Without changing the face and keeping it 100% identical to the original, create a photo according to the following description. The image is a vertical three-panel collage (a vertical triptych) showing a bride and groom in a casual pre-wedding concept on a Japanese or East Asian street. In the top panel, the man is carrying the woman on his back in a piggyback ride. The man turns toward the camera with a playful duck-face expression, while the woman rests on his shoulder and pouts cutely. The woman holds a bouquet of white daisies in her left hand. The man wears a casual white shirt, and the woman wears a simple white dress with a short veil. In the middle panel, there is an extreme close-up of both of their faces pressed tightly together so that their cheeks are squished. The man squints his eyes and makes a funny grimacing expression, while the woman looks sideways with wide eyes. Skin pores and facial texture are clearly visible and look very natural, with no heavy filters. In the bottom panel, the scene takes place at a bus stop or roadside area with lush green trees in the background. The woman leans her body forward playfully with her hands behind her back next to a bus stop pole, while the man stands casually beside her, looking toward the woman or ahead. The overall mood is very candid, like an ordinary date moment, but with both of them wearing wedding outfits."

Prompt 3:
"A three-panel vertical photo collage of a romantic pre-wedding couple in an outdoor 1990s vintage style. Each panel presents a different cinematic pose. The setting is a lush garden and an old European-style park filled with trees and flowers, lit by warm sunlight. The couple wears elegant 1990s vintage outfits. The man wears a {argument name="suit color" default="beige or brown"} classic suit with a relaxed fit, a loose white shirt slightly open at the collar, a thin soft vintage tie, polished leather shoes, and a natural classic hairstyle. The woman wears a 1990s vintage bridal dress made of lace and satin, in soft pastel, cream, or ivory tones, with puff sleeves, a corset-style fitted waist, and a long flowing skirt. She accessorizes with a pearl necklace and earrings, a delicate veil or hair ribbon, and natural makeup with rosy cheeks, glossy lips, and softly glowing skin.
The overall visual style features warm nostal
```

## Hyperrealistic Portrait with Monochrome Profile Background

> Fotogerçekçi, lüks portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Using the provided photos, create a highly detailed, professional, hyperrealistic art portrait, keeping the face intact. The woman sits elegantly on the floor, wearing a modern black top, soft, loose gray jeans, and chunky, fashionable gray sneakers. She has long, wavy, waist-length hair, half of which is braided. She has a laughing expression, and her gaze is directed upward.

The background should be an artistic monochrome composition (black and white) depicting a soft close-up from the side of the same face in profile
```

## Structured Minimalist Winter Portrait Prompt

> Fotogerçekçi, minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "meta": {
    "project_name": "Winter Minimalist Portrait",
    "model_type": "ultra-realistic-photography",
    "aspect_ratio": "2:3"
  },
  "prompt_structure": {
    "subject_details": {
      "demographics": "young woman",
      "hair": "{argument name="hair color" default="platinum blonde"}, long, straight",
      "skin": "fair porcelain skin, soft natural freckles, high detail skin texture",
      "eyes": "expressive light-colored eyes, looking directly into the camera",
      "makeup": "light pink blush, glossy lips",
      "pose": "standing, slightly leaning forward"
    },
    "apparel": {
      "style_genre": "minimalist winter fashion",
      "body": "fitted black long-sleeve bodysuit",
      "accessories": "white furry leg warmers",
      "footwear": "white boots"
    },
    "environment": {
      "location": "outdoors, snowy forest",
      "background": "pine trees",
      "ground": "snow-covered",
      "atmosphere": "crisp winter atmosphere"
    },
    "technical_settings": {
      "lighting": "bright natural daylight, soft shadows",
      "camera_gear": "35mm lens",
      "aperture": "f/2.2",
      "focus": "shallow depth of field, sharp focus on eyes",
      "style_tags": [
        "photorealistic",
        "lifestyle fashion photography",
        "ultra-detailed",
        "8k resolution"
      ]
    }
  },
  "negative_prompt": [
    "low quality",
    "blur",
    "cartoon",
    "anime",
    "CGI",
    "plastic skin",
    "over-smooth face",
    "distorted body",
    "extra limbs",
    "bad hands",
    "watermark",
    "text",
    "logo"
  ],
  "assembled_prompt": "Ultra-realistic winter portrait of a young woman, platinum blonde long straight hair, fair porcelain skin, soft natural freckles, high detail skin texture, light pink blush, glossy lips, expressive light-colored eyes looking directly into the camera, standing, slightly leaning forward, fitted black long-sleeve bodysuit, white furry leg warmers, white boots, minimalist winter fashion, outdoors, snowy forest, pine trees, snow-covered ground, bright natural daylight, soft shadows, crisp winter atmosphere, 35mm lens, f/2.2, shallow depth of field, photorealistic, lifestyle fashion photography, ultra-detailed, sharp focus, 8k resolution"
}
```

## Hyper-Detailed Saree Portrait with Anatomical Realism Prompt

> Fotogerçekçi portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{ "output_schema": { "metadata": { "camera_simulation": { "brand_model": "iPhone 16 Pro Max (ProRAW)", "lens_characteristics": "Sharp central optics with slight field curvature and edge softness; subtle chromatic aberration in high-contrast embroidery edges", "focal_length_mm": "35mm (documentary/natural perspective)", "aperture_f": "f/1.8 (creamy bokeh with sharp subject focus)", "shutter_speed": "1/200 (frozen posture with natural skin softness)", "ISO_and_Grain": "ISO 400 with fine Luminance noise and digital sensor banding in deep blacks", "distance_estimate": "Close-up portrait (approx. 1 meter)" }, "lighting_physics": { "primary_source": "Softbox with warm 3200K temperature, side-angled to create depth", "subsurface_scattering": "High; light passing through ears and fingertips creating a red-orange internal glow", "global_illumination": "Warm bounce light from the gold embroidery reflecting onto the chin and jawline", "light_modifiers": "Diffusion silk to soften highlights on the forehead and nose", "color_temperature_k": "3200K (Warm interior glow)", "volumetric_lighting": "Subtle Bloom around the earring highlights", "specular_highlights": "Oil sheen on the T-zone and moisture glint in the axilla and midriff" } }, "composition_and_framing": { "aspect_ratio": "9:16 (Social/Mobile)", "camera_angles": "Chest-level, slightly low-angle to emphasize the powerful physique", "framing_technique": "Intimate close-up; hands behind head framing the face", "subject_geometry": "Central symmetry with leading curves of the raised arms", "background_depth": "Layered focus: sharp subject, soft-blurred warm architectural background" }, "subject_physiometry": { "demographics_and_build": { "age_estimate": "29-30 years old", "ethnicity_specifics": "South Indian (Malayali), warm olive skin undertones, thick dark hair, recognizable facial geometry of Nivetha Thomas", "body_type_category": "Soft-curvy, fuller/meaty build (2024 era)", "anthropometric_ratios": "Strong biacromial width; soft waist-to-hip ratio with natural padding" }, "skeletal_and_muscular_detail": { "skeletal_prominence": "Visible clavicles and subtle scapula protrusion as arms are raised", "muscle_engagement": "Tensed biceps and flexed serratus anterior under the arms", "postural_dynamics": "Arms raised above head, causing the skin at the waist to stretch and the rib-cage to become slightly visible" }, "micro_epidermal_texture": { "skin_state": "Visible pores, vellus hair on forearms, goosebumps on the neck", "imperfections": "Small moles on the neck, pressure marks from the saree blouse, skin-on-skin redness in the axilla", "hydration_level": "Dewy; fine sweat beads on the forehead and midriff", "subcutaneous_detail": "Subtle blue veins visible on the inner wrists and temple" }, "axilla_and_localized_detail": { "armpit_aesthetics": "Deep axillary fossa, realistic skin-fold layering, razor-smooth with a moist sheen", "sweat_physics": "V" } }
```

## East Asian Woman Beach Portrait at Sunset

> Fotogerçekçi portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A stunning young East Asian woman, with deep brown wavy hair that reaches her chest and flutters in the wind. Her skin is fair and shiny, with a sexy and fresh makeup look. She is wearing a loose white linen shirt that is completely open (sleeves rolled up), paired with a black bikini top and black high waisted bikini underwear. During prime time sunset by the sea, she holds her head up high to stroke her hair, lazily and confidently looking straight at the camera. The background is calm sea and distant mountains, with a soft orange pink sunset sky and clouds, creating a romantic and dreamy atmosphere with high highlights on the edges of her hair and body. Her shirt is wrinkled, her skin is glossy, and the sea reflects extreme details. Her photography level realistic fashion portrait is {argument name="resolution" default="8K"}.
```

## Edgy Asian Couple Portrait with Mismatched Boots and Flash Lighting

> Portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
"Young Asian couple, cool/edgy fashion models.",
      "female_hair": "Long, black, naturally little wavy hair (soft waves, not crimped), smooth texture with flyaways.",
      "male_hair": "Short, black, textured messy cut.",
      "outfits": {
        "female": "Grey crop top, black shorts, bare legs.",
        "male": "Blue denim jacket, black t-shirt, silver chain, blue jeans (one leg rolled up), mismatched boots ({argument name="left boot style" default="black combat boot"} on left, {argument name="right boot style" default="tan work boot"} on right)."
      }
    },
    "exact_pose_anatomical": {
      "male_pose": {
        "position": "Seated on the floor, facing forward.",
        "legs": "Left leg bent at knee, foot planted flat. Right leg bent inwards (cross-legged style) resting on the floor.",
        "arms": "Right arm resting casually on his own right knee. Left arm reaching up and back to hold the female's thigh securely.",
        "posture": "Leaning slightly forward, relaxed spine."
      },
      "female_pose": {
        "position": "Perched/Kneeling directly behind the male subject.",
        "legs": "Straddling the male subject's left shoulder. Her left thigh is draped over his shoulder, shin hanging down in front of his chest. Her right leg is tucked behind him (kneeling on the floor).",
        "arms": "Right hand resting on top of the male's right shoulder for balance. Left arm obscured.",
        "posture": "Torso upright, looming over the male figure.",
        "head": "Tilted slightly to the left, chin up."
      }
    },
    "camera_technical_values": {
      "perspective": "Low Angle / Eye-level with seated subjects.",
      "focal_length": "35mm (Capturing the full interaction and wall context).",
      "lighting": "Direct On-Camera Flash. Hard shadows cast directly behind the subjects on the wall.",
      "environment": "White wall with taped B&W photos and vintage book pages ('de PARIS'). Wooden floor."
```

## Tropical Resort Bikini Editorial Prompt

> Fotogerçekçi, sinematik fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "main_prompt": "stunning young woman in her mid-20s, luxurious tropical resort poolside, sitting cross-legged on a light beige linen towel on the edge of an infinity pool, drinking fresh coconut water through a straw directly from a real green coconut with mint leaf garnish, playful seductive expression with slight pout and direct eye contact with camera, full natural lips, glossy nude-pink lipstick, long voluminous beachy blonde wavy hair with golden highlights cascading over shoulders, sun-kissed tanned olive skin with natural glow, wearing skimpy metallic {argument name="bikini color" default="bronze/gold shimmer"} triangle bikini top and matching side-tie bottoms, high-cut Brazilian style, subtle cleavage and toned abs visible, multiple silver rings on fingers, black glossy nail polish, statement silver bracelet with large green gemstone (emerald or malachite), thin silver anklet, luxury watch with green face visible on wrist, blue ribbon tied somewhere on outfit, luxury resort background: large modern white and beige buildings with glass railings, multiple tall palm trees, thatched umbrellas, wooden deck loungers with beige cushions, clay pots with plants, people lounging in background blurred, bright sunny day, turquoise clear pool water with gentle ripples, golden hour warm sunlight, strong rim light and soft fill light, lens flare subtle, cinematic color grading with warm golden tones and cool blue water contrast, photorealistic, ultra-detailed skin texture with visible pores and sun-kissed freckles, realistic wet skin sheen from pool water, film grain, shot on Sony A1 with 85mm f/1.4 lens, shallow depth of field, sharp focus on face and coconut, dreamy vacation luxury vibe, high fashion editorial style",
  "negative_prompt": "blurry, lowres, deformed hands, extra fingers, bad anatomy, fused fingers, poorly drawn face, bad proportions, extra limbs, mutated hands, ugly, disfigured, tiling, out of frame, jpeg artifacts, signature, watermark, text, error, cropped, worst quality, low quality, cartoon, 3d render, plastic skin, doll-like, airbrushed, overexposed, underexposed, flat lighting, harsh midday shadows, pale skin, no tan, winter clothing, indoor setting, messy room, cigarettes, alcohol bottles, heavy makeup, clown makeup, exaggerated filters, instagram face, duck lips, visible stretch marks unless natural, obese, elderly, child, male, group shot focus, cluttered foreground, ugly resort, cheap plastic furniture, cloudy day, night time, cold color palette, desaturated, monochrome",
  "style_tags": [
    "photorealistic",
    "luxury fashion photography",
    "tropical resort editorial",
    "high-end vacation vibe",
    "golden hour glamour",
    "beach luxury aesthetic",
    "sun-drenched",
    "cinematic portrait",
    "film photography look",
    "35mm film grain",
    "Vogue / Harper's Bazaar style"
  ],
  "technical": {
    "aspect_ratio": "4:5 (vertical portrait, Instagram / mobile photo style)",
    "lighting": "bright golden hour sunlight from"
  }
```

## Nano Banana Pro Manga Generation - Christmas Present Theme

> Çizgi roman karesi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Today's theme is {argument name="theme" default="Christmas present"}
```

## Film Aesthetic Triptych Portrait with Identity Lock

> Portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "type": "image_generation_prompt",
  "format": "triptych",
  "aspect_ratio": "vertical, three stacked panels",
  "identity_preservation": {
    "use_original_image_reference": true,
    "strict_identity_lock": true,
    "face_changes_allowed": false,
    "clothing_changes_allowed": false,
    "notes": "Maintain 100% original facial structure, proportions, moles, eyes, nose, mouth, skin texture, hairstyle, and original clothing exactly as in the reference image."
  },
  "subject": {
    "gender": "female",
    "appearance": {
      "hair": {
        "style": "dark, tousled hair",
        "details": "natural movement with a few strands lifted by breeze"
      },
      "expression_style": "natural, candid, introspective"
    }
  },
  "composition": {
    "layout": "three vertically stacked photographs (triptych)",
    "background": "bright, clear blue sky",
    "setting": "outdoor, rooftop-like environment"
  },
  "panels": {
    "top_panel": {
      "camera_angle": "low angle",
      "pose": "looking down toward the camera",
      "expression": "direct, slightly pensive gaze",
      "lighting": "bright sunlight illuminating one side of face and shoulder with soft shadows"
    },
    "middle_panel": {
      "camera_angle": "eye-level to slightly low",
      "pose": "head turned away, gazing to the right",
      "expression": "thoughtful, distant",
      "environment_detail": "small portion of brown columned roof visible in lower left",
      "composition_note": "subject slightly off-center emphasizing open sky"
    },
    "bottom_panel": {
      "camera_angle": "close-up profile",
      "pose": "eyes closed, head slightly tilted back",
      "expression": "calm, reflective",
      "lighting": "sunlight accentuating facial and neck contours"
    }
  },
  "camera": {
    "type": "35mm film camera aesthetic",
    "lens_aperture": "f/1.8–f/2.8",
    "focus": "sharp focus on face with shallow depth of field",
    "grain": "visible natural film grain"
  },
  "lighting": {
    "source": "natural daylight",
    "time_of_day": "afternoon",
    "quality": "soft, diffused sunlight",
    "direction": "front and side lighting",
    "artificial_light": "none"
  },
  "color_and_style": {
    "palette": [
      "vivid blue sky",
      "warm natural skin tones"
    ],
    "style": "editorial portrait with analog film aesthetic",
    "atmosphere": "calm, airy, serene, nostalgic",
    "contrast": "subtle",
    "saturation": "natural with slight enhancement"
  },
  "quality": {
    "realism": "high",
    "detail": "natural skin texture, realistic lighting",
    "imperfections": "preserved"
  },
  "constraints": [
    "No facial alterations",
    "No clothing changes",
    "No artificial lighting",
    "No digital beauty filters",
    "No CGI or illustration",
    "No text or watermarks"
  ],
  "output_goal": "Create a serene, film-like triptych portrait of the same woman against a clear blue sky, preserving her exact identity, clothing, and natura"
}
```

## Candid Coquette Summer Portrait on Italian Terrace

> Fotogerçekçi, retro portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_type": "Ultra Photorealistic Image Generation",
  "subject": {
    "description": "Young woman with long, straight dark brown hair cascading down her back",
    "skin_tone": "Sun-kissed, glowing complexion",
    "features": "Side profile visible, smiling/laughing expression, hands raised covering eyes/face playfully",
    "details": "Red manicured fingernails, subtle jewelry including a ring on the left hand and a thin bracelet"
  },
  "fashion_and_styling": {
    "outfit": "White, vintage-inspired corset-style mini dress with Swiss dot texture",
    "garment_details": "Sweetheart neckline, ruffled cap sleeves, front lace-up ribbon detailing, fitted bodice, ruffled hem, slightly sheer fabric",
    "aesthetic": "Coquette, cottagecore, soft feminine luxury, summer vacation style"
  },
  "pose_and_action": {
    "pose": "Seated elegantly on a chair, body angled slightly away from the camera",
    "gesture": "Both hands raised to shield eyes from the sun or in a candid moment of laughter, head tilted back slightly",
    "interaction": "Relaxed posture sitting at a cafe table"
  },
  "environment": {
    "setting": "Outdoor luxury hotel terrace or cafe balcony overlooking a scenic landscape",
    "background_elements": "Historic yellow building with '{argument name="hotel name" default="HOTEL FLORENCE"}' signage, lush green mountains in the distance, cloudy blue sky, vintage globe street lamps",
    "foreground_elements": "Round glass-top table, black wrought-iron garden chairs",
    "props": "Two white ceramic coffee cups on saucers, a paperback book lying on the table"
  },
  "lighting": {
    "type": "Natural bright daylight, afternoon sun",
    "quality": "High contrast, casting sharp shadows on the table, backlighting on hair creating a halo effect, sun-drenched atmosphere",
    "direction": "Side/Front lighting illuminating the subject"
  },
  "mood_and_atmosphere": {
    "vibe": "Joyful, candid, luxurious, carefree, Italian summer holiday",
    "emotion": "Happiness, relaxation, playfulness"
  },
  "technical_camera_details": {
    "quality": "8k resolution, RAW photo, hyper-realistic, highly detailed texture",
    "camera_simulation": "DSLR, 85mm portrait lens",
    "aperture": "f/2.8 (shallow depth of field to blur the background mountains and hotel)",
    "shutter_speed": "1/500s (to freeze the candid movement)",
    "iso": "100 (clean, noise-free image)",
    "color_grading": "Vibrant, natural colors with slightly warm tones, clear whites"
  }
}
```

## Dreamy Autumnal Portrait of a Young Woman

> Fotogerçekçi portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "subject": {
    "type": "Young woman",
    "appearance": {
      "skin_tone": "Very fair, pale complexion",
      "expression": "Peaceful, eyes opened little bit, soft smile, relaxed",
      "hair": {
        "style": "Long, wavy, messy but aesthetic",
        "color": "Split-dyed or two-tone; vibrant pumpkin orange on the top layer and platinum blonde underneath",
        "arrangement": "Spread out around her head like a halo"
      }
    },
    "pose": "Lying supine on the ground, one hand gently raised near her face holding a small dried leaf by the stem"
  },
  "clothing": {
    "top": "Brown chunky knit sweater or cardigan",
    "texture": "Woolen, soft, cozy"
  },
  "environment": {
    "setting": "Outdoor ground covered in dry autumn leaves",
    "elements": "Fallen brown and orange maple leaves, rustic texture"
  },
  "technical_details": {
    "camera_angle": "Top-down view (flat lay), close-up portrait",
    "aspect_ratio":"5:6",
    "lighting": "Soft natural daylight, diffused, warm autumnal tones",
    "style": "Dreamy, ethereal, photorealistic, high resolution, cozy autumn aesthetic"
  }
}
```

## Food Action Photography Series Prompt (Cheese Pull, Syrup Drip)

> Sinematik fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "aspect_ratio": "3:4",
  "render_mode": "raw",
  "series": [
    {
      "index": "1/5",
      "prompt": "two hands pulling apart a hot freshly baked pizza slice, long elastic mozzarella cheese stretch between the slice and the pie, blistered crust edges, steam rising, crumbs falling mid-air, warm cinematic light, ultra high-detail food action photography",
      "category": "cheese pull",
      "lighting": "warm cinematic oven light",
      "detail_level": "ultra-detailed"
    },
    {
      "index": "2/5",
      "prompt": "two hands pulling apart a syrup-soaked baklava piece, thin crispy phyllo layers cracking, rich pistachio filling visible, thick honey syrup stretching and dripping mid-air, golden warm light, cinematic dessert action photography",
      "category": "syrup & crunch",
      "lighting": "golden warm light",
      "detail_level": "ultra-detailed"
    },
    {
      "index": "3/5",
      "prompt": "two hands breaking a molten chocolate lava cake in half, glossy dark chocolate flowing out from the center, steam rising gently, crumbs suspended mid-air, soft warm spotlight, cinematic dessert action photography",
      "category": "molten chocolate",
      "lighting": "soft warm spotlight",
      "detail_level": "ultra-detailed"
    },
    {
      "index": "4/5",
      "prompt": "two hands tearing a glazed cinnamon roll apart, sticky cinnamon sugar filling stretching in glossy strands, icing dripping slowly, fluffy dough texture visible, cozy warm bakery light, high-detail cinematic food photography",
      "category": "sticky pull",
      "lighting": "warm bakery light",
      "detail_level": "ultra-detailed"
    },
    {
      "index": "5/5",
      "prompt": "two hands splitting a classic New York-style cheesecake slice, ultra-creamy interior slowly separating, crumbly biscuit base breaking apart, subtle cream stretch, soft studio warm light, cinematic high-detail dessert photography",
      "category": "creamy separation",
      "lighting": "soft warm studio light",
      "detail_level": "ultra-detailed"
    }
  ]
}
```

## Candid Retro-Chic Car Selfie Prompt

> Fotogerçekçi, retro selfie fotoğrafı üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_generation_prompt": {
    "version": "1.0",
    "aspect_ratio": "9:16",
    "subject_analysis": {
      "characters": [
        {
          "description": "A young brunette woman on the left with long wavy hair.",
          "expression": "Playful 'kiss face' or pouty lips.",
          "accessories": [
            "Retro black rectangular sunglasses with dark lenses.",
            "A silk headscarf (babushka style) tied under the chin, featuring a watercolor floral pattern in shades of pink, purple, and muted green."
          ]
        },
        {
          "description": "A young blonde woman on the right.",
          "expression": "High energy, mouth wide open in a 'yell' or 'scream' pose, tongue visible, looking slightly upward.",
          "accessories": [
            "Vintage-style gold-rimmed cat-eye sunglasses with dark tinted lenses.",
            "A vibrant silk headscarf with a geometric floral pattern in bright blue, yellow, and lime green, tied under the chin.",
            "A classic multi-strand pearl necklace."
          ]
        }
      ],
      "composition": "Close-up candid selfie, low-angle shot taken from inside a vehicle, heads tilted together in a friendly, energetic pose."
    },
    "environment_and_setting": {
      "location": "Interior of a modern car, looking up toward the ceiling.",
      "background_details": [
        "A glass sunroof visible above the subjects.",
        "Clear raindrops scattered across the glass sunroof.",
        "Soft, overcast natural daylight filtering through the clouds and the car windows."
      ]
    },
    "style_and_technical_specifications": {
      "aesthetic": "Modern aesthetic, 'it-girl' vibe, retro-chic, playful and candid photography.",
      "camera_details": "Shot on a high-end smartphone camera (iPhone style), 24mm wide-lens, sharp focus on faces, slight motion blur to enhance the candid feel.",
      "lighting": "Natural, soft diffused light from a rainy day, realistic highlights on the skin and lips, subtle reflections on the sunglasses.",
      "quality_tags": "Photorealistic, ultra-detailed skin texture, 8k resolution, highly detailed fabric textures, cinematic color grading, high fidelity.",
      "negative_prompt": "Blurry, distorted faces, extra fingers, cartoonish, low resolution, bad anatomy, flat lighting, unrealistic skin."
    }
  }
```

## Grunge Bedroom Bass Player Portrait

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "main_prompt": "intimate bedroom scene, young woman in her early 20s with long wavy ash-brown hair, subtle smokey eye makeup, bold dark red lipstick, sitting cross-legged on a messy bed playing an electric bass guitar, silver metallic sparkle bass guitar with visible pickups and ★ star inlay on fretboard, wearing black spaghetti strap camisole top showing cleavage, loose oversized light-washed blue jeans, multiple silver rings on fingers including statement rings, black nail polish, thin black choker necklace with small pendant, layered delicate necklaces, bracelet on wrist, cigarette dangling from her lips with light smoke trail, relaxed seductive expression with half-closed eyes looking down at the guitar, dimly lit cozy teenage/young adult bedroom, low angled shot from slightly below eye level, walls and ceiling completely covered in layered posters and magazine cutouts: sunflowers, wolves, anime characters, Jujutsu Kaisen characters (Sukuna visible), horror and rock posters, 'BLACK STONES' poster visible, psychedelic and grunge aesthetic collage, tapestries with leaves and flowers hanging from ceiling, warm tungsten + cool window light mix, golden hour rim light on hair, cinematic color grading, film grain, soft bokeh background, highly detailed skin texture, realistic pores and subtle imperfections, photorealistic, ultra-detailed, 8k, sharp focus, shot on Canon EOS R5 with 50mm f/1.4 lens, shallow depth of field",
  "negative_prompt": "blurry, low resolution, deformed hands, extra fingers, fused fingers, bad anatomy, missing limbs, poorly drawn face, bad proportions, extra limbs, cloned face, disfigured, gross proportions, malformed limbs, missing arms, missing legs, extra arms, extra legs, mutated hands, long neck, ugly, tiling, poorly drawn hands, poorly drawn feet, out of frame, mutation, deformed, jpeg artifacts, signature, watermark, username, text, error, cropped, worst quality, low quality, normal quality, cartoon, anime style, 3d render, cgi, plastic skin, overexposed, underexposed, flat lighting, harsh shadows, day time bright window, clean minimal room, adult professional bedroom, office setting, smiling happy expression, heavily made-up glamorous look, perfect symmetrical face, airbrushed skin, doll-like, barbie, instagram filter, oversaturated colors",
  "style_tags": [
    "photorealistic",
    "cinematic",
    "grunge aesthetic",
    "indie bedroom photography",
    "film photography vibe",
    "35mm film grain",
    "moody lighting",
    "intimate portrait",
    "raw emotional",
    "alt girl aesthetic",
    "y2k meets 90s grunge"
  ],
  "technical": {
    "aspect_ratio": "4:5 (portrait / vertical phone photo style)",
    "lighting": "mixed warm tungsten bulb light from side + cool natural window light from behind/right, strong rim light on hair and shoulder, soft shadows on face, cigarette ember glow",
    "color_palette": "muted desaturated tones, earthy browns, faded blues, deep reds (lips), silver"
  }
```

## Cinematic Night Car Interior Portrait

> Sinematik, minimal mimari görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "scene": "cinematic night car interior portrait, passenger seat view, warm city lights outside the windshield",
  "subject": {
    "gender": "female",
    "age_range": "early to mid 20s",
    "expression": "quiet, thoughtful, slightly distant",
    "pose": "seated in the front passenger seat, body angled forward, head turned slightly toward the side window",
    "gaze": "looking outward, not at camera",
    "emotion": "reflective, calm, introspective"
  },
  "wardrobe": {
    "outerwear": "textured wool coat or tweed jacket in muted {argument name="coat color" default="brown/grey"} pattern",
    "styling_notes": "simple, practical, lived-in, no glam"
  },
  "hair_and_makeup": {
    "hair": "natural loose waves, slightly messy, soft volume",
    "makeup": "minimal, realistic skin texture, no glossy finish"
  },
  "environment": {
    "location": "inside an older sedan at night",
    "details": "leather seats, dashboard glow, windshield reflections, distant storefront lights and street lamps",
    "outside_world": "blurred city traffic, bokeh light clusters, soft motion streaks"
  },
  "lighting": {
    "key_light": "warm sodium streetlights spilling through windshield and side windows",
    "fill": "dim dashboard illumination",
    "contrast": "medium contrast with deep shadows in car interior",
    "notes": "natural practical lighting only, no studio look"
  },
  "camera": {
    "shot_type": "over-the-shoulder backseat candid portrait",
    "angle": "slightly behind and to the right of subject",
    "lens": "35mm full-frame look",
    "depth_of-field": "shallow, subject face in focus, background bokeh outside car",
    "motion": "subtle handheld feeling, documentary intimacy"
  },
  "color_and_texture": {
    "color_palette": "warm amber highlights, deep brown shadows, soft neon accents outside",
    "grading": "film-like, slightly underexposed, gentle halation on lights",
    "texture": "visible film grain, natural softness, realistic leather and fabric detail"
  },
  "composition": {
    "framing": "subject placed mid-right, headrest foreground adds depth, windshield leads to city bokeh",
    "focus_story": "private moment inside moving city life",
    "mood": "late-night ride home, quiet tension, unspoken thoughts"
  },
  "negative_prompts": [
    "plastic skin",
    "AI beauty face",
    "over-sharpened",
    "hyper clean details",
    "perfect symmetry",
    "over-saturated neon",
    "fake cinematic fog",
    "studio lighting",
    "glossy makeup",
    "extra fingers",
    "deformed hands"
  ],
  "quality_tags": [
    "cinematic realism",
    "night interior",
    "streetlight glow",
    "35mm film still",
    "soft bokeh",
    "subtle grain",
    "documentary mood"
  ]
}
```

## Minimalist Winter Fashion Portrait Prompt

> Fotogerçekçi, minimal moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "meta": {
    "project_name": "Winter Minimalist Portrait",
    "model_type": "ultra-realistic-photography",
    "aspect_ratio": "2:3"
  },
  "prompt_structure": {
    "subject_details": {
      "demographics": "young woman",
      "hair": "platinum blonde, long, straight",
      "skin": "fair porcelain skin, soft natural freckles, high detail skin texture",
      "eyes": "expressive light-colored eyes, looking directly into the camera",
      "makeup": "light pink blush, glossy lips",
      "pose": "standing, slightly leaning forward"
    },
    "apparel": {
      "style_genre": "minimalist winter fashion",
      "body": "fitted black long-sleeve bodysuit",
      "accessories": "white furry leg warmers",
      "footwear": "white boots"
    },
    "environment": {
      "location": "outdoors, snowy forest",
      "background": "pine trees",
      "ground": "snow-covered",
      "atmosphere": "crisp winter atmosphere"
    },
    "technical_settings": {
      "lighting": "bright natural daylight, soft shadows",
      "camera_gear": "35mm lens",
      "aperture": "f/2.2",
      "focus": "shallow depth of field, sharp focus on eyes",
      "style_tags": [
        "photorealistic",
        "lifestyle fashion photography",
        "ultra-detailed",
        "8k resolution"
      ]
    }
  },
  "negative_prompt": [
    "low quality",
    "blur",
    "cartoon",
    "anime",
    "CGI",
    "plastic skin",
    "over-smooth face",
    "distorted body",
    "extra limbs",
    "bad hands",
    "watermark",
    "text",
    "logo"
  ],
  "assembled_prompt": "Ultra-realistic winter portrait of a young woman, platinum blonde long straight hair, fair porcelain skin, soft natural freckles, high detail skin texture, light pink blush, glossy lips, expressive light-colored eyes looking directly into the camera, standing, slightly leaning forward, fitted black long-sleeve bodysuit, white furry leg warmers, white boots, minimalist winter fashion, outdoors, snowy forest, pine trees, snow-covered ground, bright natural daylight, soft shadows, crisp winter atmosphere, 35mm lens, f/2.2, shallow depth of field, photorealistic, lifestyle fashion photography, ultra-detailed, sharp focus, 8k resolution"
```

## Photorealistic Bikini Portrait on Mediterranean Terrace

> Fotogerçekçi, minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_type": "detailed_photorealistic_portrait",
  "subject": {
    "demographics": "Young female, approx 20-25 years old",
    "skin": {
      "tone": "Golden tan, warm sun-kissed undertones",
      "texture": "Smooth, flawless, slight sheen on shoulders and thighs",
      "complexion": "Radiant and healthy"
    },
    "hair": {
      "color": "Honey blonde with darker 'shadow root' (balayage)",
      "style": "Long, extending past shoulders, loose soft waves, middle part",
      "texture": "Silky, voluminous, catching the sunlight"
    },
    "face_details": {
      "shape": "Oval with a softly defined jawline",
      "eyes": {
        "color": "Light greenish-blue (hazel-teal)",
        "shape": "Almond, slightly upturned",
        "makeup": "Minimal, defined lashes (mascara), subtle tight-lining",
        "gaze": "Direct eye contact, soft and alluring intensity"
      },
      "eyebrows": "Natural arch, medium thickness, soft brown",
      "nose": "Straight bridge, small button tip, refined structure",
      "lips": {
        "shape": "Full and plump, well-defined cupid's bow",
        "color": "Natural rosy-nude",
        "finish": "Soft matte with slight hydration/gloss",
        "expression": "Relaxed, lips slightly parted, neutral to soft pout"
      },
      "cheeks": "Softly contoured with a hint of peach/bronze blush"
    },
    "body": {
      "physique": "Slim, fit, hourglass silhouette",
      "pose": "Standing 3/4 turn to camera, weight shifted to one hip, hands resting on/adjusting the side straps of bikini bottoms",
      "hands": "Relaxed fingers, manicured nails"
    }
  },
  "fashion": {
    "garment": "{argument name="bikini color" default="White"} two-piece bikini set",
    "top_details": "Ruched bandeau style with thin spaghetti straps, center front tie-knot with dangling strings, keyhole cutout detail",
    "bottom_details": "Matching white bottoms, high-cut leg, gathered fabric",
    "accessories": [
      "Dainty silver/gold chain necklace with small pendant",
      "Stack of beaded bracelets on right wrist (white pearls and colorful beads)",
      "Single beaded bracelet on left wrist",
      "Gold rings on fingers"
    ]
  },
  "environment": {
    "location": "Mediterranean-style outdoor beach club or terrace",
    "structure": {
      "overhead": "Wooden pergola beams with bamboo/reed slat roofing",
      "flooring": "Light gray concrete or stone patio",
      "walls": "Rough-textured white stucco/stone wall on left"
    },
    "props": [
      "Large black planter pots",
      "Tall, dried/brown palm fronds framing the subject on left and right"
    ],
    "background_scenery": {
      "elements": "Steep rocky cliff face with green scrub vegetation, glimpses of blue sea",
      "objects": "Beige patio umbrellas/parasols in the mid-distance, lounge chairs",
      "sky": "Vibrant, clear azure blue sky"
    }
  },
  "lighting_and_camera": {
    "lighting_type": "Bright natural daylight (noon sun)",
    "shadows": "High con"
  }
}
```

## Identity-Locked Golden Hour Beach Portrait

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Beautiful young woman with long ponytail, soft natural makeup, rosy blush, warm sunset beach, off-shoulder cozy {argument name="sweater color" default="cream"} sweater, golden hour, dreamy ocean background, gentle breeze, cinematic lighting, highly detailed face, realistic, 8k.

Use my uploaded face image as the ONLY facial and identity reference. No other faces, models, datasets, or references are allowed.

🔐Absolute Identity locked—non-negotiable.
```

## Kawaii Doll Magical Realism Character Portrait Prompt

> Fotogerçekçi, stüdyo ışıklı portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "Objective": "Create a highly detailed kawaii doll-like character portrait with a cozy, whimsical, magical realism aesthetic",
  "PersonaDetails": {
    "Subject": {
      "Type": "Doll-like young girl character",
      "Hair": {
        "Color": "Vibrant red–orange",
        "Style": "Soft pigtails with fluffy bangs",
        "Texture": "Silky strands with gentle volume"
      },
      "Face": {
        "Eyes": "Oversized glossy anime-style eyes",
        "Skin": "Porcelain-smooth with soft rosy cheeks",
        "Expression": "Gentle, innocent smile"
      },
      "Pose": {
        "Position": "Sitting with knees pulled close",
        "Hands": "Tucked under chin",
        "BodyLanguage": "Shy, cozy, endearing"
      }
    }
  },
  "WardrobeAndAccessories": {
    "Clothing": {
      "Top": "Oversized knitted sweater with colorful patterns",
      "Legwear": "Striped tights"
    },
    "Accessories": {
      "Style": "Handmade-looking, whimsical details",
      "MaterialFeel": "Yarn, fabric, soft craft elements"
    }
  },
  "SceneDescription": {
    "Environment": "Studio-style setup",
    "Background": "Neutral, softly blurred",
    "Atmosphere": "Quiet, warm, intimate"
  },
  "Composition": {
    "Framing": "Close-up to mid-shot character portrait",
    "DepthOfField": "Shallow depth of field",
    "Focus": "Ultra-sharp focus on face and fabric textures"
  },
  "LightingAndColor": {
    "Lighting": "Soft studio lighting with gentle falloff",
    "Highlights": "Subtle highlights enhancing doll-like skin",
    "ColorPalette": {
      "Primary": "Soft pastels",
      "Secondary": "Warm autumn tones"
    }
  },
  "ArtDirection": {
    "Style": "Photorealistic doll aesthetic",
    "Aesthetic": "Kawaii, cozy, magical realism",
    "TextureEmphasis": [
      "Visible yarn fibers",
      "Knitted fabric detail",
      "Smooth porcelain skin finish"
    ],
    "DetailLevel": "Extremely high detail, handcrafted feel"
  },
  "PhotographyStyle": {
    "Genre": "Character portrait / collectible doll photography",
    "RealismLevel": "Stylized photorealism",
    "Resolution": "8K ultra-high detail"
  },
  "Mood": {
    "Tone": "Whimsical, cute, comforting",
    "EmotionalFeel": "Innocence, warmth, gentle charm"
  },
  "NegativePrompt": [
    "realistic human proportions",
    "harsh lighting",
    "dark horror tone",
    "rough textures",
    "plastic toy look",
    "flat shading",
    "low detail"
  ],
  "ResponseFormat": {
    "Type": "Single character portrait",
    "Orientation": "Portrait",
    "AspectRatio": "2:3"
  }
}
```

## Raw Beach Bikini Portrait with Stretch Marks

> Fotogerçekçi portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
"subject": {
"description": "Young woman with tan, sun-kissed skin and wet, wavy dirty-blonde hair reaching mid-back.",
"physique": "Fit and curvy figure. Prominent glutes showing visible, natural stretch marks (striae). Defined lower back muscles and spine indentation. Bust visible in side/three-quarter profile showing natural volume, heavy mass, and realistic gravity without artificial lift.",
"apparel": "{argument name="bikini pattern" default="Snake-skin pattern"} string bikini in blue, white, and silver scales. Triangle top with thin black strings. High-cut thong-style bottoms with side ties.",
"skin_details": "Highly detailed skin texture including pores, stretch marks on the buttocks, wet/oily sheen reflecting ambient light, and slight natural skin folding at the waist turn."
},
"pose": {
"type": "Standing back view with torso twist.",
"specifics": "Subject is standing with back to camera, twisting torso to her left. Head is turned over the left shoulder, looking directly at the lens. Both hands are holding the side strings of the bikini bottoms at the hip bone, slightly pulling them. Shoulders are relaxed but pulled back.",
"gaze": "Direct, sultry eye contact with slightly parted lips."
},
"environment": {
"location": "Tropical beach at twilight/dusk.",
"elements": "White sand in the immediate foreground. Calm turquoise ocean water in the mid-ground. Old wooden pier pilings visible on the left side in the water. Overcast sky with grey-blue clouds and a hint of yellow sunset light on the horizon.",
"atmosphere": "Humid, calm, slightly moody beach evening."
},
"camera": {
"shot_type": "Medium shot (knees up to head).",
"angle": "Eye-level relative to the subject's standing position.",
"focus": "Sharp focus on the subject, specifically the face and back, with a shallow depth of field slightly blurring the pier and horizon.",
"perspective": "Neutral focal length (approx 50mm-85mm) to flatten features slightly without wide-angle distortion."
},
"lighting": {
"type": "Soft, diffused natural light (overcast sunset).",
"quality": "Even illumination with soft shadows. No harsh sunlight. The light source is ambient, coming from the sky, creating a wet sheen on the subject's skin.",
"shadows": "Subtle, soft shadowing on the right side of the back and under the glutes."
},
"mood_and_expression": {
"mood": "Alluring, confident, raw, natural.",
"expression": "Seductive gaze, relaxed facial muscles, mouth slightly open."
},
"style_and_realism": {
"style": "Raw photorealism, unedited aesthetic.",
"fidelity": "High-fidelity texture rendering. Preservation of skin imperfections like stretch marks and uneven tone. No plastic smoothing."
},
"colors_and_tone": {
"palette": "Cool blues and greys of the sky and water, contrasted with the warm tan of the skin and the cool metallic tones of the swimsuit.",
"grading": "Natural, slightly desaturated background with rich skin tones. Low contrast consistent with overcast lighting."
}
```

## Ultra-Realistic Winter Fashion Portrait Prompt

> Fotogerçekçi, minimal moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "model": "ultra-realistic-photography",
  "prompt": "Ultra-realistic winter portrait of a young woman standing outdoors in a snowy forest, Brown blonde long straight hair, fair porcelain skin, soft natural freckles, light pink blush and glossy lips, expressive light-colored eyes looking directly into the camera, slightly leaning forward pose, wearing a fitted black sexy hot long-sleeve bodysuit, white furry leg warmers and boots, minimalist winter fashion, snow-covered ground, pine trees in the background, bright natural daylight, crisp winter atmosphere, shallow depth of field, soft shadows, high detail skin texture, photorealistic, lifestyle fashion photography, 35mm lens, f/2.2, ultra-detailed, sharp focus, high resolution",
  "negative_prompt": "low quality, blur, cartoon, anime, CGI, plastic skin, over-smooth face, distorted body, extra limbs, bad hands, watermark, text, logo",
  "camera": {
    "lens": "{argument name="camera lens" default="35mm"}",
    "aperture": "f/2.2",
    "focus": "shallow depth of field",
    "lighting": "bright natural daylight, soft shadows"
  },
  "style": {
    "genre": "lifestyle fashion photography",
    "mood": "crisp winter atmosphere",
    "detail_level": "ultra-detailed, photorealistic"
  },
  "quality": {
    "resolution": "high",
    "sharpness": "sharp focus",
    "skin_texture": "high detail"
  }
}
```

## Cinematic Gym Portrait with Identity Constraint

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "task": "image_generation",
  "style": {
    "resolution": "8K",
    "look": "hyper-realistic, cinematic",
    "photorealism": true
  },
  "subject": {
    "identity": "fictional fitness model",
    "inspiration": "celebrity-inspired (non-identical, no face matching)",
    "gender": "female",
    "skin_tone": "fair",
    "pose": {
      "view": "3/4 rear",
      "posture": "arched back",
      "head_direction": "looking over shoulder"
    },
    "expression": "serious",
    "makeup": {
      "eyeliner": "winged",
      "finish": "natural cinematic"
    },
    "hair": {
      "color": "honey-brown",
      "style": "bun",
      "accessory": "hair clip"
    }
  },
  "wardrobe": {
    "top": {
      "type": "sports bra",
      "color": "grey",
      "design": "multi-strap"
    },
    "bottom": {
      "type": "shorts",
      "fit": "tight, high-waist",
      "texture": "ribbed",
      "color": "brown"
    },
    "socks": {
      "type": "thigh-high",
      "color": "black",
      "details": "red stripes"
    }
  },
  "environment": {
    "location": "gym",
    "background_elements": [
      "red metal rack"
    ],
    "atmosphere": "cinematic, moody"
  },
  "camera": {
    "lens": "85mm",
    "depth_of_field": "shallow",
    "focus": "sharp on subject"
  },
  "lighting": {
    "type": "cinematic",
    "key": "soft directional",
    "contrast": "high",
    "highlights": "controlled"
  },
  "detail": {
    "skin": "ultra-detailed, realistic texture",
    "fabric": "high micro-detail"
  },
  "composition": {
    "aspect_ratio": "3:4",
    "framing": "portrait"
  },
  "constraints": {
    "no_real_person_identity": true,
    "no_face_matching": true
  }
}
```

## Nano Banana Pro Manga Generation - New Year's Mochi Pounding

> Çizgi roman karesi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Today's theme is {argument name="theme" default="New Year's Mochi Pounding"}
```

## Lifestyle Portrait at Bosphorus Restaurant with Identity Lock

> Minimal, lüks portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
"subject": {
"description": "The exact woman from the reference photo, maintaining her specific facial identity and unique features, sitting at a luxury Bosphorus restaurant, crossing her legs while turning her face toward the camera.",
"mirror_rules": "N/A - direct photo",
"age": "Matches reference photo",
"expression": "Slightly smiling, looking directly into the lens, maintaining the original eye shape and gaze from the reference",
"hair": {
"color": "Exact color from reference photo",
"style": "Exact length and texture from reference photo, styled naturally for an evening out"
},
"clothing": {
"top": {
"type": "micro mini dress",
"color": "{argument name="dress color" default="crimson red"}",
"details": "sexy bodycon fit, thin straps, premium fabric"
},
"bottom": {
"type": "patterned hosiery",
"color": "black",
"details": "sheer black tights with delicate lace patterns"
}
},
"face": {
"preserve_original": true,
"features_to_keep": "Maintain all specific facial marks, moles, scars, eye color, and bone structure from the attached reference photo exactly",
"makeup": "Natural evening makeup that enhances the original features without masking them"
}
},
"accessories": {
"footwear": {
"type": "long leather boots",
"color": "burgundy",
"details": "knee-high polished leather, elegant slim heel"
},
"jewelry": {
"earrings": "minimalist studs",
"necklace": "none",
"wrist": "none",
"rings": "none"
}
},
"photography": {
"camera_style": "smartphone photography, high-end lifestyle aesthetic",
"angle": "eye-level, 3/4 body shot focusing on the leg cross",
"shot_type": "sitting position at a restaurant table",
"aspect_ratio": "4:5",
"texture": "realistic skin texture, keeping the unique skin details from the reference photo"
},
"background": {
"setting": "high-end restaurant with a view of the Bosphorus, Istanbul",
"wall_color": "N/A",
"elements": [
"large window showing the Bosphorus bridge and sea at night",
"city lights reflecting on the water",
"elegant dinner table with white cloth",
"blurred restaurant interior"
],
"atmosphere": "sophisticated, authentic, expensive",
"lighting": "warm indoor ambient light, soft glow on the face"
}
}
```

## Disposable Camera Aesthetic Portrait with Intimate Pose

> Minimal, retro portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Edit this photo without changing the face. Portrait aspect ratio 2:3. Disposable camera aesthetic with a candid, warm, and slightly natural blur. The image should feel like a spontaneous moment captured on a single-use film camera, full of nostalgia, intimacy, and a cozy homey vibe.
A young woman is leaning affectionately on her partner’s shoulder. Her face is turned toward the camera with her head slightly tilted. One hand presses her cheek, creating a cute pose. Innocent expression, big open eyes, with a soft smile or neutral lips. The partner is only partially visible (shoulder and neck only), creating a private, intimate moment.
She is wearing a {argument name="sweater color" default="white or cream"} knit sweater with a simple design and small blue or black accents. Long black hair with natural bangs, slightly messy and not styled neatly. A few loose strands fall across the face for a raw, real film-photo look.
Makeup is very minimal and fresh. Natural skin texture (not flawless or overly smooth). Thin, natural eyebrows. Soft pink blush. Natural pink lips with a slight gloss. Wearing brown contact lenses.
Background is a home interior with plain walls. Warm indoor lighting, slightly uneven, with soft shadows and natural light noise typical of film. No professional lighting setup.
Shot on a disposable camera (Kodak / Fujifilm style). Fixed wide lens around 30mm. Aperture f/8 (fixed disposable lens). ISO 400–800. Shutter speed 1/60. White balance set to warm / tungsten. Direct flash ON.
High-angle selfie taken from above, close-up framing of face and shoulders. Slightly tilted, off-center composition to enhance the spontaneous, unplanned feel.
Disposable camera color grading: warm yellow tones, slight green tint, low contrast, muted colors, heavy film grain, slight blur and vignette, with highlight bloom caused by the flash.
```

## Photorealistic Street Portrait with Bokeh Background

> Fotogerçekçi portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A photorealistic street portrait of a young woman with a short, messy brunette bob haircut, strands of hair blowing slightly across her face. She is looking directly at the camera with a soft, subtle smile. She wears an oversized beige suede jacket and a white wireless earbud in her left ear. She is clutching a paperback book with a yellow and black spine containing Cyrillic text and a pastel blue smartphone against her chest. The lighting is soft and diffused daylight. The background is a heavily blurred urban street (bokeh) with hints of blue and white tones. Shot on 85mm lens, f/1.8, high definition, authentic skin texture. 3:4
```

## Cinematic Urban Rain Scene Prompt (Neo-Noir)

> Sinematik, fütüristik şehir ve sokak sahnesi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "project_type": "cinematic_image",
  "title": "Rain Doesn’t Pause the City",
  "creative_direction": {
    "genre": "cinematic urban realism",
    "influences": [
      "modern street photography",
      "neo-noir cinema",
      "documentary realism",
      "architectural urban mood"
    ],
    "emotion": [
      "quiet loneliness",
      "introspection",
      "urban solitude",
      "calm under pressure"
    ]
  },
  "scene": {
    "environment": "dense city street",
    "architecture": "mid-rise commercial buildings with neon signage",
    "time_of_day": "early evening, blue hour",
    "weather": {
      "type": "heavy rain",
      "details": "visible raindrops, wet surfaces, rain streaks in the air"
    },
    "ground": "wet asphalt with reflective puddles"
  },
  "subject": {
    "type": "single human subject",
    "description": "young woman standing alone on the sidewalk",
    "pose": "stationary, body angled slightly away from the camera, head turned toward lens",
    "expression": "neutral, distant, introspective",
    "wardrobe": {
      "outerwear": "dark hooded rain jacket",
      "accessories": ["backpack"],
      "condition": "rain-soaked fabric, visible droplets"
    },
    "physical_details": {
      "hair": "wet, slightly messy, framing the face",
      "skin": "natural texture, no heavy retouching"
    }
  },
  "background": {
    "elements": [
      "yellow taxi with headlights on",
      "blurred moving traffic",
      "pedestrians holding umbrellas",
      "neon shop signs in multiple languages"
    ],
    "depth": "deep urban perspective with layered visual elements",
    "motion_effect": "subtle motion blur on vehicles and pedestrians"
  },
  "cinematography": {
    "camera_type": "full-frame digital cinema camera",
    "lens": "35mm prime",
    "aperture": "wide open for shallow depth of field",
    "focus": "sharp focus on subject, background softly defocused",
    "camera_position": "eye-level, street perspective",
    "movement": "static frame, background motion creates contrast"
  },
  "lighting": {
    "primary_source": "ambient city lighting",
    "secondary_sources": [
      "vehicle headlights",
      "neon signs",
      "storefront lights"
    ],
    "lighting_style": "soft, diffused, natural",
    "contrast": "moderate, cinematic"
  },
  "color_grading": {
    "palette": ["cool blues", "teal shadows", "warm amber highlights"],
    "saturation": "controlled, muted",
    "black_levels": "slightly lifted for filmic look",
    "highlights": "soft roll-off"
  },
  "post_processing": {
    "film_grain": "subtle, cinematic",
    "sharpness": "subject emphasized, background softened",
    "noise": "minimal, natural",
    "vignette": "very subtle"
  },
  "visual_style": {
    "realism": "high",
    "aesthetic": "moody, atmospheric, modern",
    "inspiration_keywords": [
      "cinematic rain",
      "urban isolation",
      "street realism",
      "arch"
    ]
  }
}
```

## Ultra-Realistic Candid Nighttime Smartphone Photo Prompt

> Fotogerçekçi fotoğraf üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Ultra-realistic candid smartphone photograph, 9:16 vertical.
Use the attached image only as a strong visual inspiration for general facial proportions and vibe,
while ensuring the generated subject remains fully original, non-identifiable, and not a face copy.
Scene
Nighttime on a quiet Tokyo city sidewalk beside a building with white ceramic tile walls.
The subject is walking past the camera, partially side-on, captured mid-step in a rushed, accidental moment.
Poses & Gestures (combined naturally)
The subject reacts instinctively to being photographed:
turning her head back mid-walk as if surprised,
raising one hand close to the lens to partially block the camera,
shy, restrained smile forming as she suppresses laughter,
body angled in half-profile while continuing to walk forward,
motion carries her slightly out of frame, imperfect framing.
Expressions are subtle and spontaneous — embarrassed, playful, fleeting — never posed.
Camera & Motion
Shot on a modern smartphone, handheld, rushed capture. Strong uncontrolled camera shake. Heavy directional motion blur across the raised hand, hair, and face. Facial features appear smeared and streaked by movement, faintly recognizable but distorted. Partial ghosting around the body. Imperfect framing, subject nearly leaving the frame.
Lighting
Flash-only lighting fired mid-motion. Harsh flash highlights on skin and hand. Deep surrounding darkness. Uneven exposure, blown highlights, hard shadows typical of hurried night phone photography.
Background
White ceramic tile wall stretches into streaked light bands due to motion blur. Street surroundings fade into darkness with minimal readable detail.
Mood
Candid, shy, slightly playful. Feels intrusive, raw, imperfect, and authentic — like a fleeting memory accidentally captured and never meant to be perfect.
Image Quality
Extremely noisy. Heavily blurred. Raw smartphone look. Not cinematic. Not editorial. Not polished.
Negative Prompt
anime, illustration, painting, stylized,
studio lighting, beauty lighting, soft portrait,
sharp focus, clean face, perfect anatomy, smooth skin,
fashion editorial, posed portrait, cinematic grading, film still,
tripod shot, professional photography,
identity match, face copy, real person replication
```

## Photorealistic Split-Screen Collage Prompt

> Fotogerçekçi kolaj üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A photorealistic split-screen collage featuring two poses of a young woman with long, straight brown hair and tan skin in a domestic interior. On the left panel, she is seated facing forward on a {argument name="sofa color" default="teal velvet sofa"}, wearing a tight black halter-neck bodysuit or dress with extremely high leg slits revealing a thigh tattoo, one hand raised to her head, framed by dark wooden bookshelves. On the right panel, she is captured in a side-rear view kneeling on the same teal couch, looking back over her shoulder at the camera, highlighting the open back of the black garment. The background features the wooden shelving unit and a window letting in bright natural daylight, creating a mix of soft indoor lighting and natural backlighting. The style is casual, high-resolution social media photography.
```

## Photorealistic Parisian Café Portrait with Identity Lock

> Fotogerçekçi, lüks portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "type": "image_generation_prompt",
  "aspect_ratio": "9:16",
  "style": "realistic lifestyle portrait, European café editorial",
  "quality": {
    "resolution": "high-resolution, large format",
    "realism": "photorealistic",
    "detail_level": "sharp, ultra-detailed"
  },
  "identity_preservation": {
    "use_reference_image": true,
    "strict_identity_lock": true,
    "alter_face": false,
 },
  "subject": {
    "gender": "female",
    "ethnicity_style": "European",
    "body_type": "slim figure",
    "pose": {
      "position": "sitting at an outdoor café table",
      "angle": "slightly angled toward the camera",
      "hands": "holding a white cup naturally"
    },
    "expression": "calm, stylish, confident",
    "appearance": {
      "hair": "natural styling as in reference image",
      "accessories": [
        "white cat-eye sunglasses resting on top of her head",
        "gold wristwatch on left wrist"
      ]
    },
    "wardrobe": {
      "outerwear": "{argument name="outerwear type" default="white tweed blazer"}",
      "details": [
        "gold buttons on the front",
        "gold buttons on the sleeves"
      ],
      "style": "elegant, classic Parisian chic"
    }
  },
  "props": {
    "table_items": [
      "white coffee cup",
      "silver teapot",
      "glass of water",
      "croissant",
      "dessert cup topped with a large swirl of whipped cream"
    ]
  },
  "environment": {
    "location": "outdoor café patio",
    "cafe_name": "{argument name="cafe name" default="CARETTE"}",
    "background": {
      "scene": "busy café terrace with patrons seated at tables",
      "architecture": "classic Parisian buildings"
    },
    "atmosphere": "lively yet elegant European café setting"
  },
  "lighting": {
    "type": "natural daylight",
    "quality": "soft, flattering, realistic",
    "effect": "enhances skin texture and fabric detail without harsh shadows"
  },
  "camera": {
    "shot_type": "portrait",
    "framing": "medium portrait",
    "angle": "eye-level",
    "depth_of_field": "moderate with softly blurred background"
  },
  "constraints": [
    "Do not change or retouch the face",
    "No artificial filters or glam effects",
    "No distorted anatomy",
    "No text overlays or watermarks"
  ],
  "output_goal": "Create a realistic, high-resolution 9:16 portrait of a stylish European woman sitting at an outdoor Parisian café table, using the user’s face with 100% accuracy, featuring elegant fashion, café details, and a lively yet refined CARETTE café atmosphere."
}
```

## Candid Bikini Photo Prompt (JSON)

> Fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{"subject": "Woman", "pose": "Back view, standing", "attire": {"type": "Bikini", "style": "String", "color": "{argument name="bikini color" default="Teal"}", "accessories": "Pink wristband"}, "physical_traits": {"hair": "Long, dark, wet", "skin": "Tan, wet"}, "environment": {"location": "Outdoor swimming pool", "water": "Blue, rippling", "features": ["Artificial waterfall", "Wooden pergola structure"]}, "background": ["People swimming", "People sitting", "Overcast sky"], "lighting": "Soft, diffuse, natural, cloudy day", "style": "Candid photograph, Realistic, Smartphone camera style"}
```

## Madlyen Cline Rooftop Poolside Selfie Prompt

> Fotogerçekçi, sinematik selfie fotoğrafı üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
"title": "LA Rooftop Poolside Selfie",
    "style_attributes": [
      "Ultra-realistic cinematic lifestyle photography",
      "8K resolution",
      "Hyper-detailed",
      "Photorealistic",
      "iPhone-style casual shot",
      "Cinematic photographic quality"
    ],
    "subject": {
      "demographics": "{argument name="subject name" default="Madlyen cline"} , 20 years old, Slavic appearance",
      "facial_features": {
        "structure": "Naturally beautiful, well-balanced face, realistic proportions",
        "eyes": "Large expressive green-hazel, calm confident gaze",
        "lips": "Naturally full, soft, unexaggerated",
        "makeup": "Light natural daytime, not heavy"
      },
      "skin_texture": {
        "quality": "Sun-kissed, highly realistic, visible pores, subtle micro-imperfections",
        "effects": "Wet skin, water and oil droplets catching sunlight, no plastic texture"
      },
      "hair": "Long, wet, slightly messy, strands sticking naturally to cheek and forehead",
      "body": {
        "pose": "Lying on stomach, legs gently bent at knees and lifted, feet together, arm extended for selfie",
        "physique": "Slim waist, natural back line, realistic anatomy without exaggeration"
      },
      "clothing": "Small classic black bikini top with thin straps and deep plunge"
    },
    "props": [
      "Fresh coconut with straw and subtle ADORE logo",
      "Bright blue-and-white striped beach towel",
      "Smartphone (partial visibility)"
    ],
    "environment": {
      "location": "Luxurious rooftop pool, high-rise building, Los Angeles",
      "background": "Modern downtown LA skyscrapers, slight atmospheric haze, white sun loungers and umbrellas",
      "elements": "Turquoise pool water, lush tropical greenery (banana palms, monstera plants)",
      "weather": "Bright sunny day, clear blue sky, no clouds"
    },
    "technical_specs": {
      "lighting": "Harsh midday sunlight, strong contrast, deep natural shadows, bright specular highlights",
      "camera_settings": "50–85mm lens look, shallow depth of field, high dynamic range (HDR)",
      "color_grading": "Realistic, true-to-life skin tones"
    },
    "full_prompt_string": "Ultra-realistic cinematic lifestyle photography, 8K, hyper-detailed, photorealistic, An attractive woman aged 20, Slavic appearance. A naturally beautiful, well-balanced face with realistic proportions, no artificial perfection. Large expressive green-hazel eyes, calm confident gaze toward the camera. Naturally full lips, soft and unexaggerated. Light, natural daytime makeup emphasizing her features without looking heavy. Her skin is sun-kissed and wet, highly realistic with visible pores, subtle micro-imperfections, fine highlights, and water and oil droplets catching the sunlight. No plastic or overly smooth texture. Long wet hair, slightly messy after swimming, with a few strands sticking naturally to her cheek and forehead. She is lying on her stomach on a bright blue-a"
```

## Vintage 90s Fashion Editorial Portrait of Ana de Armas

> Retro moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "type": "image_generation_prompt",
  "subject": {
    "identity": "{argument name="celebrity name" default="Ana de Armas"}",
    "likeness": "highly realistic, facial features closely matching Ana de Armas",
    "expression": "subtle smile",
    "pose": "glancing over shoulder toward camera",
    "body_emphasis": "upper and lower body appear fuller and statuesque while remaining natural"
  },
  "era_and_style": {
    "inspiration": ["late 1990s", "early 2000s"],
    "aesthetic": "vintage fashion editorial",
    "mood": "soft glamour, candid yet polished"
  },
  "appearance": {
    "skin": "smooth, radiant, naturally glowing under flash",
    "makeup": {
      "eyes": "light smoky eyes",
      "eyeliner": "thin and subtle",
      "lips": "glossy, natural tone",
      "overall": "soft, natural glamour"
    },
  "hair": {
      "length": "long",
      "style": "loose and sleek",
      "authenticity": "original natural hair"
    },
    "nails": "short, sharp, shiny"
  },
  "wardrobe": {
    "dress": {
      "material": "{argument name="dress material" default="leopard-print spandex"}",
      "fit": "form-fitting, body-clinging",
      "design": "long sleeves, backless, deeply open down to the waist",
      "focus": "emphasizes lower back and curves"
    },
    "accessories": {
      "necklace": "long gold necklace cascading down the back",
      "bracelets": "multiple gold bracelets",
      "bag": "small black leather shoulder bag"
    }
  },
  "environment": {
    "background": "neutral-colored stone wall with architectural structure",
    "lighting_effect_on_background": "slightly dull and dark due to flash"
  },
  "photography": {
    "camera_style": "fashion editorial photography",
    "lens": "85mm portrait lens",
    "lighting": "direct on-camera flash",
    "composition": "over-the-shoulder framing, emphasizing curves and silhouette"
  },
  "technical_specs": {
    "resolution": "16K",
    "quality": "UHD, ultra-detailed, realistic textures",
    "aspect_ratio": "3:4"
  },
  "style_keywords": [
    "realistic",
    "vintage 90s",
    "early 2000s",
    "editorial fashion",
    "soft glamour"
  ],
  "negative_prompt": [
    "cartoon",
    "illustration",
    "CGI",
    "over-retouched skin",
    "harsh makeup",
    "anatomical distortion",
    "blur",
    "noise",
    "watermark",
    "text",
    "logo"
  ]
}
```

## Hyper-Realistic Street Photography with Popmart Figures

> Fotogerçekçi şehir ve sokak sahnesi üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_style": {
    "realism_level": "hyper-realistic",
    "source_format": "iPhone RAW photo",
    "aspect_ratio": "9:16 vertical",
    "photography_style": "candid street photography",
    "color_treatment": "true-to-life color balance",
    "post_processing": "none",
    "aesthetic": "artsy Pinterest-style realism"
  },
  "camera_composition": {
    "angle": "slightly elevated wide-angle viewpoint looking downward",
    "reference_match": "camera perspective, height, tilt, and framing must precisely align with the reference image",
    "scene_framing": "wide full-body shot",
    "perspective": "street-level overhead view capturing the entire zebra crossing horizontally",
    "stability": "handheld feel with subtle natural imperfections",
    "depth_of_field": "realistic, keeping both subject and surrounding elements sharp",
    "crop": "no portrait or close-up crop"
  },
  "subject": {
    "type": "young adult male",
    "physique": "athletic, naturally fit build",
    "action": "walking forward mid-step on the crosswalk",
    "pose_accuracy": "body orientation, stride, and walking direction must mirror the reference",
    "expression": "neutral, relaxed, unposed candid look",
    "skin_detail": "realistic human skin with visible pores, natural highlights, and minor imperfections"
  },
  "wardrobe": {
    "style": "modern casual streetwear",
    "silhouette": "relaxed and effortless",
    "outerwear": "oversized jacket in muted earthy tones such as olive, charcoal, or brown",
    "innerwear": "minimal plain shirt",
    "bottoms": "loose straight-fit trousers",
    "footwear": "clean minimalist sneakers"
  },
  "environment": {
    "location": "empty urban street",
    "ground": "zebra crossing with authentic asphalt texture and subtle wear",
    "traffic": "none",
    "bystanders": "none",
    "layout": "street structure and spatial depth identical to the reference image"
  },
  "props_characters": {
    "type": "Popmart Skullpanda figures",
    "appearance": "soft plush-like textures with rounded proportions",
    "costumes": "fluffy outfits in varied colors",
    "placement": "arranged around the subject in the exact formation, spacing, and alignment as the reference",
    "interaction": "appearing to casually walk alongside the human subject"
  },
  "lighting": {
    "source": "natural daylight from above",
    "shadows": "soft, diffused shadows cast naturally on the ground",
    "exposure": "balanced with no blown highlights or crushed blacks",
    "contrast": "natural and understated"
  },
  "constraints": {
    "must_match": [
      "camera angle",
      "perspective geometry",
      "crosswalk scale",
      "subject placement",
      "character spacing"
    ]
  },
  "negative_prompt": [
    "different camera angle",
    "eye-level or low-angle view",
    "close-up portrait",
    "cinematic or dramatic lighting",
    "HDR look",
    "over-sharpened de"
  ]
}
```

## Cinematic Street Portrait with Whimsical Illustrated Avatar

> Fotogerçekçi, sinematik profil görseli üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "Objective": "Create a cinematic lifestyle street portrait that blends realism with a whimsical illustrated character for modern visual storytelling",
  "PersonaDetails": {
    "PrimarySubject": {
      "Type": "Young woman",
      "Pose": "Sitting on stone steps, resting chin on hand",
      "Expression": "Thoughtful, calm, introspective",
      "Gaze": "Looking slightly away from the camera",
      "Accessories": [
        "Glasses",
        "Beige baseball cap"
      ],
      "Wardrobe": {
        "Top": "{argument name="sweater color" default="Maroon"} knit sweater",
        "Bottom": "Blue jeans",
        "Footwear": "Brown leather boots"
      }
    },
    "SecondarySubject": {
      "Type": "Stylized cartoon avatar version of the woman",
      "Scale": "Small, seated beside the woman",
      "Style": "Illustrated / cartoon character",
      "Pose": "Mirroring the same thoughtful pose",
      "Wardrobe": "Matching outfit to the real subject",
      "Expression": "Playful yet reflective"
    }
  },
  "SceneDescription": {
    "Location": "Narrow urban alleyway",
    "Foreground": "Stone steps with realistic texture",
    "Background": {
      "Elements": "Brick walls and alley details",
      "Treatment": "Softly blurred for depth"
    },
    "Atmosphere": "Quiet urban moment, intimate and lived-in"
  },
  "Composition": {
    "Framing": "Medium lifestyle portrait",
    "CinematicStyle": "Balanced framing emphasizing interaction",
    "DepthOfField": "Shallow depth of field",
    "Focus": "Sharp focus on both the woman and the avatar"
  },
  "LightingAndColor": {
    "Lighting": "Natural soft daylight",
    "ShadowQuality": "Gentle, realistic shadows",
    "ColorPalette": "Warm urban neutrals with maroon and beige accents"
  },
  "ArtDirection": {
    "StyleFusion": [
      "Photorealistic street photography",
      "Stylized illustrated character design"
    ],
    "Aesthetic": "Whimsical yet grounded",
    "ScaleContrast": "Clear size difference enhancing playful storytelling",
    "TextureDetail": [
      "Clothing knit and denim texture",
      "Stone pavement and brick surfaces"
    ]
  },
  "PhotographyStyle": {
    "Genre": "Cinematic lifestyle street photography",
    "LensLook": "50mm lens perspective",
    "DetailLevel": "High detail with natural softness"
  },
  "Mood": {
    "Tone": "Thoughtful, playful, modern",
    "NarrativeFeel": "Personal reflection with imaginative contrast"
  },
  "NegativePrompt": [
    "harsh lighting",
    "studio environment",
    "oversaturated colors",
    "uncanny avatar",
    "low-detail illustration",
    "blurry subject",
    "cartoon-only style"
  ],
  "ResponseFormat": {
    "Type": "Single image",
    "Orientation": "Portrait",
    "AspectRatio": "2:3"
  }
}
```

## Nano Banana Pro Character Generation - Spikified Shonai-san

> Karakter görseli üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
One {argument name="character name" default="Shonai-san"} who has been Spikified
```

## Glitchy Neo-Tokyo Street Style Photo with Red Neon

> Fütüristik şehir ve sokak sahnesi üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
A raw, candid street-style shot of reference running through a rain-soaked Neo-Tokyo alleyway, glancing over her shoulder. She is wearing an oversized "Crimson Red" distressed denim jacket with safety pins and patches, the [{argument name="branding text" default="YOUR TEXT"}] branding is embroidered in white on the back. Underneath, a torn band tee. Raindrops on the camera lens create natural distortion. The background is blurred red neon signs reflecting on wet asphalt. The image is heavily processed with "Critical Error" red text overlays and glitch artifacts. Style: Flash photography, high contrast, adrenaline rush.
```

## Nano Banana Pro 4-panel comic: Hina Matsuri

> Görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Today's theme is {argument name="theme" default="Hina Matsuri"}
```

## Nano Banana Pro Chalk Art Generation

> Görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{argument name="art type" default="Chalk art"} that students in their youth would do
```

## Cozy-Sweet Editorial Portrait with Cotton Candy

> Portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
• Concept: Cozy-sweet editorial, face preserved, playful-soft realism.

• Story: Blowing bubbles or eating a giant pastel {argument name="cotton candy color" default="pastel"} cotton candy at a fair.

• Clothing: Oversized pastel knit sweater, pleated baggy.

• Accessories: Glitter on the cheekbones, colorful hair clips.

• Pose: Peering through the cotton candy, eyes wide and bright, slight playful pout.

• Lighting: Bright, soft "candy" colors, high-key lighting with no harsh shadows.

• Background: Blurred carnival lights, pastel-colored booths.

• Camera: 35mm, vibrant saturation, soft focus on the edges.

• Style: Whimsical, youthful, soft-focused skin and bright eyes.
```

## Hyper-Realistic Nightclub Portrait Prompt

> Fotogerçekçi, lüks portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "subject": {
    "type": "Woman",
    "age": "Mid-30s",
    "face": {
      "structure": "Softly defined jawline, genuine joyful expression",
      "expression": "Spontaneous sweet smile, squinted eyes from laughter (Duchenne smile), authentic joy",
      "skin_texture": "Visible skin pores, fine lines around the eyes from smiling, slight sheen from the warm club atmosphere, no airbrushing",
      "features": "Light natural makeup, earthy eyeshadow, soft lip gloss, high cheekbones accentuated by the smile"
    },
    "hair": {
      "color": "Brunette to honey-blonde ombre",
      "style": "Voluminous beach waves, messy-chic center part",
      "texture": "Individual hair strands visible, slight frizz from humidity, reflective shine under club lights"
    },
    "body": {
      "build": "Fit and voluptuous hourglass physique, toned athletic frame with full natural curves",
      "anatomy_behavior": "Realistic weight distribution, soft compression of the waist, natural curvature of the spine while leaning slightly, anatomical accuracy of the hip-to-waist ratio",
      "skin_finish": "Natural skin texture on legs through mesh, soft specular highlights on shoulders"
    }
  },
  "wardrobe": {
    "outfit": "Attractively fitted black silk bodysuit, black fishnet stockings, and knee-high leather stiletto boots",
    "fit_details": "Fabric tension at the seams, realistic mesh grid of the fishnets pressing slightly into the skin, leather boots showing natural creases at the ankles",
    "material_behavior": "Reflective leather surface, matte silk texture, translucent mesh"
  },
  "pose": {
    "body_orientation": "Full body standing pose, slightly angled towards the camera",
    "limb_positions": "Holding a crystal cocktail glass with a garnishment, one hand relaxed, legs slightly crossed to emphasize silhouette",
    "spine_and_weight": "Weight shifted onto one hip, dynamic and candid posture, spine showing natural movement"
  },
  "environment": {
    "location": "High-end luxury nightclub bar",
    "foreground_elements": [
      "Crystal cocktail glass with condensation",
      "Slightly out-of-focus bar edge"
    ],
    "background_elements": [
      "Large expansive bar with glowing {argument name="bar backlight color" default="red"} backlight",
      "Rows of expensive liquor bottles with red glass reflections",
      "Blurred silhouettes of patrons and a bartender in motion",
      "Dark moody lounge interior"
    ],
    "spatial_rules": "Shallow depth of field, background is creamy bokeh but recognizable as a crowded fancy club"
  },
  "camera": {
    "device_vibe": "High-end smartphone candid shot, social media style but professional quality",
    "lens_feel": "35mm focal length, realistic wide-angle distortion at the edges",
    "angle": "Eye-level, straight-on full body shot",
    "distance": "Medium-long shot",
    "framing": "Full-body framing including the boots",
    "distortion_rules": "Subtle chromatic aberrat"
  }
}
```

## Cinematic Fashion Portrait with Red Curly Hair

> Fotogerçekçi, sinematik moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Young beauty, cinematic realism, ultra-detailed, photorealistic fashion photography
A young  woman with vibrant {argument name="hair color" default="red"} curly hair, styled naturally with soft volume, wearing a black flower barrette tucked elegantly into her curls. She stands confidently beside a dark wooden table with a glossy polished finish, exuding poise and editorial elegance.
She is dressed in a stylish {argument name="swimwear color" default="blue"} bandeau-style swim top paired with matching high-waisted blue bottoms, tastefully designed and fashion-forward. A delicate gold necklace rests naturally around her neck, catching subtle highlights.
Her pose is confident and refined:
Left hand gently leaning on the table
Right hand resting on her hip
Relaxed posture, natural proportions, graceful stance
On the table:
A clear glass of red wine reflecting soft ambient light
Two blue cylindrical candles placed neatly to the right
The background features a textured, worn gray wall, slightly distressed, adding visual contrast and depth.
Lighting is soft cinematic studio lighting with subtle shadows, natural skin tones, sharp focus, and shallow depth of field.
Captured with a professional DSLR, 85mm lens, high dynamic range, realistic skin texture, editorial fashion composition, 8K quality.
🔻 Negative Prompt (Safe)
low quality, blurry, cartoon, anime, CGI, plastic skin, over-smoothed skin, exaggerated anatomy, distorted proportions, extra limbs, poorly drawn hands, harsh flash, flat lighting, watermark, logo, text, cropped head, overexposed, underexposed
```

## Intimate Candid Lifestyle Photo of Two Women on White Sheets

> Fotogerçekçi, minimal fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
An intimate, candid lifestyle photograph of two sensual attractive young women lying together on white bed sheets in a softly lit bedroom. One woman wit hblond hair , white top with deep neckline rests her head gently on the other’s shoulder, wearing over-ear headphones connected by a thin cable, her expression calm and introspective. She wears a sheer white short-sleeve top, with natural skin texture and subtle makeup visible.
The second woman lies beside her, slightly propped up, wearing a fitted white long-sleeve top and simple patterned underwear. She looks down at a smartphone in her hands with a relaxed, absorbed expression. Her short, softly curled dark hair frames her face, and minimal jewelry adds a casual personal touch.
The composition feels spontaneous and personal, like a late-night moment captured on film. The lighting is soft and direct, reminiscent of on-camera flash photography, creating gentle highlights on skin and fabric while preserving natural imperfections. White bedding fills most of the frame, keeping the focus on the subjects and their quiet connection. The mood is warm, intimate, and authentic—more emotional than posed.

Style & Quality Cues
Photorealistic, candid lifestyle photography, film-camera aesthetic, subtle grain, natural skin texture, raw and intimate mood

Lighting
Soft direct flash, low ambient light, gentle shadows, realistic contrast

Camera
Close-range portrait shot, eye-level angle, shallow depth of field, 35mm film look

Aspect Ratio
3:4

Negative Prompt
, exaggerated anatomy, glamour lighting, studio setup, over-smoothed skin, cartoon style, AI artifacts, harsh color grading
```

## 90s Grunge Candid Photo with Lighter and French Fry

> Fotogerçekçi, sinematik fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "project_metadata": {
    "aspect_ratio": "9:16",
    "target_output": "Photorealistic, cinematic analog film photography, high-detail capture of a low-light candid moment."
  },
  "main_subject_detailed": {
    "demographics": "A young woman in her early 20s with a natural, slightly edgy look.",
    "hair": "Shoulder-length dirty blonde hair, textured, slightly messy strands falling naturally around her face and shoulders, catching the warm light.",
    "face_and_expression": {
      "gaze": "Looking downwards and slightly to the side, away from the camera, eyes half-closed in a relaxed manner.",
      "expression": "Calm, introspective, nonchalant.",
      "skin": "Natural skin texture visible, illuminated by warm light, showing realistic pores and slight shine on cheekbones."
    },
    "pose_and_action": "Medium vertical shot. She is holding a lit lighter in her right hand near her face. A single french fry is held casually between her lips. Her left hand holds a fast-food fry container against her torso."
  },
  "wardrobe_and_styling": {
    "top": "Simple black spaghetti strap camisole top, form-fitting.",
    "outerwear": "An oversized black garment (cardigan or jacket) slid down completely off her shoulders, visible only on her upper arms and the lower frame.",
    "jewelry": "A simple, thin silver ring on the ring finger of her right hand. A tiny stud earring in her left ear."
  },
  "props_and_objects": {
    "lighter": "A standard red disposable lighter (like a Bic), held actively with a visible, flickering warm flame issuing from the top.",
    "food": "A classic red cardboard french fry sleeve (recognizable McDonald's style silhouette), filled with golden french fries. The fry in her mouth is partially eaten."
  },
  "cinematography_and_lighting": {
    "primary_light_source": "Dramatic, warm orange chiaroscuro lighting originating solely from the lighter flame. This light intensely illuminates her lower face, lips, nose, right hand, and the chest area.",
    "secondary_light_effect (crucial)": "A harsh, direct flash effect is present, creating sharp, defined, dark shadows of the subject against the background wall. This creates a high-contrast, 'snapshot' aesthetic.",
    "shadows": "Deep, hard shadows cast directly behind her on the wall.",
    "color_palette": "Dominated by warm oranges and deep blacks, muted neutrals in the background. Low saturation except for the flame and the red objects."
  },
  "environment_and_atmosphere": {
    "setting": "An indeterminate indoor space, likely a dim room or hallway late at night.",
    "background_texture": "A plain, textured matte wall painted in a neutral beige/grey tone. The wall shows slight imperfections and grain under the harsh lighting.",
    "mood": "Edgy, candid, nocturnal, intimate, moody, nostalgic, 90s grunge revival vibe."
  },
  "artistic_style_modifiers": {
    "film_emulation": "Analog film photography aesthetic, evident grain structur"
  }
```

## High-End Influencer Mirror Selfie in Hot Pink Set

> Fotogerçekçi, lüks selfie fotoğrafı üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "specification_metadata": {
    "version": "16.0_modular_atomic",
    "rendering_engine": "8K Photorealistic Hyper-Definition",
    "aspect_ratio": "9:16",
    "style_intent": "High-End Influencer Lifestyle Photography"
  },
  "subject_schema": {
    "biometrics": {
      "identity": " woman Ana de Armas with good body",
      "physique": "Athletic / Toned build",
      "facial_profile": {
        "complexion": "Clear / Flawless",
        "features": "Refined / Sharp",
        "skin_shader": "Luminous / Natural texture"
      }
    },
    "capillary_logic": {
      "color": "Long, sleek blonde",
      "style": "Straightened / High-sheen",
      "fringe_logic": "Messy bangs spread naturally across the forehead",
      "physics": "Silky texture / Individual strand rendering"
    },
    "performance_kinematics": {
      "pose_archetype": "Crouching low mirror selfie",
      "spatial_orientation": "Full-body reflection",
      "gesture": "Holding device with both hands at a slight downward tilt"
    }
  },
  "wardrobe_schema": {
    "apparel_system": {
      "type": "Avant-Garde Two-Piece Set",
      "fabric_logic": {
        "texture": "Shimmery / Glittery / Reflective",
        "material": "High-luster metallic weave"
      },
      "chroma_profile": {
        "primary": "{argument name="outfit color" default="Vibrant Hot Pink"}",
        "accent": "Light Yellow"
      },
      "garment_architecture": {
        "upper": "Strapless bandeau / Diagonal midriff cutout",
        "lower": "High-waisted maxi skirt / Dramatic thigh-high slit / Hip-knot detailing"
      }
    },
    "accessory_system": {
      "material": "Polished Silver",
      "items": [
        { "type": "Necklace", "detail": "Layered silver chains" },
        { "type": "Earrings", "detail": "Ornate silver chandeliers" },
        { "type": "Bracelets", "detail": "Multiple thin silver bands" }
      ]
    }
  },
  "hardware_node": {
    "device_spec": {
      "model": "iPhone 16 Pro Max",
      "finish": "Silver / Gray Titanium",
      "
    }
  },
  "environmental_rig": {
    "scenography": {
      "interior_style": "Modern Minimalist",
      "surfaces": {
        "floor": "Light wood planks",
        "rug": "Light grey shag / High-pile texture",
        "walls": "Neutral matte white"
      },
      "props": {
        "mirror": "Large floor-length mirror with an ornate gold frame"
      }
    },
    "illumination_architecture": {
      "source_type": "Natural soft indoor daylight",
      "distribution": "Even / Diffused",
      "shadow_logic": "Soft-ambient / Zero harsh contrast"
    }
  },
  "technical_logic_node": {
    "optical_parameters": {
      "shot_type": "Wide-angle mirror reflection",
      "perspective": "Eye-level / Slightly tilted downward",
      "focus_mapping": "Sharp focus on subject and garment textures"
    },
    "color_theory": {
      "base_palette": ["Monochromatic grays", "Metallic silver"],
      "con"
    }
  }
```

## Cinematic Couple Embrace in Lake Water

> Fotogerçekçi, sinematik çift fotoğrafı üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "generation_request": {
    "meta_data": {
      "tool": "NanoBanana Pro",
      "task_type": "photoreal_cinematic_couple_in_lake_intimate_water_embrace",
      "version": "v1.0_LAKE_EMBRACE_WET_FABRIC_FILM_LOOK_EN",
      "priority": "highest"
    },
    "references": {
      "reference_image_1": {
        "source": "UPLOAD_REFERENCE_IMAGE (REQUIRED)",
        "purpose": "POSE_COMPOSITION_MOOD_LOCK",
        "strict_lock": true,
        "preserve_pose_relationship": true,
        "preserve_water_level": true,
        "preserve_color_mood": true
      }
    },
    "output_settings": {
      "aspect_ratio": "4:5",
      "orientation": "portrait",
      "resolution_target": "ultra_high_res",
      "render_style": "ultra_photoreal_cinematic_film_still",
      "sharpness": "crisp_subject_soft_background",
      "film_grain": "subtle_35mm_film_grain",
      "color_grade": "moody_green_warm_film",
      "dynamic_range": "high",
      "skin_tone": "natural_true_to_life"
    },
    "camera": {
      "camera_style": "cinematic portrait",
      "lens": "85mm",
      "aperture": "f/2.0",
      "shutter_speed": "1/800",
      "iso": 500,
      "white_balance": "overcast_daylight",
      "focus_mode": "eye_af",
      "focus_priority": "faces_then_hands"
    },
    "global_scene": {
      "setting": "calm dark-green lake water, subtle ripples, no visible shore, minimal distractions",
      "time_of_day": "overcast afternoon",
      "lighting": "soft diffused light, gentle contrast, realistic specular highlights on wet skin and wet fabric",
      "mood": "intimate, romantic, raw, cinematic"
    },
    "subjects": {
      "group": {
        "count": 2,
        "description": "romantic couple embraced in the lake water, physically realistic interaction",
        "male_subject": {
          "wardrobe": "white button-up shirt, soaked and semi-transparent in places, fabric clinging naturally, no logos",
          "pose": "submerged to chest level, arms supporting the woman at her waist/hips, smiling up at her",
          "wetness_detail": "wet hair, droplets on face, wet shirt creases, waterline marks on fabric"
        },
        "female_subject": {
          "wardrobe": "{argument name="female attire" default="cream/ivory satin or soft fabric dress"}, fully wet, heavier drape, clinging folds, realistic translucency (non-explicit), no modern lingerie look",
          "pose": "sitting/leaning on the man's thigh/hip support, torso forward, face close to his, intimate gaze",
          "wetness_detail": "wet hair strands, water droplets on shoulders/arms, dress hem submerged with floating folds"
        }
      }
    },
    "physics_realism": {
      "water_interaction": "realistic ripples radiating from bodies, small splashes at contact points, meniscus around fabric and skin, buoyancy consistent with pose",
      "fabric_behavior": "wet fabric weight visible, realistic fold tension, no stiff cloth",
      "skin_and_hair": "wet sheen on skin, natural pores, stray wet hair stran"
    }
  }
}
```

## Candid Kiss in Pera Museum Film Still

> Fotogerçekçi, sinematik fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "generation_request": {
    "meta_data": {
      "tool": "NanoBanana Pro",
      "task_type": "photoreal_candid_romance_interior_film_still",
      "version": "v1.0_PERA_MUSEUM_PAINTING_KISS_EN",
      "priority": "highest"
    },

    "output_settings": {
      "aspect_ratio": "4:5",
      "orientation": "portrait",
      "resolution_target": "ultra_high_res",
      "render_style": "ultra_photoreal_candid_film_still",
      "sharpness": "crisp_but_natural",
      "film_grain": "subtle_35mm",
      "color_grade": "restrained_true_to_life_museum_tones",
      "dynamic_range": "natural_not_hdr",
      "skin_rendering": "real_texture_no_retouch"
    },

    "global_rules": {
      "camera_language": "35mm lens equivalent, eye-level, imperfect framing, candid documentary feel, focus on eyes when people are present",
      "lighting_language": "motivated interior light only (museum track lights + ambient bounce), deep but detailed shadows, no flash",
      "authenticity_markers": "subtle halation on highlights, tiny film gate weave, real museum reflections, no studio look"
    },

    "creative_prompt": {
      "scene_summary": "Inside {argument name="museum name" default="Pera Museum, Istanbul"}. A young couple in their early 20s shares a quiet kiss in front of Osman Hamdi Bey’s famous painting '{argument name="painting name" default="The Tortoise Trainer"}'. It feels like a real, observed moment—an art-film still, not posed.",
      "subjects": {
        "count": 2,
        "description": "the same young man and woman (early 20s), ordinary and real, not model-like; faces visible and eyes sharp when visible",
        "expression": "gentle, restrained intimacy; no exaggerated romance; natural micro-expressions",
        "skin_and_face": "natural skin texture, slight imperfections preserved, no beauty retouch, no plastic skin"
      },
      "wardrobe": "simple student outfits in neutral tones (beige, grey, navy), slightly wrinkled, no logos; minimal natural makeup",
      "action": "a soft, brief kiss—foreheads close, hands lightly touching; respectful and discreet in a public museum setting",
      "environment_details": {
        "location": "Pera Museum gallery interior",
        "background": "the painting 'The Tortoise Trainer' visible behind them (recognizable composition), framed on the wall, museum-grade lighting",
        "museum_realism": "gallery walls, subtle floor reflections, quiet visitors far in background softly out of focus (optional, not prominent), no readable signage"
      },
      "lighting": "museum track lighting creates soft highlights on the frame and faces; gentle falloff; no harsh shadows; no flash",
      "composition": "eye-level medium shot, slightly off-center framing; couple in foreground, painting framed clearly behind; background softly receding; not symmetrical, not staged",
      "mood": "quiet, human, intimate—love against the weight of art and history"
    },

    "hard_constraints": [
      "photoreal only",
      "no explicit content (just a gentle "
    ]
  }
}
```

## Candid Flash Photo of Woman Laughing on a Yacht at Sunset

> Kadın figürlü görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Sloane was taking video of the sunset over the Mediterranean, leaning back against the yacht railing, when her friend showed her a ridiculous meme on their phone. Caught off-guard, she throws her head back in a genuine, messy laugh. The friend instinctively snaps the picture using direct flash despite the strong natural light, resulting in a chaotic, high-contrast image. Her hair is wet from a recent swim, and the black swimsuit catches the light intensely, highlighting the water droplets on her skin.
```

## Sunkissed Pink Bikini Lifestyle Photo (Top-Down Angle)

> Fotogerçekçi, minimal fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
"subject": {
"demographics": "Young adult fictional woman, clearly 21–24",
"hair": {
"color": "platinum blonde",
"style": "waterfall layers falling naturally",
"length": "mid-back"
},
"face": {
"shape": "soft oval",
"eyes": "blue",
"expression": "soft relaxed smile with eyes gently closed",
"skin": "very fair porcelain skin with light natural freckles"
},
"body": {
"build": "soft feminine realistic proportions",
"bust": "full natural chest with realistic weight and shape",
"posture": "upright seated, shoulders relaxed"
}
},

"pose_and_camera": {
"pose": "she is seated on an outdoor lounge chair with her hands placed behind her on the seat for support",
"torso": "upper body slightly leaning forward in a natural relaxed way",
"head": "tilted slightly downward",
"camera_angle": "clearly top-down, taken from slightly above her eye level",
"framing": "upper body and hips fully visible",
"visual_emphasis": "due to the top-down angle, the chest area appears naturally prominent and clearly visible, similar to a bikini lifestyle photo"
},

"wardrobe": {
"outfit_type": "two-piece bikini",
"color": "{argument name="bikini color" default="bright pink"}",
"style": "minimal classic bikini with thin straps and metal ring details",
"fit": "realistic natural fabric tension"
},

"environment": {
"setting": "sunlit outdoor patio area",
"floor": "light stone tiles",
"furniture": "neutral toned lounge chair",
"background": "soft greenery and bushes",
"lighting": "bright warm natural sunlight with soft shadows",
"mood": "calm relaxed summer atmosphere"
},

"aesthetic": {
"style": "realistic natural photography",
"tone": "warm sunlit lifestyle feeling",
"color_palette": "pink swimwear contrasting with pale skin and natural tones"
},

"negative_prompt": {
"avoid": [
"cartoon or anime style",
"unrealistic proportions",
"studio background",
"flat front-facing camera angle",
"blurred background",
"harsh lighting",
"airbrushed plastic skin"
]
}
}
```

## Candid Analog Film Snapshot of Friends in a Bar

> Retro fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt": {
    "overall_scene": "A candid, direct-flash analog film photograph of two young women enjoying a night out, seated closely on a leather banquette in a dimly lit, vintage-styled bar. The aesthetic is lo-fi, grainy, with warm colors and hard flash shadows.",
    "aspect_ratio": "9:16",
    "photography_style": {
      "type": "Analog film snapshot",
      "lighting": "Direct on-camera flash, creating harsh highlights and deep shadows",
      "texture": "Heavy film grain, slightly desaturated but warm color palette, vintage vibe",
      "composition": "Vertical portrait, candid moment capture"
    },
    "subjects": {
      "count": 2,
      "relationship": "Friends, close physical contact, energetic and playful interaction"
    },
    "subject_1_left": {
      "description": "Woman with sun-kissed skin and long, wavy, balayage blonde hair.",
      "action": "Leaning into her friend while actively sipping from a clear rocks glass filled with ice and a drink.",
      "attire": {
        "top": "{argument name="top style 1" default="Black structured corset-style bodice top with defined bust cups and straps"}.",
        "bottoms": "Grey tailored wide-leg trousers.",
        "accessories": "Distinctive white puka shell choker necklace, multiple stacked gold rings on her left hand holding the glass."
      },
      "expression": "Engaged in the action of drinking, looking slightly upwards and to the side."
    },
    "subject_2_right": {
      "description": "Woman with long, dark brunette hair, leaning slightly against the back of the booth.",
      "action": "Playful pose with right arm raised straight up in the air enthusiastically.",
      "attire": {
        "top": "White strapless tube top featuring a red and black graphic newspaper/magazine print (visible text fragments include 'SENSATION', 'PROPAGANDA').",
        "bottoms": "Light-wash blue denim jeans.",
        "accessories": "Layered gold chain bracelets on the raised right wrist, gold rings."
      },
      "expression": "Eyes scrunched closed in joy, tongue sticking out playfully."
    },
    "environment": {
      "seating": "Ribbed, worn brown leather banquette couch with visible texture and stitching.",
      "background_wall": "Dark wood wainscoting on the lower half. The upper half features a large, aged, sepia-toned mural or wallpaper depicting historical European architecture with repetitive arches and facades.",
      "details": "A modern smartphone is resting face-up on the leather seat cushion near the right woman's hip. The general atmosphere is dark and moody outside of the flash radius."
    }
  }
```

## Emily Blunt Red Carpet Portrait with Extreme Technical Detail

> Minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{ "output_schema": { "metadata": { "camera_simulation": { "brand_model": "Sony A7R IV (61MP Exmor R CMOS Sensor)", "lens_characteristics": "Sony FE 85mm f/1.4 GM, razor-sharp optical clarity with organic rendering, subtle chromatic aberration at frame edges", "focal_length_mm": "85mm (telephoto portrait compression)", "aperture_f": "f/1.8 (creamy bokeh, sharp focus on facial features while ears and background melt)", "shutter_speed": "1/200s (perfectly frozen movement with natural skin softness)", "ISO_and_Grain": "ISO 400, clean digital shadows with fine, high-frequency luminance noise for realism", "distance_estimate": "1.5 meters (Medium Close-Up)" }, "lighting_physics": { "primary_source": "High-intensity event flash with bounce-diffuser, creating sharp catchlights in eyes", "subsurface_scattering": "High; warm red glow through the cartilage of the ears and edges of the nostrils", "global_illumination": "Warm ambient floor-bounce from red carpet, filling neck shadows with subtle crimson tones", "light_modifiers": "Direct flash-induced specular highlights on skin oils and lip gloss", "color_temperature_k": "5500K (Daylight balanced flash) against warm interior background", "volumetric_lighting": "Subtle dust motes visible in the flash-path, slight atmospheric haze from event floor", "specular_highlights": "Moisture-glint on the philtrum, sweat-sheen on the collarbones, micro-reflections in dilated pupils" } }, "composition_and_framing": { "aspect_ratio": "4:5 (Portrait)", "camera_angles": "Slight low-angle, chest-level perspective to emphasize the pose", "framing_technique": "Candid 'paparazzi' style, aggressive framing focusing on torso and head, slight 'dirty frame' with out-of-focus background figure", "subject_geometry": "Symmetrical arm placement framing the face, strong vertical line of the spine", "background_depth": "Layered Z-axis; subject sharp, background premiere-poster blurred into abstract shapes" }, "subject_physiometry": { "demographics_and_build": { "age_estimate": "38-42", "ethnicity_specifics": "English-Irish ancestry, fair skin with cool pink undertones and subtle sun-kissed tan lines", "body_type_category": "Athletic-lean, toned upper body with feminine curves", "anthropometric_ratios": "Strong biacromial width, elegant long neck" }, "skeletal_and_muscular_detail": { "skeletal_prominence": "Sharp, prominent clavicles; visible manubrium; slight protrusion of the acromion process in the shoulders", "muscle_engagement": "Tensed deltoids and triceps from the overhead arm-pull, visible sternocleidomastoid tendons in the neck", "postural_dynamics": "Arms raised behind head, chest expanded, slight arch in the upper thoracic spine" }, "micro_epidermal_texture": { "skin_state": "Visible skin pores on cheeks and nose, fine vellus hair on the forearms, localized goosebumps on the upper arms", "imperfections": "Small mole near the collarbone, slight redness on the chest from h
```

## Meme Generation Prompt for Caffeine and Exhaustion

> Minimal görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Meme: "{argument name="meme quote" default="I've achieved the perfect balance of caffeine and exhaustion"}"
```

## Candid Festival Portrait at Sunset

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt": "A candid, cinematic photo of a young woman with long red hair smiling at an outdoor music festival at sunset. She is wearing a {argument name="top color and style" default="light blue denim corset-style top"} and blue jeans, holding a clear plastic cup of beer in one hand while brushing her hair back with the other. Warm stage lights glow behind her, with a large concert stage, LED screens, and crowd barriers softly blurred in the background. The mood is joyful and carefree, with natural skin texture, soft freckles, and realistic lighting. Shallow depth of field, vibrant yet natural colors, documentary-style festival photography.",
  "style": "photorealistic",
  "lighting": "golden hour, warm concert lighting, soft highlights",
  "camera": {
    "lens": "50mm",
    "aperture": "f/1.8",
    "focus": "sharp subject, blurred background"
  },
  "composition": "mid-shot portrait, subject centered, candid pose",
  "mood": "joyful, relaxed, summery",
  "quality": "high detail, natural textures, professional photography"
}
```

## Miniature Diorama in a Glass Bottle

> 3B sahne üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A diorama of a tiny [{argument name="character" default="Doraemon"}] trapped inside an old glass medicine bottle. Isometric view, macro photograph. Inside the bottle, [{argument name="element inside bottle" default="flying Doraemon"}] is visible. Natural light, extremely detailed, miniature feel.
```

## Alraune (Mandragora) Transformation Prompt

> Karakter görseli üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A plant spirit integrated with a giant flower!
A floral dress that is fantastical and cute 🌸
```

## Luxury Cinematic Balcony Sunset Portrait

> Sinematik, minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "render_goal": "Luxury cinematic sunlight portrait",
  "subject": {
    "pose": "female leaning slightly on balcony railing",
    "expression": "content, reflective smile"
  },
  "wardrobe": "{argument name="dress material and color" default="silk slip dress in warm champagne color"}",
  "environment": {
    "location": "high-rise balcony at sunset",
    "props": "soft sky gradient, distant cityscape glow"
  }
}
```

## Hyper-Realistic Cinematic Scene of Ronaldo Losing a Video Game to Subject

> Fotogerçekçi, sinematik sahne üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
A hyper-realistic, ultra-detailed 8K cinematic photograph captured with a 35mm lens, medium-wide shot, set inside a realistic, modern apartment living room with a natural, lived-in home atmosphere.

Scene logic & composition:
The TV is positioned directly in front of the players and remains outside the camera frame.
A large decorative mirror on the wall subtly reflects the TV screen, clearly showing the final match result.

In the mirror reflection, the football video game result screen displays a crushing score: {argument name="winning score" default="10"} – {argument name="losing score" default="0"}, clearly in favor of the main subject.
The numbers are bold, bright, and unmistakable against a green pitch and stadium crowd background.

In the foreground, the main subject (uploaded 100% face as reference, identity fully locked and preserved) is seated on a comfortable couch, body oriented straight toward the unseen TV. He is wearing a relaxed home tracksuit , calm and confident, with a controlled victorious expression after the dominant win.

Seated next to him on the couch is {argument name="frustrated player" default="Cristiano Ronaldo"}, holding a PlayStation controller tightly.
His body language shows clear frustration and anger: tense jaw, furrowed brows, clenched fists, shoulders tight, leaning forward aggressively.
His expression communicates competitive rage and disbelief after losing so badly.

Standing slightly behind and to the side of the couch is {argument name="amused player" default="Lionel Messi"}, relaxed and casual, eating food from a plate while watching the scene.
He is smiling subtly, enjoying the moment, completely calm and unbothered, creating a strong contrast with Ronaldo’s anger and adding humor and human warmth to the scene.

A realistic coffee table sits between the couch and the TV, filled with casual home snacks and drinks: pizza slices, chips, sandwiches, and soft drinks, slightly messy to enhance realism.

Lighting is soft, cinematic, and natural, combining ambient room light with the reflected TV glow from the mirror, which subtly illuminates faces and hands.
Depth of field keeps the faces and mirror reflection sharp while softly blurring background elements.

Ultra-realistic skin texture, natural fabric wrinkles, realistic controller reflections, subtle dust particles in the air.
Photorealistic, candid, unstaged moment.
A perfect balance of tension, humor, and realism
```

## Photorealistic Cinematic Street Romance in Istanbul Snow

> Fotogerçekçi, sinematik şehir ve sokak sahnesi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "generation_request": {
    "meta_data": {
      "tool": "NanoBanana Pro",
      "task_type": "photoreal_candid_street_romance",
      "version": "v1.3_ISTANBUL_SNOW_SNOWMAN_LOVE_EN",
      "priority": "highest"
    },

    "output_settings": {
      "aspect_ratio": "4:5",
      "orientation": "portrait",
      "resolution_target": "ultra_high_res",
      "render_style": "ultra_photoreal_candid_street_film_still",
      "sharpness": "crisp_but_natural",
      "film_grain": "subtle_35mm",
      "color_grade": "true_to_life_winter_natural",
      "dynamic_range": "natural_not_hdr",
      "skin_rendering": "real_texture_no_retouch"
    },

    "global_rules": {
      "camera_language": "35mm lens equivalent, eye-level, imperfect framing, candid documentary feel, focus on eyes when people are present",
      "authenticity_markers": "subtle halation on snow highlights, tiny film gate weave, slight background motion blur only, real winter street texture, no studio look",
      "lighting_language": "motivated natural light only (overcast snowy daylight), deep but detailed shadows"
    },

    "creative_prompt": {
      "scene_summary": "{argument name="scene summary" default="Istanbul during a snowy day. A young couple in their early 20s builds a snowman together while snow continues to fall. A quiet, candid moment of shared joy—love without performance."}",

      "subjects": {
        "count": 2,
        "description": "the same young man and woman (early 20s), university students, ordinary and real, not model-like; faces visible and eyes sharp",
        "expression": "soft laughter, concentration, shy happiness; restrained and natural",
        "skin_and_face": "natural skin texture, slightly reddened cheeks from cold, no beauty retouch, no plastic skin"
      },

      "wardrobe_and_props": {
        "female": "simple winter coat in neutral tone, scarf loosely wrapped, gloves slightly wet from snow, long hair partially tucked into coat",
        "male": "dark winter jacket, knit sweater underneath, simple jeans, gloves in hand or worn",
        "props": "partially built snowman between them, snow clinging to sleeves and hair"
      },

      "micro_action": "they roll snow together, hands brushing accidentally; one adjusts the snowman’s head while the other laughs; snowflakes collect on shoulders and eyelashes",

      "environment_details": {
        "location": "Istanbul neighborhood street or park ({argument name="location vibe" default="Moda / Kuzguncuk / university surroundings vibe"})",
        "background": "old apartment facades dusted with snow, parked cars lightly covered, bare tree branches, a few distant passersby softly blurred",
        "ground_details": "fresh snow underfoot, uneven footprints, slushy edges near the pavement"
      },

      "lighting": "soft overcast winter daylight, diffused by snowfall; gentle contrast; subtle halation on bright snow surfaces",

      "composition": "eye-level medium shot, slightly off-center framing, imperfect crop like real street ph"
    }
  }
}
```

## Photorealistic Convenience Store Clerk Cinematic Shot

> Fotogerçekçi, sinematik hayvan görseli üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Create A high-resolution, photorealistic eye-level shot of a friendly male convenience store clerk standing behind a counter. He is wearing a {argument name="uniform color" default="blue and red"} polo shirt uniform. Behind him are refrigerated glass-door coolers filled with colorful bottled drinks. In front of him is a checkout counter with a display of snacks, chips, and a glass warmer containing hot dogs and donuts. Bright fluorescent convenience store lighting, cinematic indomaret aesthetic, shallow depth of field, 8k resolution
```

## Alice in Wonderland Transformation Prompt

> Hayvan görseli üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Welcome to Wonderland!
A bewildered face surrounded by giant mushrooms and a cat 🍄🐈
```

## Bikini Snowboarding Influencer Snapshot Prompt

> Fotogerçekçi fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
"subject": {
"description": "Young woman with long platinum blonde hair styled in a high ponytail with distinct long braids and loose strands framing the face.",
"body_type": "Slender and fit physique with a prominent, visually dominant bust volume showing natural gravity and fullness. Narrow waist, toned abdomen, and curvy hips. Skin is fair with realistic texture.",
"outfit": {
"upper_body": "Black triangle bikini top with a small silver clasp in the center, accentuating the chest.",
"lower_body": "Black bikini bottoms with thin straps pulled high on the hips. Black snowboard pants are unzipped and pulled down around the shins and calves, exposing the thighs and hips.",
"accessories": "Black winter gloves, thin black choker necklace.",
"footwear": "Chunky black snowboard boots with red accents."
},
"equipment": "Black snowboard attached to feet, positioned diagonally across the frame."
},
"pose": {
"action": "Dynamic snowboarding stance, carving on a snowy slope.",
"posture": "Knees bent in a crouch, leaning forward slightly. Torso twisted slightly towards the camera. Left arm extended outward to the side for balance, right arm tucked closer to the body near the legs.",
"head_position": "Head turned slightly to her right, looking off-camera.",
"weight_distribution": "Balanced on the snowboard edge, conveying motion and stability."
},
"environment": {
"setting": "Alpine ski resort slope.",
"background_elements": [
"Snow-covered mountains in the distance.",
"Ski lift cables and chairs visible in the mid-ground.",
"Expansive white snow ground texture.",
"Overcast, cloudy sky."
],
"atmosphere": "Cold, winter atmosphere."
},
"camera": {
"angle": "Low angle shot, looking up at the subject to emphasize height and movement.",
"lens": "Wide-angle lens, slightly distorting the perspective to enhance the dynamic feel (fisheye influence).",
"framing": "Full body shot capturing the snowboard and surroundings.",
"depth_of_field": "Subject in sharp focus, background slightly softer but visible."
},
"lighting": {
"type": "Natural overcast daylight.",
"quality": "Soft, diffuse lighting with no harsh shadows.",
"tone": "Cool, blue-tinted ambient light typical of snowy environments.",
"shadows": "Subtle shading on the skin and snow, defining form without high contrast."
},
"mood_and_expression": {
"expression": "Wide, genuine smile with visible teeth, conveying joy and excitement.",
"mood": "Playful, energetic, adventurous, and confident."
},
"style_and_realism": {
"style": "Photorealistic influencer snapshot.",
"aesthetic": "High-fidelity social media aesthetic with slight chromatic aberration effects on the edges (motion blur feel).",
"rendering": "Unreal Engine 5 level detail on skin texture and snow particles."
},
"colors_and_tone": {
"palette": "Dominant cool whites and blues from the snow and sky, contrasted with the stark black "
}
```

## Hanna-Barbera Style Political Figures Cartoon Portrait

> Minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A full-body cartoon portrait of {argument name="character name" default="CHARACTER"} , illustrated in a 1960s Hanna-Barbera mid-century modern style with bold, simplified shapes and clean black outlines. The character has exaggerated features (such as a large nose or chin) and a minimal color palette. The outfit reflects the character’s typical style or personality and is rendered in flat colors with no shading or texture effects. Hands are behind the back, and the posture is upright and slightly leaning back for a pompous or dignified expression. No smudging. No shading. Vector friendly. No paper textures or grain effects. Bold and crisp vector lines. Keep the illustration vector-friendly and clean. Square aspect ratio
```

## Pixar-Quality 3D Chibi Character with Mini Jeep

> Minimal, lüks 3B sahne üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Use uploaded photos, Create A cute 3D chibi-style character leaning against a parked mini chibi Jeep, wearing a clean monochrome outfit: plain t-shirt, straight-fit pants, and minimalist sneakers. Holding a takeaway coffee cup, relaxed confident smile. Big head, expressive eyes, modern fade haircut. Cozy café courtyard with wooden chairs, warm sunlight, soft depth of field, Pixar-quality 3D render, playful yet premium aesthetic, square aspect rat
```

## Paparazzi-Style Candid Photo Prompt

> Fotogerçekçi, sinematik fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Paparazzi-style extreme close-up photo of a woman with striking facial features, caught off-guard while turning toward the camera. Face and shoulders only, shot from a low angle. Strong harsh on-camera flash, grainy high-ISO, raw candid street-photography feel. Background shows a crowded scene with motion blur ({argument name="background setting" default="Paris Fashion Week atmosphere"}). Intense, spontaneous energy, imperfect and real. She is wearing a {argument name="clothing item" default="school uniform"}. Ultra-realistic, cinematic realism, high detail skin texture, slight lens distortion.

Camera style: “35mm paparazzi lens, f/2.8, flash blown highlights”
Look: “2000s tabloid photo aesthetic”
Quality: “sharp focus on face, background heavily blurred and streaked”
```

## Golden Hour Seaside Portrait with Identity Preservation

> Sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Create an image using the exact same face as the reference image (100% identical, no facial changes at all).
A close-up profile shot of a beautiful, cute young woman, standing slightly sideways and gently turning her face toward the camera with a soft, subtle smile.
Makeup:
Natural makeup with a dewy, glowing skin finish. Emphasis on healthy, luminous skin texture. Soft light pink blush applied on the cheeks and lightly across the tip of the nose. Glossy gradient pink lips, giving a juicy, hydrated look. Overall fresh, natural, and radiant (Dewy look).
Skin:
Very fair, bright, smooth, and flawless skin.
Hair:
Long brown hair loosely tied in a low ponytail at the back. Strong seaside wind causes the hair to flow freely and messily. Several loose strands blow across her face and eyes, creating natural movement and an effortless, cinematic feel.
Clothing:
Wearing a soft, fluffy {argument name="sweater color" default="cream-beige"} knit sweater with a wide neckline that subtly reveals the collarbones and upper chest area. Fabric looks warm, cozy, and textured.
Scene & Atmosphere:
Set by the seaside during sunset (Golden Hour). A vast ocean stretches into the background. The horizon meets a sky filled with soft orange and pink tones fading into light purple hues.
The sun appears as a small glowing circle, about to dip below the horizon on the left side. A small boat floats far away in the distance.
Lighting:
Warm golden sunlight creates a delicate golden rim light around her hair, highlighting individual strands. Soft, natural light with gentle shadows.
Mood & Style:
Romantic, quiet, slightly lonely, melancholic yet beautiful. Dreamy, cinematic, emotional, and poetic atmosphere. Shallow depth of field, soft background blur, high realism, ultra-detailed, natural photography style.
```

## Character on a High Mountain Peak with Text in Clouds

> Manzara üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "reference_priority": {
    "character_face": "STRICT_REFER_TO_IMAGE",
    "outfit_and_hair_logic": "FORCE_EXACT_REPLICA_FROM_REFERENCE",
    "footwear_logic": "FORCE_EXACT_REPLICA_FROM_REFERENCE",
    "consistency_weight": "MAXIMUM"
  },
  "subject": {
    "type": "woman_identity_perfectly_matched_to_reference_image",
    "framing": "extreme_high-angle_bird's-eye_view_full-body_shot",
    "identity_lock": "maintaining_identical_facial_features_from_reference",
    "features": {
      "eyes": "looking_up_at_camera_with_a_bright_friendly_gaze",
      "hair": "EXACT_REPLICATE_HAIRSTYLE_FROM_REFERENCE: length, color, texture, and style must be identical, no headwear",
      "expression": "cheerful_and_cute_expression_with_a_playful_smile"
    },
    "pose_structural_lock": {
      "overall": "standing_confidently_at_the_highest_point_of_a_rugged_mountain_peak",
      "arms": "right_hand_raised_near_the_eye_making_a_peace_sign_V-sign_YA_gesture",
      "hands": "fingers_clearly_formed_into_a_peace_sign_near_the_face",
      "shoulders": "slightly_slouched_creating_a_top-down_foreshortening_effect",
      "perspective": "heavy_wide-angle_distortion_making_the_head_look_larger_than_feet"
    }
  },
  "apparel_specification": {
    "logic": "CLOTHING_AND_FOOTWEAR_MUST_BE_AN_EXACT_CLONE_OF_REFERENCE_IMAGE",
    "outfit_main_piece": {
      "top": "Identical_inner_layer_as_seen_in_reference",
      "bottom": "Identical_pants_from_reference_image",
      "footwear": "EXACT_REPLICATE_FOOTWEAR_FROM_REFERENCE: replicate the specific shoes, colors, and design from the reference image exactly"
    }
  },
  "environment": {
    "setting": "the_summit_of_a_high_mountain_with_jagged_rocks_and_a_cliff_edge",
    "lighting": "bright_natural_daylight_with_soft_clouds_b"
  },
  "text_in_clouds": "{argument name="cloud text" default="YOUR TEXT HERE"}"
}
```

## Golden Hour Bedroom Portrait with Lace Foot Jewelry

> Fotogerçekçi, lüks portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt": "Elegant portrait of a young woman in a sunlit bedroom, sitting gracefully on a chair near a window. She has long dark braided hair. Wearing a pink-white floral off-shoulder top and comfortable white shorts. Detailed focus on her feet adorned with intricate white lace floral jewelry and silver glitter nail polish. Soft natural daylight, warm golden hour glow, blurred bedroom background with vanity and mirror. Photorealistic, 50mm lens, sharp focus on lace details and skin texture, 8k resolution, serene expression.",
  "negative_prompt": "cartoon, painting, illustration, (lingerie, underwear:1.4), provocative, distorted, blurry, lowres, extra limbs, shoes, boots, socks, dark shadows, heavy makeup.",
  "reference_image": {
    "enabled": true,
    "strength": 0.85, 
    "description": "Young woman sitting on a chair, cross-legged pose, floral top, white lace foot jewelry, long braids, natural window light."
  },
  "style": "Photorealistic lifestyle photography, soft airy aesthetic",
  "aspect_ratio": "3:4",
  "lighting": "Golden hour window light, soft specular highlights"
}
```

## Whimsical Portrait Blending Realism with Tiny Pixar Character

> Fotogerçekçi portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "Objective": "Create a heartwarming, whimsical portrait blending photorealistic realism with a tiny Pixar-style animated character",
  "PersonaDetails": {
    "PrimarySubject": {
      "Type": "Young girl",
      "Expression": "Bright, joyful smile",
      "Hair": {
        "Style": "Long light-brown hair",
        "Accessories": "Cute ribbon bows"
      },
      "Wardrobe": {
        "Outerwear": "Casual denim jacket",
        "Top": "Soft neutral-colored shirt"
      }
    },
    "SecondarySubject": {
      "Type": "Tiny 3D cartoon version of the girl",
      "Scale": "Miniature, held delicately between fingers",
      "Style": "Pixar-style 3D character",
      "Proportions": "Oversized expressive eyes, rounded features",
      "Hair": "Pigtails matching the real girl",
      "Wardrobe": "Denim outfit matching the real subject",
      "Pose": "Arms raised joyfully"
    }
  },
  "Composition": {
    "Framing": "Close-up to medium portrait",
    "Interaction": "Clear playful interaction between girl and miniature character",
    "DepthOfField": "Shallow depth of field",
    "Focus": "Ultra-sharp focus on both faces"
  },
  "LightingAndBackground": {
    "Lighting": "Warm natural daylight",
    "Background": {
      "Style": "Soft golden bokeh",
      "Mood": "Dreamy, magical"
    }
  },
  "ArtDirection": {
    "StyleFusion": [
      "Photorealistic child portrait photography",
      "Pixar-style 3D animated character"
    ],
    "Aesthetic": "Magical realism with playful scale contrast",
    "TextureDetail": "Ultra-detailed skin, fabric, and 3D materials"
  },
  "MoodAndTone": {
    "Mood": "Heartwarming, joyful, whimsical",
    "EmotionalFeel": "Wonder, innocence, playful imagination"
  },
  "PhotographyStyle": {
    "Genre": "Cinematic lifestyle portrait photography",
    "LensFeel": "Portrait lens with creamy bokeh",
    "ImageQuality": "8K ultra-high realism"
  },
  "NegativePrompt": [
    "uncanny valley",
    "scary doll",
    "low-quality 3D",
    "harsh lighting",
    "oversaturated colors",
    "blurry focus",
    "flat expression"
  ],
  "ResponseFormat": {
    "Type": "Single image",
    "Orientation": "Portrait",
    "AspectRatio": "2:3"
  }
}
```

## Atmospheric Portrait with Flowers and Warm Lighting

> Portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Use the uploaded image as a reference for the character. Create a sweet, cute, youthful-looking girl with a relaxed, languid posture and expressive emotions.
She is holding a large bouquet of flowers wrapped in {argument name="wrapping material" default="kraft paper"}, She is surrounded by many green plants. The image should feel tactile, immersive, and atmospheric, with a sense of surreal sophistication and subtle motion blur. The girl has soft dark brown hair styled naturally, with an asymmetrical composition, glancing left and right,and her hairstyle should enhance the mood. Her makeup is sweet and natural, facial features delicate and realistic.
Lighting should be soft, warm and a lamp orange bulb behind her creates softly orange, with nuanced shadows, creating a warm light on her hair, head and on her face, comforting atmosphere. Clothing should feel casual and realistic, and her pose should be natural and coordinated, conveying a relaxed, comfortable lifestyle. She wears silver hoop earrings.
```

## Candid Sunset Bedroom Portrait in Bikini

> Fotogerçekçi portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
"image_prompt_data": {
"subject": {
"demographics": "Young caucasian adult woman",
"hair": "Long, ash blonde, loose and voluminous, slightly tousled from being held up, falling over shoulders",
"skin": "fair complexion, porcelain like skin",
"eyes": "light green, direct eye contact with camera, soft expression",
"makeup": "Natural, subtle makeup, slightly glossy lips",
"body_art": "Small dark koi fish tattoo visible on the left hip bone"
},
"apparel": {
"swimwear": "{argument name="swimwear color" default="brown"} ruched bikini set, string top with center tie, matching string bottoms",
"outerwear": "Off-white textured linen button-down shirt, open, sleeves slightly rolled, draped loosely over shoulders and arms"
},
"pose_and_action": {
"body_position": "Kneeling on a white bed, facing forward",
"arms": "Left arm raised with hand resting behind head/neck, right arm extended down onto the bed for support",
"head_tilt": "Slight tilt, looking directly at camera",
"framing": "Medium shot, waist up"
},
"environment": {
"location": "Indoor bedroom with large floor-to-ceiling window",
"background": "{argument name="background sky" default="orange sunset"} sky with scattered clouds, sun positioned to the right, city skyline visible in the distance, warm golden light filling the room",
"foreground_details": "Rumpled white bedding and duvet"
},
"technical_style": {
"ar": "3:4",
"lighting": "Backlit by intense warm sunset light, creating a silhouette effect on the hair and warm highlights on skin and clothing, lens flare from the sun",
"aesthetic": "Candid smartphone photo, raw, unfiltered, warm golden hour glow, natural film grain",
"angle": "Eye-level shot",
"focus": "Sharp focus on subject's face and upper body"
}
}
}
```

## Cozy Bed Mirror Selfie in Loungewear

> Minimal selfie fotoğrafı üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "scene": "Woman taking a mirror selfie while lying in bed.",
  "subject": {
    "character": "Young woman",
    "face": {
      "structure": "Soft features",
      "skin": "Fair, clear",
      "eyes": {
        "shape": "Almond",
        "color": "Dark brown",
        "expression": "Gazing into mirror"
      },
      "mouth": {
        "lips": "Natural, neutral expression"
      },
      "makeup": "Natural/Minimal"
    },
    "hair": {
      "color": "Dark brown",
      "length": "Medium",
      "texture": "Casual, slightly messy",
      "style": "Lying back against pillows",
      "shine": "Natural"
    },
    "held_object": {
      "item": "Smartphone",
      "details": "Used for mirror selfie, case visible"
    }
  },
  "pose": {
    "overall": "Lying down mirror selfie",
    "position": {
      "base": "Lying in bed on back/side",
      "orientation": "Angled towards the mirror"
    },
    "torso": {
      "direction": "Facing upward and slightly right",
      "posture": "Reclined against pillows"
    },
    "arms": {
      "right_arm": "Raised holding phone",
      "left_arm": "Resting down on bed"
    },
    "legs": {
      "position": "Bent, partially covered",
      "visible": "Thighs visible in shorts"
    },
    "head": {
      "turn": "Slightly turned towards mirror",
      "expression": "Calm gaze"
    }
  },
  "outfit": {
    "loungewear": {
      "top": {
        "item": "Tank top",
        "color": "Grey",
        "material": "Ribbed cotton",
        "style": "Scoop neck, sleeveless"
      },
      "bottoms": {
        "type": "Shorts",
        "pattern": "Grey and white paisley/floral",
        "details": "Drawstring waist"
      }
    }
  },
  "body": {
    "type": "Slender",
    "skin": "Fair",
    "cleavage": "Visible due to top cut and pose"
    }
  },
  "environment": {
    "location": "Bedroom",
    "bedding": {
      "material": "Linen",
      "color": "Beige/Natural",
      "items": "Duvet, pillows"
    },
    "fixtures": {
      "window": "Visible on the left with white trim",
      "mirror_frame": "White frame visible around image perimeter"
    },
    "background": {
      "wall": "Plain, neutral color"
    }
  },
  "lighting": {
    "type": "Natural daylight",
    "quality": {
      "intensity": "Soft",
      "direction": "From the left (window)"
    },
    "on_subject": {
      "skin": "Illuminates left side and chest",
      "hair": "Soft highlights"
    }
  },
  "photography": {
    "angle": "Mirror selfie view",
    "framing": "Framed by the mirror itself",
    "focus": "Sharp on subject and phone",
    "style": "Casual, candid",
    "device": "Smartphone captured in reflection"
  },
  "color_palette": {
    "subject": {
      "hair": "Dark brown",
      "skin": "Fair",
      "outfit": "Grey, white"
    },
    "environment": {
      "bedding": "Beige linen",
      "walls": "Light neutral"
    }
  },
  "vibe": {
    "energy": "Relaxed",
    "mood": "Cozy, intimate",
  }
```

## Photorealistic Inverted Yoga Portrait

> Fotogerçekçi portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_type": "photorealistic yoga/gym flexibility portrait",
  "main_composition": "dynamic inverted full-body view of a single young woman performing a controlled handstand or forearm stand variation in a modern dance/yoga studio, body fully extended vertically with legs together and pointed toes, arms straight supporting weight on hands, long hair hanging down toward floor, mirrored walls reflecting pose from multiple angles and also clearly her face, warm indoor lighting with wooden elements",
  "subject": {
    "description": "beautiful young woman in her early 20s, attractive feminine features with light natural makeup, long wavy dark blonde hair cascading downward in inverted pose, fair to tanned smooth skin with athletic toned physique and strong core/arms",
    "clothing": "fitted light {argument name="clothing color" default="teal or mint blue"} long-sleeve crop top with thumb holes and small white logo on sleeve, matching high-waisted seamless leggings with subtle branding ('KEOR' on waistband), white knit ribbed leg warmers scrunched at calves/ankles, white thong-style underwear visible underneath leggings",
    "details": "advanced flexibility pose with straight vertical alignment and pointed toes, visible tattoos including script text on lower back ('never give up' or similar) and small design on upper arm, manicured neutral nails, hair slightly tousled from movement, confident focused expression partially visible upside down"
  },
  "environment": {
    "foreground": "smooth light wooden studio floor with subtle grain and reflections",
    "midground": "woman centered in inverted pose, large floor-to-ceiling mirrors on walls reflecting full body and room",
    "background": "modern dance/yoga studio with exposed red brick upper walls, vertical wooden slat paneling on lower walls, acoustic ceiling panels, clean professional fitness space with no clutter"
  },
  "lighting_and_atmosphere": "warm even indoor studio lighting from overhead sources, soft natural glow with subtle highlights on skin, hair, and glossy leggings fabric, gentle shadows enhancing muscle definition and pose depth, energetic athletic vibe with high contrast between teal outfit and wooden tones, photorealistic detail",
  "technical_quality": "highly detailed, sharp focus on subject with realistic fabric textures (seamless leggings shine, knit leg warmers ribbing), hair movement, skin glow, tattoo ink, and mirror reflections, 8k resolution, professional fitness/yoga photography style with dynamic inverted composition and accurate pose anatomy",
  "negative_prompt_suggestions": "blurry, deformed, extra limbs, unnatural proportions or balance issues, overexposed skin, underexposed shadows, low quality, cartoon, anime, text watermark, extra people, cluttered background, visible face distortion from inversion"
}
```

## Nighttime Sportbike Rider Portrait

> Fotogerçekçi portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
"subject_details": {
      "demographics": "Female motorcyclist.",
      "hair": "Dark hair styled in a single braid visible hanging down from the helmet.",
      "outfit": {
        "headwear": "White full-face motorcycle helmet with black visor and intricate graphic decals.",
        "top": "White long-sleeve cropped racing jersey/rash guard with black and red text logos.",
        "bottom": "Dark grey denim shorts with a black studded belt.",
        "footwear": "White armored motorcycle racing boots with blue accents.",
        "accessories": "Black and white racing gloves."
      }
    },
    "vehicle_details": {
      "type": "Modern Sportbike / Supersport Motorcycle (CFMOTO 450SR style).",
      "color": "Pearl white fairings with black accents and blue details.",
      "features": "Exposed engine casing, blue LED accent light/underglow near the engine, black wheels with blue rim tape."
    },
    "exact_pose_anatomical": {
      "stance": "Leaning/Sitting against the left side of the bike (not straddling).",
      "torso": "Leaning the left hip against the rider's seat/tank junction.",
      "arms": "Crossed confidently over the chest.",
      "head": "Turned 90 degrees to the subject's right (profile view), looking away from the camera towards the front of the bike.",
      "legs": "Left leg planted straight on the ground. Right leg bent at the knee, foot resting on the bike's foot peg.",
      "vibe": "Cool, mysterious, waiting."
    },
    "environment_and_background": {
      "setting": "Urban street or large plaza at night.",
      "background_architecture": "A massive modern stadium or convention center with a curved roof structure illuminated by a grid of white lights.",
      "ground": "Paved stone sidewalk or tarmac.",
      "sky": "Dark, overcast night sky (deep blue/black)."
    },
    "camera_technical_values": {
      "perspective": "Eye-level / Slightly low angle.",
      "focal_length": "28mm (Wide angle to capture the full bike and the large architectural background).",
      "aperture": "f/2.8 (Bright enough for night shooting, moderate depth of field).",
      "shutter_speed": "1/60s.",
      "iso": "ISO 1600 (Nighttime grain/noise).",
      "color_grading": "Cool tones, dominant blues, whites, and greys."
    },
    "lighting_setup": {
      "ambient": "Street lamps visible in the background providing backlighting.",
      "key_light": "Soft, cool-white artificial street light hitting the subject from the front-left.",
      "accents": "Blue glow from the motorcycle engine bay."
```

## Sydney Sweeney Casual Floor Hang Mirror Selfie

> Fotogerçekçi, lüks selfie fotoğrafı üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "meta": {
    "aspect_ratio": "3:4",
    "quality": "ultra_photorealistic, raw, unedited photograph",
    "resolution": "8k",
    "camera": "Smartphone camera (high-end model)",
    "lens": "Wide-angle smartphone lens",
    "style": "Mirror selfie, warm atmosphere, candid moment",
    "composition": "A mirror selfie photograph taken by the woman on the left, capturing two blonde women kneeling and embracing on a wooden floor in a studio setting."
  },
  "scene": {
    "location": "Indoor luxury yoga studio or spa lounge",
    "environment": [
      "Light wood plank flooring",
      "Large wall-to-wall mirror reflecting the subjects and large potted palm plants",
      "Textured beige walls with a warm backlit architectural alcove in the background",
      "Wooden stool and yoga mat visible in the background"
    ],
    "time": "Indeterminate time, warm indoor lighting",
    "atmosphere": "Warm, intimate, friendly, serene, luxurious"
  },
  "lighting": {
    "type": "Soft, warm ambient artificial light",
    "source": "Recessed ceiling lights and prominently from the warm backlit feature in the background",
    "effect": "A soft, golden glow enveloping the scene, creating warm tones on skin and clothing and gentle shadows."
  },
  "subject": {
    "identity": "Two blonde women kneeling together. The woman on the left is a platinum blonde. The woman on the right is actress Sydney Sweeney.",
    "body": {
      "pose": "Both women are kneeling on the floor, barefoot, embracing snugly side-by-side. The platinum blonde woman on the left holds up a black smartphone to take the photo in the mirror, looking at the screen. Sydney Sweeney on the right is smiling broadly, looking towards the mirror, her arms wrapped around the other woman.",
      "physique": "Both women have fit physiques and long wavy blonde hair."
    },
    "outfit": {
      "clothing_left": "A tight-fitting, black, long-sleeved, open-back bodysuit.",
      "clothing_right (Sydney Sweeney)": "A tight-fitting, bright yellow, long-sleeved, open-back bodysuit."
    }
  },
  "realism_focus": {
    "textures": "Fabric texture of the stretch bodysuits (black and yellow), grain of the wooden floor planks, realistic skin texture, individual strands of wavy blonde hair, clear reflections in the large mirror.",
    "imperfections": "Natural folds and creases in the bodysuits from the pose, realistic details of bare feet (soles, toes), slight smudges on the mirror surface."
  }
}
```

## Ultra-Wide Mirror Selfie with Identity Lock and Tan Lines

> Minimal selfie fotoğrafı üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
(Vertical 9:16 smartphone aspect ratio). A raw, high-contrast mirror selfie captured with an iPhone 17 Pro using the 0.5x ultra-wide-angle lens. NO ARTIFICIAL BOKEH. Everything is SHARP and in focus from their eyelashes to the posters on the background wall.
Subject & Identity Locking (CRITICAL):
•Identity 1 ({argument name="identity 1 name" default="Sydney Sweeney"}): Strictly preserve her exact heart-shaped facial structure, hooded blue eyes, and voluminous blonde hair. Focus on a dominant structural bust volume and substantial, thick-toned leg presence.
•Identity 2 ({argument name="identity 2 name" default="Billie Eilish"}): Strictly preserve her unique facial structure, sleepy/heavy-lidded eyes, and dark, sleek hair. Focus on her fit, curvy physique and symmetrical structural volume.
•Bio-Fidelity: Render high-fidelity "TrueLens" skin physics: visible micro-pores, natural "satin-finish" glow, and fine peach fuzz catching the lamp light ONLY along the jawlines.
•The Tan Line Factor: Both women feature sharp, high-contrast aesthetic tan lines across their chests and hips, contrasting golden-tanned skin with pale white skin beneath the bikini lines, exactly like the reference.
•Expression: Both are looking into the mirror with a neutral, confident, and slightly indifferent "bedroom eyes" gaze.
Outfit & Physicality:
•Clothing: Both wear matching minimalist {argument name="bikini color" default="Cream/Sand-colored"} Triangle Bikini Sets.
•Tension: The ultra-thin strings show extreme elastic tension and a vacuum-tight fit, creating realistic physical interaction and "tension lines" where the fabric contours to their fit silhouettes.
•Physics: Realistic skin-to-skin interaction where they stand close together, and skin-to-surface compressionwhere their forms overlap.
Pose & Composition:
•Pose: A classic "fit-check" mirror selfie. Sydney (on the left) and Billie (on the right) are standing side-by-side. They are slightly popping their hips and arching their backs to maximize the high-impact S-curve silhouettes and aggressive hourglass structural tapering at the waist.
•Action: One of them holds a gold-colored iPhone 17 Pro to capture the full-body reflection.
Environment & Social Realism:
•Lighting: Warm, naturalistic indoor lighting from a bedside lamp. The light creates high-contrast highlights on their shoulders and defining shadows that amplify the 3D anatomical depth of their forms.
•Background (SHARP): A detailed, messy "lived-in" bedroom. An unmade bed with grey linens, walls covered in mismatched posters and photos, and a white-framed doorway are all perfectly IN FOCUS. No artificial depth-of-field.
Quality: Raw unedited social-media dump aesthetic, high dynamic range, visible digital grain in the deep shadows, 8k resolution. Single frame.
```

## Authentic Morning Selfie with Christmas Bedding

> Fotogerçekçi selfie fotoğrafı üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "meta": {
    "aspect_ratio": "9:16",
    "quality": "raw_photorealism, 8k",
    "camera": "iPhone 15 Pro Max",
    "lens": "Ultra-wide 13mm (0.5x mode)",
    "style": "no flash selfie, authentic morning vibe, soft daylight, cozy holiday aesthetic",
    "film_grain": "natural ISO 200"
  },

  "scene": {
    "location": "Bedroom",
    "environment": [
      "messy bed with rumpled sheets",
      "Christmas themed bedding: Red flannel duvet with white Nordic patterns (snowflakes)",
      "sunlight streaming onto the bed"
    ],
    "time": "bright early morning",
    "atmosphere": "lazy, intimate, festive but calm"
  },

  "lighting": {
    "type": "Natural Morning Daylight",
    "source": "Large window (side lighting)",
    "flash": "OFF (natural soft shadows only)",
    "highlights": "sunlight catching dust particles in air and blonde hair strands",
    "shadows": "soft, not harsh, defining the collarbones and sheets"
  },

  "camera_perspective": {
    "pov": "Hand-held wide angle selfie (0.5x)",
    "framing": "Upper body and part of legs",
    "angle": "High angle or side-lying",
    "focus": "Sharp on face, foreground arm slightly distorted by wide lens",
    "composition": "Dynamic angle, arm holding phone visible extending from corner"
  },

  "subject": {
    "demographics": {
      "gender": "female",
      "age": "21 years old",
      "ethnicity": "Caucasian",
      "body_type": "slim with soft curves"
    },

    "face": {
      "expression": "Mildly surprised/confused 'just woke up' face (eyes wide, mouth slightly open in a cute 'O')",
      "features": {
        "cheeks": "soft, slightly flushed from sleep",
        "lips": "full, natural, unpainted but rosy",
        "eyes": "bright blue/grey, groggy but cute"
      },
      "skin_texture": "Morning realism: texture of skin without makeup, slight pillow marks or redness"
    },

    "hair": {
      "color": "Blonde with lighter highlights",
      "style": "Messy morning bun or loose tangles",
      "texture": "Sunlit halo effect, messy strands falling over face"
    },

    "body_details": {
      "tattoo": {
        "location": "Inner forearm (visible on the arm holding the phone or resting on sheets)",
        "design": "Delicate fine-line floral or script tattoo",
        "color": "black ink"
      }
    },

    "outfit": {
      "top": {
        "item": "Tight ribbed tank top / camisole",
        "details": "Thin spaghetti straps, slight lace trim on neckline",
        "color": "White or cream",
        "fit": "Fitted to body"
      },
      "bottom": {
        "visibility": "legs partially covered by red Christmas duvet"
      }
    }
  },

  "details": {
    "realism_focus": [
      "Texture of the ribbed cotton tank top",
      "Ink texture of the tattoo on skin",
      "Fuzzy flannel texture of red bedding",
      "No artificial flash reflections on skin, only soft daylight glow"
    ]
  }
}
```

## Nano Banana Pro prompt for sports stadium visualization

> Minimal görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Try it with your favorite sport stadium⤵️
```

## Inspired Prompt from LudovicCreator

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A beautiful, hyper-realistic, cinematic, full-body portrait of a young woman with long, dark, wavy hair, wearing a flowing, sheer white dress, standing on a rocky beach at sunset. The light is golden and dramatic, casting long shadows. The waves are crashing gently behind her. Shot on a 50mm lens, f/1.4, 8K resolution, high detail, film grain.
```

## Extreme Foreshortening Portrait with Feet in Foreground

> Portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "subject_description": {
    "demographics": "Young adult female, tan skin tone, light freckles on face.",
    "hair": "Long, wavy, dark blonde with lighter highlights, center-parted, falling behind shoulders and over right shoulder, slightly messy texture.",
    "face": "Direct gaze, neutral to slight pout expression, lips closed, natural makeup look, soft facial features.",
    "body_type": "Fit build, visibly compressed due to seated posture."
  },
  "attire_and_accessories": {
    "outfit": "Matching navy blue two-piece set (or jumpsuit) with large beige and white floral print.",
    "top": "Spaghetti strap style, fitted at chest.",
    "bottoms": "Loose-fitting pants, fabric bunching heavily around the hips, crotch, and knees due to the crouched pose.",
    "jewelry": "Thin red string bracelet on left wrist.",
    "footwear": "Barefoot."
  },
  "pose_geometry_and_physics": {
    "type": "Seated crouch / Knees-to-chest reclined pose.",
    "perspective_distortion": "Extreme foreshortening. The soles of the feet are the largest visual elements in the frame, positioned in the immediate foreground, obscuring part of the lower legs.",
    "leg_position": "Legs elevated and extended toward the camera lens. Knees bent and splayed slightly outward. Right foot sole fully visible, toes relaxed. Left foot sole fully visible, closer to lens, toes slightly curled.",
    "arm_position": "Arms wrapped around the outside of the shins/knees. Hands clasped or resting near the ankles, pulling the legs slightly toward the body.",
    "torso_state": "Leaning back into the sofa cushions, compressed abdominal area, shoulders slightly rounded forward.",
    "head_position": "Centered, tilted very slightly to the subject's right, chin level."
  },
  "camera_and_perspective": {
    "angle": "Eye-level relative to the feet, looking slightly upward at the face due to leg elevation.",
    "focal_length": "Wide angle (approx 24mm-28mm) creating significant depth distortion between feet (foreground) and head (mid-ground).",
    "framing": "Vertical 3:4 aspect ratio. Feet dominate the bottom right quadrant. Head centered in the upper third.",
    "depth_of_field": "Deep depth of field; face and feet are both relatively sharp, background slightly softer but distinct."
  },
  "lighting_and_atmosphere": {
    "primary_source": "Natural daylight entering from large window on image-right.",
    "secondary_source": "Backlight/screen glow from the television directly behind the subject.",
    "quality": "Soft, diffuse mixed lighting. Shadows are soft and fall to the image-left.",
    "reflections": "Slight sheen on the skin of the face and shins.",
    "contrast": "Moderate contrast, slightly backlit appearance due to the bright TV screen."
  },
  "environment_and_props": {
    "location": "Modern living room apartment.",
    "seating": "Beige/light grey sofa with a large, shaggy grey faux-fur pill
```

## Intimate Golden Hour Romantic Film Still Prompt for Nano Banana Pro

> Fotogerçekçi, sinematik görsel üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "generation_request": {
    "meta_data": {
      "tool": "NanoBanana Pro",
      "task_type": "photoreal_cinematic_romantic_closeup",
      "version": "v1.0_GOLDEN_HOUR_FLOWER_TUCK_INTIMATE_FILM_STILL",
      "priority": "highest"
    },

    "references": {
      "reference_image_1": {
        "source": "UPLOAD_REFERENCE_IMAGE",
        "purpose": "POSE_INTIMACY_LIGHTING_TEXTURE_REFERENCE",
        "strict_lock": true,
        "match_reference_priority": "MAX",
        "preserve_hand_to_face_gesture": true,
        "preserve_distance_and_eye_lines": true,
        "preserve_shallow_dof_and_grain": true,
        "preserve_color_mood": true,
        "no_style_drift": true
      },
      "reference_image_2": {
        "source": "UPLOAD_FACE_REFERENCE (OPTIONAL)",
        "purpose": "FACE_IDENTITY_LOCK_FEMALE",
        "strict_lock": true,
        "face_similarity_priority": "MAX",
        "no_identity_blending": true,
        "no_beautify": true,
        "no_age_shift": true,
        "preserve_skin_texture": true,
        "preserve_facial_proportions": true,
        "preserve_expression": true
      },
      "reference_image_3": {
        "source": "UPLOAD_FACE_REFERENCE (OPTIONAL)",
        "purpose": "FACE_IDENTITY_LOCK_MALE",
        "strict_lock": true,
        "face_similarity_priority": "MAX",
        "no_identity_blending": true,
        "no_age_shift": true,
        "preserve_skin_texture": true,
        "preserve_facial_proportions": true,
        "preserve_expression": true
      }
    },

    "creative_direction": {
      "concept": "An intimate romantic close-up in a lush green meadow: the man gently tucks a pink flower near the woman's hairline while they hold eye contact. Shot like a dreamy 35mm film still with visible grain and soft bokeh.",
      "mood": "tender, nostalgic, sensual but wholesome, poetic",
      "style_keywords": "35mm film grain, soft natural light, close intimacy, organic realism"
    },

    "scene": {
      "location": "wildflower meadow / countryside greenery",
      "background": "soft blurred green foliage and grass, natural bokeh, no buildings",
      "time": "late afternoon / golden hour",
      "weather": "calm, warm, gentle breeze"
    },

    "subjects": {
      "female": {
        "wardrobe": "simple white cotton dress or top with delicate straps/sleeves",
        "hair": "long brunette hair, natural texture, parted and falling softly",
        "expression": "soft gaze, calm, slightly smiling with warmth",
        "pose": "still, leaning slightly toward him, relaxed shoulders"
      },
      "male": {
        "wardrobe": "white sleeveless top / tank, casual",
        "hair": "dark wavy hair, slightly messy, natural",
        "facial_hair": "light stubble or short beard",
        "gesture": "hand gently holding a pink cosmos-like flower at her temple, fingers natural and careful",
        "accessory": "simple wristwatch (subtle, rea"
      }
    }
  }
```

## Woman Interacting with Bengal Tiger in Sanctuary

> Hayvan görseli üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
"Young woman, tanned skin tone, very long dark wavy hair.",
        "apparel": "White long-sleeve blouse tucked into a matching white ruffled mini skirt.",
        "expression": "Smiling warmly, looking down at the tiger with affection.",
        "pose": "Standing next to a wooden platform, leaning slightly over it."
      },
      "animal": {
        "species": "Adult Bengal Tiger.",
        "appearance": "Orange fur with distinct black stripes, massive paws.",
        "pose": "Lying comfortably on a wooden platform (table). Head lowered, eyes partially closed.",
        "action": "Gently licking the palm of the woman's hand."
      },
    "interaction": {
      "contact": "The woman is extending her right hand palm-up under the tiger's chin. The tiger's tongue is extended, making contact with her hand/fingers. Her left hand is resting gently on the tiger's neck/shoulder.",
      "mood": "Trusting, peaceful, gentle."
    },
    "environment": {
      "setting": "Outdoor wildlife sanctuary enclosure / shelter.",
      "structures": "Wooden roof overhead with visible slat beams, wire mesh fencing in the background.",
      "lighting_conditions": "Bright daylight filtering through the roof slats and wire mesh, creating dappled light and shadows.",
      "background_elements": "Rocks and a small waterfall feature visible through the mesh fence on the left."
    },
    "camera_technical_values": {
      "perspective": "Eye-level with the standing subject.",
      "focal_length": "35mm (Standard wide angle, capturing the context of the enclosure).",
      "aperture": "f/4.0 or f/5.6 (Keeps both the woman and the tiger's head in focus, background slightly softened).",
      "shutter_speed": "1/250s (Freezing the motion of the tiger's tongue).",
      "iso": "ISO 200 (Daylight).",
      "framing": "Medium shot, capturing from the waist up of the woman and the full body of the lying tiger."
    },
    "lighting_quality": {
      "type": "Natural Ambient Daylight.",
      "direction": "Overhead/Backlit from the open sides of the shelter.",
      "shadows": "Soft shadows on the subjects' faces, brighter highlights on the wooden platform."
    }
```

## Futuristic Laboratory Text Accuracy Test Prompt

> Sinematik, fütüristik karakter görseli üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A high-resolution cinematic shot of a futuristic laboratory desk. On the desk, there is a glowing holographic screen displaying the word "{argument name="holographic text" default="SYNTHESIZE"}" in uppercase bold sans-serif font. Next to it, a handwritten sticky note reads '{argument name="sticky note text" default="Batch #7: Error 404!"}'. In the background, a neon sign on the wall is shaped like a circle with the Chinese characters "{argument name="neon sign text" default="Core Technology"}" curved along the top edge. The entire scene is reflected on a polished metallic surface where the text appears mirrored but legible.
```

## Hyper-Realistic Ana de Armas Profile Macro Shot

> Fotogerçekçi görsel üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "request_metadata": {
    "version": "2.0",
    "priority_focus": "Hyper-realistic skin textures and identity fidelity",
    "aspect_ratio": "3:4"
  },
  "subject_configuration": {
    "identity": {
      "name": "{argument name="celebrity name" default="Ana de Armas"}",
      "reference_mode": "strict_identity_matching",
      "source_reference": "uploaded_files",
      "preservation_weight": 1.0,
      "angle": "Extreme profile view"
    },
    "facial_attributes": {
      "eyes": {
        "primary_color": "Natural Green",
        "secondary_color": "Hazel",
        "reflection_type": "Realistic catchlights",
        "aesthetic_constraint": "Avoid synthetic gloss or excessive shine"
      },
      "lips": {
        "state": "Parted / Moist",
        "surface_texture": "Soft natural ridges",
        "finish": "Glossy sheen without distortion"
      },
      "hair": {
        "color": "Dark Brunette",
        "state": "Saturated / Wet",
        "styling": "Clumping in natural strands, adhered to temples and neck"
      }
    }
  },
  "environmental_rendering": {
    "moisture_fx": {
      "sweat_layer": "Fine glistening mist across the bridge of nose and forehead",
      "water_droplets": "Micro-droplets scattered on cheekbones and jawline",
      "surface_tension": "Realistic liquid adhesion to skin"
    },
    "lighting_and_color": {
      "lighting_style": "Soft-box diffusion",
      "temperature": "Cool tones",
      "color_palette": ["Steel Blue", "Soft Cyan", "Natural Skin Tones"],
      "background": {
        "description": "Minimalist bokeh",
        "colors": ["Light Grey", "Pure White"],
        "depth_of_field": "Shallow"
      }
    }
  },
  "technical_execution": {
    "rendering_engine": "CGI Photorealistic",
    "focal_length": "85mm macro",
    "texture_detail": "Pore-level resolution",
    "post_processing": "Raw photography style, no airbrushing"
  }
}
```

## Ana de Armas Winter Ski Selfie Prompt for Nano Banana Pro

> Selfie fotoğrafı üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
An extremely detailed, high-resolution smartphone selfie photograph of actress Ana de Armas during a sunny winter ski vacation. She is smiling warmly while looking directly into the camera. Her face shows realistic natural skin texture with visible pores, soft freckles, and rosy cheeks flushed from the cold mountain air. Her distinctive blue-green eyes appear bright, sharp, and reflective in the sunlight. She is wearing a thick, textured oatmeal-colored ribbed knit beanie pulled low over her forehead, with large glossy black ski goggles resting on top of her head. She has on a pristine white quilted puffer jacket featuring a contrasting black fleece-lined high collar and a row of black snap buttons down the front. Her long blonde hair falls naturally in soft waves, framing her face and resting on her shoulders. The background shows a breathtaking alpine landscape beneath a clear blue sky, with sun-lit snow-covered mountain peaks. To the right behind her, a ski lift structure with visible chairs and cables can be seen, along with a pair of white alpine skis planted upright in the snow, displaying a black HEAD logo. Bright high-altitude sunlight creates crisp shadows and highlights the textures of the snow, clothing, and facial features.
```

## Ultra-Realistic Black and White Portrait with Identity Lock

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Ultra-realistic 8K cinematic black-and-white portrait photograph, portrait aspect ratio 1664*2080. An 18-year young handsome man with a slim skinny body, lean physique, narrow shoulders and waist, youthful proportions, captured in a COMPLETELY NEW attitude-heavy pose with a NEW background position. He is standing this time (not seated), slightly off-center in the frame, body angled three-quarters away from the camera, one shoulder closer to lens, head tilted downward with chin tucked, strong swag-filled stance. One hand casually gripping the horse lead near his thigh, the other hand lifted near chest level with relaxed fingers to clearly show, rings. Keep my face exactly the same as in thel uploaded photo - do not change or edit my face. 100% face accuracy. Facial expression is cold, detached, controlled 12.1K dominance; gaze downward and sideways, partially hidden behind dark sunglasses, creating a- mysterious authority vibe. Natural facial structur with light stubble, real skin pores
```

## Close-up Portrait with Persian Cat

> Minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Close-up portrait of a young man {argument name="man's name" default="Noor"} with long  messy, voluminous dark hair, holding a fluffy white Persian cat in front of his face. The cat has bright golden eyes and a soft pink nose, looking confidently into the distance. The background is minimal, with soft indoor lighting and neutral wall tones. The man's intense gaze is partially visible over the cat's head, creating a calm yet intriguing composition. Cozy and natural atmosphere.
```

## Viral Lifestyle Bed Pose Portrait Prompt

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{

  "content_goal": "viral lifestyle / casual bed pose post",

  "image_type": "ultra-photorealistic indoor portrait",
  "visual_style": {
    "aesthetic": "editorial, cozy, intimate, cinematic",
    "vibe": "relaxed, approachable, soft",
    "realism": "high-end, professional realism"
  },
  "composition": {
    "framing": "mid-to-full body",
    "camera_angle": "eye-level or slightly above",
    "subject_position": "seated or reclined on bed",
    "perspective": "natural, mirror-style or direct view"
  },
  "subject": {
    "description": "young adult, casual, relaxed body posture",
    "pose": "legs bent or stretched, hands naturally placed",
    "body_language": "calm, intimate, soft",
    "expression": "gentle, contemplative, approachable",
    "gaze": "toward camera or slightly aside"
  },
  "facial_details": {
    "emotion": "soft, natural, serene",
    "micro_details": "realistic skin texture, subtle highlights"
  },
  "wardrobe": {
    "clothing": "soft lounge wear or sleepwear",
    "textures": "cotton, linen, or semi-sheer fabric",
    "color_tones": "neutral, pastel, or soft whites"
  },
  "environment": {
    "location": "bright bedroom with minimal decor",
    "background": "white or soft-colored bedding, subtle floral or potted plants",
    "atmosphere": "cozy, airy, intimate"
  },
  "lighting": {
    "type": "soft natural daylight",
    "quality": "diffused, gentle, flattering",
    "direction": "side or front from window",
    "shadow_style": "minimal, soft shadows to enhance contours"
  },
  "color_palette": {
    "primary_colors": ["soft whites", "creams", "light neutrals"],
    "mood": "warm, calm, intimate"
  },
  "camera_details": {
    "camera_type": "smartphone or DSLR simulation",
    "lens": "wide-angle (24–28mm)",
    "focus": "sharp on subject with natural depth",
    "depth_of_field": "soft background blur",
    "realism": "ultra-photorealistic"
  },
  "quality_control": {
    "skin_realism": "natural texture, subtle highlights",
    "fabric_realism": "soft, realistic drape and folds",
    "ai_artifacts": "none",
    "professional_finish": "editorial-grade"
  },
  "overall_mood": "cozy, intimate, soft, serene",
  "intended_use": {
    "primary": "viral lifestyle or bedroom content post on X",
    "secondary": "personal branding, editorial photography reference"
  }
}
```

## Playful Beach Selfie of Josephine Langford

> Fotogerçekçi selfie fotoğrafı üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_prompt": {
    "subject": {
      "description": "Young woman , Fair skin tone, long straight light brown hair with some strands blowing in the wind.",
      "pose": "Selfie angle, slightly tilted head, sticking tongue out playfully, looking off-camera to the side.",
      "visible_body": "Shoulders, chest, and partial upper torso visible."
    },
    "attire": {
      "top": "{argument name="bikini color" default="Black"} bikini top with lace trim detailing on the edges and thin straps.",
      "jewelry": [
        "Gold layered necklace.",
        "Gold cross pendant with small embedded crystals.",
        "Gold 'CD' logo charms integrated into the chain (Dior style)."
      ]
    },
    "environment": {
      "location": "Beach setting.",
      "background": {
        "ocean": "Choppy ocean waves with white foam, blue-grey water.",
        "sky": "Overcast sky with bright patches, white and grey clouds.",
        "distant_details": "Silhouette of a distant pier or structure and small figures in the water."
      }
    },
    "lighting_and_atmosphere": {
      "type": "Natural daylight, slightly backlit causing soft shadows on the face.",
      "mood": "Playful, casual, summer vibe, beach day.",
      "color_palette": "Natural tones, cool ocean blues, warm skin tones, bright sky."
    },
    "technical_specs": {
      "quality": "4k, HD, Ultra-realistic, high resolution.",
      "style": "Photorealistic selfie, candid shot.",
      "focus": "Sharp focus on the face, slightly softer background depth of field."
    }
  }
}
```

## Ancient Zombie (Kyonsi) in a Bamboo Forest

> Manzara üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Ancient sealed yokai...🌙
Don't get lost in the bamboo forest 🎋
```

## Photorealistic Spanish Beauty Portrait in Urban Tropical Setting

> Fotogerçekçi, retro portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_configuration": {
    "aspect_ratio": "9:16",
    "quality_settings": {
      "resolution": "4k",
      "definition": "Ultra HD",
      "style": "Photorealistic",
      "lighting": "Natural daylight, soft shadows",
      "camera_focus": "Sharp focus on subject, shallow depth of field"
    }
  },
  "subject": {
    "description": "Young Woman  standing outdoors",
    "appearance": {
      "hair": "Shoulder-length wavy auburn/brown hair, styled in a half-up look with two small pigtails/buns on top",
      "skin": "Light skin tone, natural makeup",
      "expression": "Calm, neutral expression, direct eye contact",
      "pose": "Standing comfortably, one arm relaxed, one hand near skirt"
    }
  },
  "attire": {
    "top": "Red off-the-shoulder crop top with puffy short sleeves and sweetheart neckline",
    "bottom": "Blue denim-like tiered maxi skirt with ruffles",
    "accessories": [
      "Large beige macramé/crochet tote bag on right shoulder",
      "Large floral dangle earrings",
      "Delicate silver necklace",
      "Gold chain bracelet on left wrist"
    ]
  },
  "environment": {
    "setting": "Urban tropical street scene",
    "background_elements": [
      "White building facade with black barred windows",
      "Large tropical palm fronds and green foliage",
      "Street sign reading 'NO PARKING' / 'NO ESTACIONAR' with 'San Juan' logo"
    ],
    "props": [
      "Dark green vintage Toyota sedan parked on the side",
      "Tabby cat sitting on the trunk of the car"
    ]
  },
  "technical_modifiers": [
    "4k",
    "8k",
    "HDR",
    "highly detailed",
    "cinematic photography",
    "vibrant colors",
    "lifestyle portrait",
    "masterpiece"
  ]
}
```

## Hogwarts-Style Photoshoot Portrait

> Portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
USE UPLOADED PHOTO AS REFERENCE.HOGWARTS-STYLEPHOTOSHOOT. THE GIRL IS POSING, IN A BLACK ROBE, THE UNDERSIDE OF THE ROBE IS RED, A WHITE COLLAR AND A TIED TIE OF GRYFFINDOR COLOR ARE VISIBLE. HER HAIR IS LOOSE, A DILAPIDATED, OLD BOOK IS PRESSED TO HER BODY IN HER HANDS. HE HOLDS A MAGIC WAND IN ONE HAND. A WHITE OWL SITS ON THE SHOULDER, THE BACKGROUND IS AN OLD STONE WALL, THE BACKGROUND IS SLAY. THEMATIC PHOTO SESSION. DETAILING, HIGH QUALITY.PORTRAIT.
```

## Gothic Elegance Fine-Art Editorial Portrait

> Sinematik, minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "Objective": "Create a cinematic fine-art portrait with gothic elegance and high-fashion editorial refinement",
  "PersonaDetails": {
    "Subject": {
      "Type": "Young woman",
      "Skin": {
        "Tone": "Pale",
        "Details": "Subtle freckles, natural skin texture preserved"
      },
      "Eyes": "Deep grey-green eyes with an emotionless, haunting gaze",
      "Hair": {
        "Style": "Long dark hair",
        "Movement": "Softly windswept across the face with natural texture"
      },
      "Expression": "Calm, detached, mysterious"
    }
  },
  "Wardrobe": {
    "Dress": {
      "Type": "Elegant black high-neck dress",
      "Details": "Sculpted black roses adorning the chest",
      "Style": "High-fashion, gothic couture"
    }
  },
  "SceneDescription": {
    "Environment": "Minimalist studio setting",
    "Background": {
      "Color": "Charcoal grey",
      "Mood": "Dark, understated, atmospheric"
    }
  },
  "Composition": {
    "Framing": "Mid-length to close-up portrait",
    "Balance": "Centered, poised, editorial composition",
    "DepthOfField": "Shallow depth of field isolating the subject"
  },
  "LightingAndMood": {
    "LightingStyle": "Soft directional studio lighting",
    "ShadowQuality": "Gentle, sculpting shadows",
    "Contrast": "Controlled, cinematic contrast",
    "Mood": "Moody, refined, haunting"
  },
  "ArtDirection": {
    "Style": "High-fashion editorial photography",
    "Aesthetic": "Gothic elegance, dark romanticism",
    "ColorPalette": "Muted monochrome tones (black, charcoal, soft greys)",
    "TextureEmphasis": [
      "Natural skin texture",
      "Fabric structure",
      "Sculpted floral elements"
    ]
  },
  "PhotographyStyle": {
    "Genre": "Fine-art studio portrait photography",
    "RealismLevel": "Ultra-realistic",
    "DetailLevel": "8K-quality detail with cinematic softness"
  },
  "Mood": {
    "Tone": "Cold, mysterious, emotionally distant",
    "EmotionalImpact": "Haunting stillness and quiet power"
  },
  "NegativePrompt": [
    "bright colors",
    "romantic smile",
    "glamour makeup",
    "busy background",
    "plastic skin",
    "cartoon",
    "anime",
    "low contrast"
  ],
  "ResponseFormat": {
    "Type": "Single image",
    "Orientation": "Portrait",
    "AspectRatio": "2:3"
  }
}
```

## Ultra-Photoreal Candid Street Romance Film Still

> Fotogerçekçi, sinematik şehir ve sokak sahnesi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "generation_request": {
    "meta_data": {
      "tool": "NanoBanana Pro",
      "task_type": "photoreal_candid_street_romance",
      "version": "v1.0_ISTANBUL_UNIVERSITY_FIRST_MEET_LOVE_EN",
      "priority": "highest"
    },

    "output_settings": {
      "aspect_ratio": "4:5",
      "orientation": "portrait",
      "resolution_target": "ultra_high_res",
      "render_style": "ultra_photoreal_candid_street_film_still",
      "sharpness": "crisp_but_natural",
      "film_grain": "subtle_35mm",
      "color_grade": "true_to_life_natural",
      "dynamic_range": "natural_not_hdr",
      "skin_rendering": "real_texture_no_retouch"
    },

    "global_rules": {
      "camera_language": "35mm lens equivalent, eye-level, imperfect framing, candid documentary feel, focus on eyes when people are present",
      "lighting_language": "motivated natural light only (overcast daylight or soft morning sun), deep but detailed shadows",
      "authenticity_markers": "no studio look, no HDR, no AI glow, natural colors, real street atmosphere"
    },

    "creative_prompt": {
      "scene_summary": "A quiet love story begins in {argument name="city" default="Istanbul"}. Two university students meet for the first time at the main gate of {argument name="university name" default="Istanbul University"}. A candid, unposed moment — as if caught accidentally by a street photographer.",

      "subjects": {
        "count": 2,
        "description": "a young man and woman in their early 20s, university students, ordinary and real, not model-like",
        "expression": "subtle curiosity, shy eye contact, a small uncertain smile — restrained, natural",
        "skin_and_face": "natural skin texture, no beauty retouch, slight under-eye shadows, real imperfections"
      },

      "wardrobe_and_style": {
        "makeup": "very minimal, natural makeup only",
        "clothing": "simple everyday student clothing in neutral tones (beige, grey, navy, soft brown), slightly wrinkled fabric",
        "accessories": "backpacks or tote bags, books held naturally in arms — no logos"
      },

      "micro_action": "they pause briefly while passing each other; their eyes meet; one adjusts the books in their arms; a half-smile forms before words",

      "environment_details": {
        "location": "Istanbul University main entrance gate",
        "background": "historic stone gate, worn pavement, passing students softly out of focus, trees and campus walls",
        "street_elements": "subtle movement of people in the background, light breeze, everyday campus life"
      },

      "lighting": "soft natural daylight, slightly diffused, no dramatic contrast, realistic skin tones",

      "composition": "eye-level medium shot, slightly off-center framing, faces clearly visible and sharp, background gently receding, no symmetry",

      "mood": "quiet, human, intimate, observational — love as a small moment, not a performance"
    },

    "negative_prompt": [
      "studio lighting",
      "beauty retouch",
      "
```

## Chiaroscuro Portrait with Identity Swap

> Sinematik, minimal portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{   "meta": {     "image_dna": {       "type": "Photo",       "orientation_lock": "LOCKED: Orientation preserved 9:16",       "sensor_emulation": "Sony Alpha / 35mm Film Grain Emulation"     }   },   "spatial_orientation_engine": {     "subject_facing_direction": "CRITICAL: Head turned to LEFT (Viewer's Left) and Tilted UP",     "body_rotation": "Torso angled slightly to Viewer's Right, Left Shoulder forward",     "camera_position_relative": "Camera is at eye-level relative to torso, slightly below eye-level relative to face tilt"   },   "camera_optics_and_geometry": {     "lens_profile": {       "focal_length": "85mm (Portrait Telephoto)",       "aperture": "f/2.8 (Shallow Depth of Field, focus on eyes/lips)",       "lens_character": "Cinematic Softness with High Micro-Contrast"     },     "optical_flaws": [       "Film Grain (ISO 800)",       "Soft Focus Falloff on Shoulder",       "Slight Bloom on Highlights"     ]   },   "environment_and_physics": {     "lighting_engine": {       "primary_source": "Hard Spotlight / Slit Light from Top-Left (10 o'clock high)",       "radiosity_color_bleed": "Warm skin tones reflecting onto inner collar of garment",       "shadow_structure": "Chiaroscuro: Deep, crushed blacks on the right side of the face/background",       "volumetrics": "Clean air, minimal atmospheric haze"     },     "surface_physics": {       "weather_impact": "None (Studio Environment)",       "material_response": "High specular reflectivity on skin (shoulder/nose/cheeks) indicating moisture/oil"     }   },   "scene_text_ocr": {     "detected": false,     "content": []   },   "objects_and_actors": [     {       "id": "MAIN_SUBJECT",       "role": "Identity Swap Target",       "pose_engineering": {         "skeletal_rig": "Cervical spine extended and rotated left. Left shoulder elevated. Chin lifted.",         "gaze_vector": "Eyes looking Up and to the Left (following the light source).",         "interaction_physics": "Garment draped loosely, gravity pulling fabric down off shoulders."       },       "physiological_state": {         "body_temp_visuals": "Radiant warmth, slight flush on cheeks.",         "skin_light_interaction": "Strong specular highlights on the shoulder and bridge of nose. Subsurface scattering visible on illuminated skin boundaries."       },       "clothing_simulation": {         "garment_stack": "{argument name="garment type" default="Camel/Brown Terry Cloth Robe"} or Textured Knit Cardigan",         "fabric_mechanics": "Heavy fabric weight, low tension, slipping off shoulders to reveal décolletage.",         "texture_and_wear": "High-friction terry loop texture, soft uneven surface."       },       "identity_placeholders": {         "skin_tone": "[[USE_REFERENCE_SKIN]]",         "face_structure": "[[USE_REFERENCE_FACE]]",         "hair_style": "[[USE_REFERENCE_HAIR]]"       }     }   ],   "off_screen_context": {     "reflections": "Catchlights in upper iris from the directional light source",     "implied_e
```

## Traditional Attire Portrait with Strict Face Preservation Prompt

> Portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Create an image of my face exactly as in the attached file, 100% without any changes. A high-resolution 8k image selfie, high angle of a beautiful young woman with her hair styled in a large, loose braid cascading over one shoulder to the front, adorned with a cream-colored ribbon. Her hair appears healthy, dark brown, and waist-length, with a few strands of hair blowing across her face and some small wisps fluttering in the wind.

Facial features: Large, almond-shaped light brown eyes with long, naturally curled eyelashes. She has a dewy makeup style with soft pink blush on her cheeks and the tip of her nose. Her lips are coated with a gradient pink lip gloss, giving a full and moisturized look. Her skin is radiant and dewy, with light reflecting off her face and body, creating a luminous effect.
She has an ideal hourglass figure and full bust.

Pose: She is standing, a traditional black bag hanging from her belt, with a sweet smile and looking at the camera as if taking a selfie herself.

Clothing: She is wearing traditionally inspired clothing: a cream-colored dress with a delicate texture, paired with a black embroidered vest adorned with floral metal embellishments, and a wide gold belt with circular details. She is also wearing gold jewelry, including a necklace and earrings that softly reflect the sunlight.

Atmosphere: Natural outdoor environment
Stone pathway in the foreground
Green grass and trees in the background
Open sky with soft clouds
Realistic environment with clear depth and detail
No artificial blur or bokeh.

Color palette: Warm neutral colors, soft greens, gold accents
Tone: Natural and warm sunlight
Contrast: Balanced, realistic
Highlights: Soft sunlight lighting on the face, especially the eyes and jewelry from front.
Mood: Elegant, serene, natural
Image size 2:3, camera angle: Full body shot, high angle.
Do not alter her face from the image 100%.
```

## High-Fashion Editorial of Woman on Grand Staircase

> Fotogerçekçi, sinematik moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_details": {
    "subject": {
      "description": "elegant young woman descending a grand staircase",
      "appearance": "long wavy brunette hair falling over shoulders, looking down with a soft and graceful expression, fair skin tone",
      "pose": "walking down steps, one hand extending back to hold the railing, dynamic but poised body language"
    },
    "attire": {
      "outfit": "strapless midnight navy blue or black couture gown, sweetheart neckline, textured fabric, high-low hemline design with short front revealing legs and long flowing back train",
      "accessories": "minimal jewelry, strappy black high heel sandals"
    },
    "environment": {
      "setting": "luxurious interior with white horizontal wood paneling walls",
      "architecture": "white staircase with intricate ornate gold metal railing",
      "decor": "railing decorated with festive lush greenery garland and clusters of bright red berries"
    },
    "technical_specs": {
      "style": "ultra realistic, high fashion editorial photography, cinematic",
      "lighting": "soft warm ambient lighting, professional studio illumination, soft shadows",
      "quality": "8k resolution, incredibly detailed, sharp focus, masterpiece",
      "aspect_ratio": "9:16",
      "format": "vertical long shot"
    }
  }
}
```

## Candid Beach Lifestyle Photo

> Fotogerçekçi, minimal sahil sahnesi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt": "A candid lifestyle beach photograph of a young woman sitting on a sandy beach, smiling and laughing while holding a glass bottle of water. She wears a minimal {argument name="bikini color" default="sage-green"} bikini with tie straps, her long wavy blonde hair sunlit and slightly tousled by the ocean breeze. She sits relaxed on a bright {argument name="towel color" default="yellow"} beach towel, turned slightly over her shoulder toward the camera. The background shows a sunny coastline with turquoise water, soft waves, distant beachgoers, and hillside buildings under a clear blue sky. The mood is carefree, warm, and authentic, capturing a spontaneous summer moment.",
  "style": [
    "lifestyle photography",
    "natural beach aesthetic",
    "candid portrait",
    "summer vibe"
  ],
  "lighting": [
    "natural sunlight",
    "soft midday light",
    "warm tones"
  ],
  "camera": {
    "shot_type": "three-quarter body candid",
    "angle": "slightly behind and to the side",
    "lens": "35mm",
    "depth_of_field": "moderate",
    "focus": "sharp subject with softly blurred background"
  },
  "environment": {
    "location": "sandy beach",
    "background_elements": [
      "ocean waves",
      "blue sky",
      "coastal buildings",
      "people relaxing on the beach"
    ],
    "atmosphere": "bright, relaxed, summery"
  },
  "quality": [
    "high resolution",
    "photorealistic",
    "natural skin tones",
    "fine detail"
  ],
  "mood": [
    "carefree",
    "joyful",
    "relaxed",
    "sunny"
  ]
}
```

## 90s Nostalgic Flash Photo Prompt for Nano Banana Pro

> Minimal, retro fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_generation_prompt": {
    "subject": {
      "description": "A stylish young woman with long, wavy vibrant ginger-auburn hair and straight-across full bangs.",
      "features": "Pale skin with subtle freckles, wearing bright red lipstick, nonchalant and moody facial expression, looking slightly downward.",
      "pose": "Sitting inside a white porcelain bathtub, knees tucked towards the chest, relaxed but edgy 90s-inspired posture.",
      "clothing": [
        "Light blue or mint green sleeveless tank top",
        "Chunky white knit socks with unique black and red graphic patterns (flame and heart motifs)"
      ],
      "accessory": "An unlit cigarette held casually in her mouth."
    },
    "environment": {
      "setting": "A vintage or retro-style bathroom from the 1990s.",
      "background_details": [
        "Light blue square ceramic wall tiles",
        "Industrial metal soap or tissue dispenser on the wall",
        "Edge of the white bathtub visible",
        "Minimalist items on the tub edge: a green lighter, a pack of red cigarettes, and a small black cosmetic bottle."
      ]
    },
    "technical_style": {
      "photography_type": "35mm film photography, nostalgic aesthetic",
      "lighting": "Hard flash photography, slightly overexposed, creating sharp shadows and high contrast.",
      "texture": "Visible film grain, raw and authentic analog texture, lo-fi aesthetic.",
      "color_palette": "Dominant cool blue tones from the tiles and top, contrasted with warm red from the hair and lipstick."
    },
    "composition": {
      "aspect_ratio": "9:16",
      "shot_type": "Medium shot, eye-level angle",
      "framing": "Vertical portrait orientation"
    },
    "negative_prompt": "modern bathroom, digital look, high gloss, smooth skin, 3d render, cartoon, deformed hands, bright studio lighting, extra fingers, blurry, low resolution"
  }
```

## Photorealistic Nightclub Selfie of Ana de Armas and Gemma Atkinson

> Fotogerçekçi, lüks selfie fotoğrafı üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_type": "photorealistic nightclub portrait",
  "main_composition": "close-up frontal selfie-style shot of two young women posing together in a luxurious festive bar or nightclub during holiday season, sitting close on a plush seat or booth, playful intimate expressions with one making a duck-face pout and the other smiling subtly, warm red ambient lighting with Christmas decorations overhead and blurred patrons in background, glamorous party vibe",
  "subject_1_left": {
    "description": "beautiful young Ana de Armas in her early 20s, attractive feminine features with glamorous makeup (defined eyeliner, long lashes, contoured cheeks, glossy nude lips), long straight jet-black hair falling past shoulders, fair to medium smooth skin with healthy glow, curvy athletic figure",
    "clothing": "elegant white satin halter-neck mini dress with deep plunging V-neckline, long sleeves with draped fabric, feather or fur trim at short hem, fitted revealing style",
    "details": "playful duck-face pout looking at camera, relaxed seated pose with legs visible, subtle manicured nails, confident teasing expression"
  },
  "subject_2_right": {
    "description": "beautiful young Gemma Atkinson in her early 20s, attractive feminine features with glamorous makeup (defined brows, long lashes, subtle contour, neutral lips), long wavy dark brown hair cascading over shoulders, fair to tanned smooth skin with healthy glow, curvy hourglass figure",
    "clothing": "sparkling deep {argument name="dress color" default="red"} sequin or crystal-beaded halter mini dress with thin straps and square neckline, fitted bodycon style ending mid-thigh, white fluffy fur stole or coat draped over shoulders and arm",
    "details": "subtle soft smile looking slightly to the side, one arm raised resting behind head or on seat, legs crossed elegantly, long dangling crystal earrings visible"
  },
  "environment": {
    "foreground": "plush light-colored seat or booth with white fur accents, women's legs and dresses in sharp focus",
    "midground": "two women centered close together",
    "background": "dimly lit upscale bar or nightclub with warm red neon lighting, festive Christmas decorations including hanging red ornaments, garlands, icicle lights, and greenery overhead, blurred bar counter with bottles and patrons in background, partial signage visible (possibly 'OMA' or similar)"
  },
  "lighting_and_atmosphere": "warm dim ambient red and pink neon lighting with overhead spotlights creating intimate glow, subtle highlights on skin, sequins, and satin fabric with sparkling reflections, festive holiday party vibe with high contrast between dark background and bright decorations, luxurious sensual nightlife aesthetic, photorealistic detail",
  "technical_quality": "highly detailed, sharp focus on faces, fabric textures (sequins sparkle, satin sheen, fur fluff), hair strands, and jewelry reflections, 8k resolution, realistic skin g
```

## Black and White Futuristic House from Airplane Window

> Fütüristik manzara üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
a window looking out an airplane and you can see a 4k image of a futuistic, very modern house on top of a mountain with snow, nothing is surrounding the house expect clouds, and snow the angle in which the photo is taken is. slightly from above, the picture is black and white and looks like it was shot on camera, the photo is taken straight out of the window not from the side.
```

## Edit Prompt: Woman in Bavarian Dirndl (Strict Background Preservation)

> Fotogerçekçi, lüks kadın figürlü görsel üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "task_configuration": {
    "type": "EDIT",
    "edit_scope": "foreground_subject_only",
    "background_handling": "STRICT_PRESERVATION_LOCK",
    "render_engine": "photorealistic_amateur"
  },
  "subject_definition": {
    "identity": "Woman",
    "pose": {
      "posture": "standing straight, slight contrapposto",
      "legs": "one knee slightly bent",
      "arms": "relaxed naturally at sides",
      "head_orientation": "facing camera"
    },
    "expression": {
      "mood": "calm, confident, warm",
      "mouth": "relaxed",
      "eyes": "direct engagement"
    },
    "attire": {
      "outfit_name": "Premium Bavarian Dirndl",
      "bodice": {
        "color": "navy-blue",
        "material": "structured fabric",
        "ornamentation": "silver lace details",
        "construction": "visible seams, fitted"
      },
      "blouse": {
        "color": "white",
        "style": "puff-sleeve",
        "material": "cotton"
      },
      "apron": {
        "color": "soft light-blue",
        "material": "smooth matte fabric",
        "closure": "satin bow tied at waist"
      }
    }
  },
  "environment_definition": {
    "context": "indoor creator setup",
    "background_rule": "maintain exact reference background pixels",
    "modification_permission": "NONE for background"
  },
  "composition_and_layout": {
    "camera_sensor": "smartphone_or_basic_digital",
    "framing": "full_body_vertical",
    "perspective": "eye_level",
    "aesthetic": "casual_snapshot"
  },
  "lighting_and_optics": {
    "source": "indoor_daylight_window",
    "quality": "diffused, soft, warm",
    "shadows": "soft_natural_falloff",
    "intensity": "moderate_amateur_level"
  },
  "material_and_texture": {
    "fabric_surface": "smooth, matte, premium",
    "prohibited_textures": [
      "fuzzy",
      "terry_towel",
      "high_gloss",
      "metallic_sheen",
      "synthetic_plastic_look"
    ],
    "skin_texture": "natural, unretouched_feeling"
  },
  "constraints_and_prohibitions": {
    "visual_style_bans": [
      "studio_lighting",
      "cinematic_grading",
      "AI_stylization",
      "fisheye_distortion",
      "ghosting",
      "fake_bokeh_blur"
    ],
    "content_bans": [
      "outdoor_scenery",
      "fantasy_elements"
    ]
  }
}
```

## Cinematic Portrait of Indian Astronaut in ISRO Spacesuit

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Create an ultra-realistic 8K cinematic portrait of an astronaut inside an Indian spacecraft, looking out of the circular window at the Earth below, with the Indian subcontinent clearly visible. wearing a modern white and saffron ISRO spacesuit with the Indian flag emblem on the shoulder.
Expression is one of awe and quiet pride. The soft blue light from the Earth illuminates the face, while the complex buttons and screens of the cockpit glow faintly in the background. The mood is patriotic, futuristic, and deeply inspiring.Keep face and features exactly the same.
```

## Athletic Portrait in Public Restroom Stall

> Portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "subject": {
    "gender": "female",
    "skin_tone": "fair with warm undertones",
    "hair": {
      "color": "dirty blonde / light brown with visible roots",
      "style": "high ponytail",
      "texture": "straight with slight flyaways",
      "accessory": "wide, pale cream or white fabric headband"
    },
    "facial_features": {
      "eyes": {
        "color": "dark brown",
        "makeup": "heavy black winged eyeliner, defined lashes, groomed arched eyebrows",
        "gaze": "direct eye contact with the viewer, looking back over the left shoulder"
      },
      "nose": "straight bridge, button tip",
      "lips": {
        "color": "natural mauve/pink matte lipstick",
        "shape": "full, cupid's bow defined",
        "expression": "slightly parted, serious/sultry"
      },
      "cheeks": "smooth complexion with contouring on cheekbones",
      "ears": "visible left ear with small gold hoop earrings (lobe and cartilage)"
    },
    "hand_gesture": {
      "right_hand": {
        "action": "holding index finger vertically against lips in a 'shush' or 'quiet' gesture",
        "nails": "long, pointed almond shape, dark brown or black polish",
        "tattoo": "faint line-art tattoo visible on the inner forearm"
      },
      "left_hand": {
        "action": "palm resting flat against the tiled wall to the right",
        "nails": "matching dark polish"
      }
    },
    "apparel": {
      "top": "light sage green sports bra, thin straps, ribbed texture",
      "bottom": "darker forest green athletic shorts, tight fit, high-waisted",
      "accessories": "white wireless earbud in the left ear"
    },
    "pose": "standing, body turned away from the camera showing the back, head turned sharply to the left to face the camera"
  },
  "environment": {
    "location": "public restroom or locker room stall",
    "walls": {
      "right_side": "beige ceramic tiles with a horizontal brown accent stripe",
      "left_side": "dark gray or metallic stall partition door"
    },
    "details": {
      "signage": "partially visible white sign on the left door with red border and black text ('I'VE NEVER...', 'A GAME', 'I JUST RAN OUT', 'OF TIME')",
      "hardware": "silver metal stall latch/lock mechanism visible on the door frame",
      "ceiling": "drop ceiling tiles visible at the very top"
    }
  },
  "technical_details": {
    "aspect_ratio": "9:16 (vertical portrait)",
    "lighting": "overhead fluorescent indoor lighting, creating soft shadows and highlights on the skin and hair",
    "shot_angle": "eye-level, taken from behind the subject"
  }
}
```

## Ultra-Realistic Dual Celebrity Portrait in Couture Gowns

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "parameters": {
    "prompt": "High resolution, 8k, masterpiece, best quality, ultra-realistic, full body vertical shot, Ana de Armas and Sydney Sweeney standing side by side laughing joyfully, heads touching, embracing, Ana de Armas wearing a strapless sparkling silver-blue corset gown with tiered ruffles and a high thigh slit, Sydney Sweeney wearing a strapless sparkling rose gold corset gown with tiered ruffles and a high thigh slit, highly detailed sparkling fabric texture, silver high heels, luxury outdoor cafe patio background, glass windows, potted plants, sunlight, cinematic lighting, depth of field, fashion photography",
    "negative_prompt": "deformed, bad anatomy, disfigured, poorly drawn face, mutation, mutated, extra limb, ugly, disgusting, poorly drawn hands, missing limb, floating limbs, disconnected limbs, malformed hands, blurry, mutated hands, fingers, bad quality, grainy, low resolution, watermark, text, signature, crop, painting, drawing, illustration",
    "steps": 30,
    "cfg_scale": 7.0,
    "sampler_name": "DPM++ 2M Karras",
    "width": 1024,
    "height": 1820,
    "seed": -1,
    "model_suggestion": "SDXL or Juggernaut XL"
  }
}
```

## Playful Celebrity Selfie Prompt for Nano Banana Pro

> Fotogerçekçi selfie fotoğrafı üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_prompt": {
    "subject": {
      "description": "Young woman , Fair skin tone, long straight light blonde hair with some strands blowing in the wind, dua lipa in bikini very near behind her smiling. ",
      "pose": "Selfie angle, slightly tilted head, sticking tongue out playfully, looking the camera.",
      "visible_body": "Shoulders, chest, and partial upper torso visible."
    },
    "attire": {
      "top": "White and yellow bikini top with lace trim detailing on the edges and thin straps.",
      "jewelry": [
        "Gold layered necklace.",
        "Gold cross pendant with small embedded ruby crystals.",
        "Gold 'KEOR' logo charms integrated into the chain (Louis Vuitton style)."
      ]
    },
    "environment": {
      "location": "Maldive beach setting.",
      "background": {
        "ocean": "Choppy ocean waves with white foam, water houses, blue-grey water.",
        "sky": "Overcast sky with bright patches, sunset colored clouds.",
        "close_details": "A beautiful dua lipa in tiny red bikini in the water just behind her."
      }
    },
    "lighting_and_atmosphere": {
      "type": "Natural daylight, slightly backlit causing soft shadows on the face.",
      "mood": "Playful, casual, summer vibe, beach day.",
      "color_palette": "Natural tones, cool ocean blues, warm skin tones, sunset sky."
    },
    "technical_specs": {
      "quality": "4k, HD, Ultra-realistic, high resolution.",
      "style": "Photorealistic selfie, candid shot.",
      "focus": "Sharp focus on the face, slightly softer background depth of field."
    }
  }
```

## Minimalist Black and White Portrait Photography

> Minimal portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Black and white portrait photography style, using a close-up of the uploaded person, presenting a half-profile pose, with naturally messy hair details; using strong chiaroscuro lighting, facing left, highlighting facial contours and skin texture, with a pure dark background; the subject wears simple black solid-color crew-neck clothing, the overall texture is delicate, the atmosphere is quiet and introverted, emphasizing emotional depth and film-level light and shadow layers.
```

## Red Carpet Fashion Photography Portrait

> Fotogerçekçi, minimal moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_prompt_structure": {
    "subject": {
      "demographics": " female celebrity 
      "hair": "Shoulder-length textured bob, dark blonde roots fading to honey blonde waves, tousled style",
      "face": "Symmetrical features, blue eyes with winged eyeliner, groomed brows, fair skin with visible texture and pores, nude glossy lips, soft rosy blush",
      "pose": "Standing front-facing, head slightly turned to the left, direct eye contact, arms relaxed by sides",
      "expression": "Poised, confident, soft glare, elegant"
    },
    "fashion": {
      "garment": "Pale ice-blue custom satin gown",
      "design_details": [
        "Deep cowl neckline with crystal-embellished trim",
        "Thin spaghetti straps",
        "Off-the-shoulder crystal-encrusted arm bands/cuffs",
        "Fitted bodice",
        "High-sheen silk satin fabric",
        "Draped silhouette"
      ],
      "jewelry": [
        "Delicate diamond tennis necklace",
        "Large diamond stud earrings"
      ]
    },
    "environment": {
      "location": "Red carpet event, step-and-repeat media wall",
      "background": "Dark navy or black press wall with white repeated logos (partially visible text like 'glaad'), shallow depth of field (bokeh) to isolate subject"
    },
    "lighting": {
      "type": "Professional event flash photography",
      "qualities": "Bright frontal lighting, high contrast, specular highlights on the satin fabric and crystals, distinct catchlights in eyes, minimal shadows"
    },
    "technical_specifications": {
      "camera_gear": "Sony A7R V with 85mm f/1.4 GM lens",
      "settings": "f/2.8 aperture, ISO 100, shutter speed 1/200",
      "style_modifiers": [
        "Ultra photorealistic",
        "Hyper-detailed",
        "8k resolution",
        "Raw photo",
        "Subsurface scattering",
        "Fashion photography",
        "Cinematic lighting, 
      ]
    }
  }
}
```

## High-Fidelity Summer Bikini Portrait Selfie

> Fotogerçekçi, minimal selfie fotoğrafı üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
"subject": {
"description": "Young woman with deep tan and dark, long, wavy brown hair lying on a sun lounger.",
"body_details": {
"skin_texture": "High-fidelity skin texture with significant oil or sweat sheen, creating strong specular highlights on the chest, stomach, and face. Visible pores and natural skin imperfections.",
"physique": "Fit and toned physique with a flat stomach and defined waist. Bust volume is prominent, full, and heavy, exhibiting natural gravity behavior consistent with lying on the back (slight lateral displacement). Bust depth is visibly greater than ribcage depth. Clavicles are accentuated by the lighting.",
"face": "Oval face shape, groomed eyebrows, full lips slightly parted, neutral to sultry expression, gazing directly into the lens. Makeup appears natural with a glow."
},
"attire": {
"garment": "{argument name="bikini color" default="White"} string bikini set with a small, delicate floral print featuring yellow and purple flowers with green leaves.",
"fit": "Triangle top providing minimal coverage, string ties. Matching bikini bottoms visible at the hips."
},
"accessories": "Manicured nails with light yellow or lime tips."
},
"pose": {
"type": "Reclining / Lying down (Supine)",
"orientation": "Body angled slightly diagonally across the frame.",
"limbs": "Right arm bent with hand resting gently on the midriff/stomach. Left arm extended upward and out of frame, indicative of a selfie angle or high-angle handheld shot. Head tilted slightly to the right.",
"spine_and_torso": "Back flat against the white cushion, chest projected upward due to the reclining position."
},
"environment": {
"setting": "Outdoor poolside or patio terrace.",
"elements": [
"White cushioned lounge chair with a wooden frame.",
"Grey tiled flooring in the background.",
"Metal pole (likely an umbrella stand) visible in the upper left background."
],
"context": "Sunny day, leisure setting."
},
"camera": {
"angle": "High-angle / Top-down perspective (Selfie-style perspective).",
"framing": "Close-up to medium shot, capturing from the thighs up to the top of the head.",
"focus": "Sharp focus on the face and torso, slight depth of field blurring the background tiles.",
"lens_characteristics": "Standard mobile or wide lens characteristic of a handheld self-portrait."
},
"lighting": {
"type": "Direct, harsh natural sunlight.",
"direction": "Overhead and slightly from the front.",
"characteristics": "High contrast with sharp, defined shadows (e.g., shadow of the nose, shadow of the chin on the neck).",
"highlights": "Intense specular highlights on the oiled skin of the forehead, chest, shoulders, and stomach."
},
"mood_and_expression": {
"mood": "Relaxed, confident, sun-drenched, sultry.",
"expression": "Direct eye contact, calm and alluring demeanor."
},
"style_and_realism": {
"style": "Photorealistic, candid social media aesthetic.",
"fidelity": "Raw, unfiltered capture of texture and light. 8k resolution, ultra-detailed."
},
"colors_and
```

## Cinematic Black and White Biker Portrait

> Sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A cinematic black and white portrait of a handsome young man standing in an open field. He is wearing a classic leather biker jacket and dark Wayfarer-style sunglasses. He has a styled pompadour haircut and light stubble. The man is turned away from the camera, looking back over his left shoulder directly at the viewer. The background consists of a blurred field of tall grass and distant trees, creating a strong depth of field (bokeh) effect. The lighting is soft and natural, emphasizing the texture of the leather and the contours of his face. High-contrast fashion photography style.
```

## Cinematic Winter Portrait of Childlike Wonder Prompt

> Sinematik, retro portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "Objective": "Create a cinematic winter portrait capturing childlike wonder and joy during gentle snowfall",
  "PersonaDetails": {
    "Subject": {
      "Type": "Young girl",
      "Pose": "Reaching upward with an open palm toward falling snow",
      "Expression": "Joyful, curious, eyes sparkling with wonder",
      "Gaze": "Looking up at snowflakes as they land and melt on her skin",
      "Wardrobe": {
        "Top": "Knitted winter sweater",
        "Style": "Cozy, rustic, winter-appropriate"
      }
    }
  },
  "SceneDescription": {
    "Environment": "Rustic outdoor winter setting",
    "BackgroundElements": [
      "Clothes hanging on a line, gently swaying in the breeze"
    ],
    "Weather": {
      "Condition": "Gentle snowfall",
      "Details": "Snowflakes visible throughout the frame, some melting on skin"
    }
  },
  "MotionAndCinematography": {
    "CameraMovement": "Subtle orbiting camera movement around the subject",
    "MotionFeel": "Soft, natural motion in snow and background elements",
    "CinematicEffect": "Story-driven, immersive perspective"
  },
  "Composition": {
    "Framing": "Medium portrait with environmental context",
    "Focus": "Sharp focus on the girl's face and hand",
    "DepthOfField": "Shallow depth of field with soft background blur"
  },
  "LightingAndMood": {
    "Lighting": "Soft natural winter daylight",
    "ShadowQuality": "Gentle, diffused shadows",
    "ColorPalette": "Muted winter neutrals with warm skin tones",
    "Mood": "Warm, joyful, nostalgic, intimate"
  },
  "ArtDirection": {
    "Style": "Cinematic realism",
    "Aesthetic": "Wholesome, poetic winter storytelling",
    "TextureEmphasis": [
      "Knitted fabric",
      "Snowflakes",
      "Natural skin texture"
    ]
  },
  "PhotographyStyle": {
    "Genre": "Cinematic lifestyle / narrative photography",
    "RealismLevel": "High realism with emotional softness",
    "DetailLevel": "High detail without harsh sharpness"
  },
  "Theme": {
    "Concept": "Childhood wonder and connection with nature",
    "Season": "Winter"
  },
  "NegativePrompt": [
    "harsh lighting",
    "posed expression",
    "oversaturated colors",
    "studio environment",
    "cartoon",
    "anime",
    "blurry subject"
  ],
  "ResponseFormat": {
    "Type": "Single cinematic image or short animated-style frame",
    "Orientation": "Portrait",
    "AspectRatio": "2:3"
  }
}
```

## Mirror Selfie Athleisure Look with Detailed Anatomy

> Selfie fotoğrafı üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
"subject": {
"description": "Young woman with long, wavy, dirty blonde hair featuring honey highlights, falling loosely over the shoulders. She has fair skin with visible natural freckles on her nose and cheeks. She is wearing a matching grey two-piece athleisure set consisting of a ribbed, sleeveless cropped tank top and tight-fitting grey shorts with distinct cargo-style pockets on the glutes. She is wearing black ankle socks with a white Nike swoosh visible on the side.",
"anatomy_and_proportions": "Physique is fit and toned with a focus on lower body curvature. The glutes are prominent and shaped, emphasized by the tight shorts and the kneeling pose. The waist is tapered, leading to a wider hip ratio. The side profile of the chest is visible, showing natural volume and projection consistent with a fit body type, supported by the ribbed fabric. Shoulders are relaxed.",
"clothing_details": "The grey tank top has a ribbed texture and a racerback-style cut. The shorts are high-waisted, compression-style fabric with flap pockets situated squarely on the back of each leg. The socks are standard black athletic quarter-length."
},
"pose": {
"stance": "Kneeling on the floor, body angled roughly 45 degrees away from the mirror plane (quarter-turn back view). The torso is twisted slightly towards the mirror.",
"limbs": "Legs are folded underneath, shins flat against the carpet, sitting back towards the heels. The left arm hangs naturally by the side. The right arm is raised, elbow bent, holding a smartphone to capture the reflection.",
"head_and_gaze": "Head is turned to face the mirror directly. Eyes are looking at the phone screen/reflection. Chin is slightly tucked."
},
"environment": {
"setting": "Indoor bedroom interior.",
"background_elements": "A white paneled interior door with a silver handle is directly behind the subject. To the right, a black Marshall guitar amplifier sits on the floor against the wall. The floor is covered in plush grey wall-to-wall carpeting. White baseboards line the walls.",
"foreground_elements": "The edge of a black-framed full-length mirror is visible on the left side of the frame."
},
"camera": {
"perspective": "Mirror selfie perspective. The image is a reflection seen in a large standing mirror.",
"shot_type": "Medium-full shot, capturing the subject from the knees up to the top of the head.",
"focal_length": "24mm to 28mm equivalent (smartphone main camera).",
"depth_of_field": "Deep depth of field; both the subject and the immediate background (door, amp) are in focus."
},
"lighting": {
"type": "Natural diffuse daylight.",
"source": "Light source coming from the right side of the room (off-screen window), illuminating the subject's face and side profile.",
"quality": "Soft and even, creating gentle shadows on the left side of the body and behind the subject on the door.",
"shadows": "Natural contact shadows where the leg
```

## Long Exposure Light Trace Art Photography Portrait

> Minimal, retro portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
art photography, motion blur with strong long exposure light trace, light painting lines over his eyes, shot in a middle of the motionA photograph of young korean man, whit motion blur and pastel colors, captured in the style of Richard Avedon's photography. The composition does not include any other person, adding to the dynamic feel of movement. Shot with a retro color filter, the scene captures a lively atmosphere filled with color. Shot from a low angle using Kodak Portra film stock, in the style of Peter Lindbergh-chaos 10--ar 3:4--profile d45vod4 of a man in a white hoodie, soft pastel lighting, translucent white shirt, minimal background in yellow and light blue tones, dreamy and atmospheric mood, ultra-soft focus with diffused light and subtle glow edges-chaos 10 --ar 3:4
```

## Cinematic Lifestyle Portrait on Urban Promenade

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "scene": {
    "environment": "modern urban riverside promenade",
    "ground_texture": "smooth stone pavement with subtle reflections",
    "background_elements": [
      "metal railing along river",
      "soft-focus city buildings",
      "overcast sky with diffused daylight"
    ],
    "depth_of_field": "shallow, cinematic background blur"
  },

  "subject": {
    "identity": "male_same_as_reference",
    "age_range": "mid_20s",
    "body_type": "slim_to_average",
    "facial_features": "same as reference",
    "expression": "calm, thoughtful, slightly distant gaze",
    "eye_direction": "looking slightly off-camera"
  },

  "pose": {
    "position": "seated on a low concrete ledge",
    "legs": "one knee bent up, other leg relaxed downward",
    "hand_pose": "elbow resting on knee, fingers lightly touching temple",
    "body_language": "introspective and relaxed"
  },

  "outfit": {
    "headwear": "plain neutral baseball cap without text",
    "top": "structured dark olive jacket over a light beige t-shirt",
    "bottom": "tailored charcoal chinos",
    "footwear": "minimal leather sneakers in off-white",
    "accessories": [
      "thin chain necklace",
      "simple ring on one finger",
      "round eyeglasses with thin metal frame"
    ]
  },

  "lighting": {
    "type": "natural soft daylight",
    "direction": "side-lit for gentle facial shadows",
    "mood": "moody but clean, editorial look"
  },

  "camera": {
    "lens": "50mm prime",
    "aperture": "f/2.8",
    "angle": "eye-level, slightly angled from the side",
    "framing": "full-body portrait with environmental context"
  },

  "style": {
    "photography_type": "cinematic lifestyle portrait",
    "color_grading": "muted earthy tones with soft contrast",
    "sharpness": "high subject clarity, smooth background"
  },

  "quality_tags": [
    "ultra-realistic",
    "high detail",
    "natural skin texture",
    "professional photography",
    "editorial aesthetic"
  ]
}
```

## Mixed-Media Crossover Portrait (Real and Cartoon)

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{ "Prompt": "Analyze the uploaded reference image and create a 64K DSLR resolution urban street portrait.   Use the same face from the reference image without changing facial features, maintain the same eye gaze, expression, makeup and texture details, maintain the same hair style from the reference image.   Recreate this person in a relaxed slouch pose (leaning against the curb with elbows resting on knees, chin propped in one hand) on a concrete curb in a quiet city street, maintaining their natural expression.   Next to them, place a smaller hand-drawn cartoon version of the same person with identical facial features, expression, and the edgy streetwear outfit (oversized vintage band tee tied at the waist, high-waisted distressed denim shorts, chunky white platform sneakers, and a cropped black leather jacket), drawn in a soft animation style with clean outlines and warm muted colors matching the nostalgic retro golden-hour vibe.   Background: textured cobblestone pavement with subtle moss spots, weathered building facade with muted terracotta and gray tones, faded street sign in the distance, soft natural golden-hour daylight.   Mixed-media composition blending hyper-realistic street photography with whimsical illustration, evoking themes of identity and self-reflection.   Cinematic realism, Octane render quality, sharp focus on subject's face and cartoon figure, shallow depth of field blurring background slightly, fine texture details on clothing fabric and pavement.", "text_elements": "@seven_cuz at the bottom", "aspect_ratio": "4:3" }
```

## Photorealistic Romantic Couple Portrait with Identity Preservation

> Fotogerçekçi portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "reference_faces": {
    "female": {
      "use_reference_image": true,
      "face_consistency": "high",
      "preserve_identity": true,
      "notes": "same facial structure, eyes, nose, lips, skin tone, and overall likeness as provided reference"
    },
    "male": {
      "use_reference_image": true,
      "face_consistency": "high",
      "preserve_identity": true,
      "notes": "same facial structure, beard pattern, jawline, smile, and skin tone as provided reference"
    }
  },

  "subjects": {
    "female": {
      "age": "young adult",
      "expression": "natural happy smile",
      "hair": {
        "color": "dark brown",
        "style": "loose or softly styled"
      },
      "pose": "relaxed, leaning slightly toward partner",
      "vibe": "warm, affectionate, candid"
    },
    "male": {
      "age": "young adult",
      "expression": "genuine smile",
      "hair": {
        "color": "dark brown",
        "style": "short, natural"
      },
      "facial_hair": "light beard or stubble",
      "pose": "arm around partner or standing close",
      "vibe": "protective, relaxed, affectionate"
    }
  },

  "interaction": {
    "relationship": "romantic couple",
    "body_language": "close, comfortable, natural intimacy",
    "hands": "holding hands or light embrace",
    "head_position": "slightly leaning toward each other"
  },

  "scene": {
    "location": "romantic outdoor or indoor setting",
    "examples": [
      "hotel room mirror selfie",
      "evening lights outdoors",
      "travel destination",
      "cozy city night"
    ],
    "background_style": "softly blurred, aesthetic",
    "time_of_day": "evening or golden hour"
  },

  "lighting": {
    "type": "soft natural light",
    "temperature": "warm",
    "effect": "smooth skin tones, romantic glow"
  },

  "camera": {
    "shot_type": "medium shot",
    "angle": "eye level",
    "focus": "faces sharp, background slightly blurred",
    "style": "lifestyle photography"
  },

  "photography_style": {
    "mood": "romantic, candid, intimate",
    "quality": "high-resolution, realistic",
    "color_grading": "soft warm tones"
  },

  "constraints": {
    "no_face_changes": true,
    "no_identity_mix": true,
    "no_cartoon_style": true,
    "no_exaggeration": true
  },

  "output": {
    "realism": "photorealistic",
    "detail_level": "high",
    "aspect_ratio": "4:5"
  }
}
```

## Ultra-Photorealistic Portrait Prompt for Nano Banana Pro

> Fotogerçekçi portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Create a 4:5 ultra-photorealistic portrait of a young woman in her mid-20s with long, voluminous dark-brunette hair, wavy and slightly messy, swept back by her raised right hand in a candid, intimate moment. Preserve natural fair skin with visible pores, peach fuzz, and scattered freckles across the nose and cheeks, with a dewy hydrated finish. She has defined high cheekbones, a sharp jawline, brushed-up brows, captivating dark brown eyes, and full glossy lips in a neutral rose tone. Her nails are painted dark cherry red. She wears a white ribbed cotton tank top and a delicate gold chain necklace with a small crystal pendant, styled with effortless night-out “it-girl” glamour. The pose is a close-up with direct eye contact, head slightly tilted, lips softly parted, conveying an alluring yet confident expression. The background is a pitch-black void suggesting a nighttime street or club entrance. Lighting is harsh direct on-camera flash in paparazzi style, creating high contrast, bright facial highlights, and rapid fall-off into darkness. Shot on a 35mm prime lens with a Canon EOS 1V or Contax T2 look, Kodak Portra 800 or Fujifilm Superia 400 film emulation, f/2.8, 1/60, ISO 800, flash on. Sharp focus on the eyes, slight chromatic aberration, organic film grain, raw photo feel, 8K resolution, seductive, candid nightlife energy.
```

## Cinematic Blue Hour Street Portrait Prompt for Nano Banana Pro

> Sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "scene": "blue-hour city street crossing with motion blur and glowing bokeh traffic lights",
  "subject": {
    "gender": "female",
    "age_range": "early 20s",
    "expression": "soft confident smile, calm and unbothered",
    "pose": "mid-stride walking across the street, body slightly turned back toward camera",
    "gaze": "looking at camera while walking",
    "vibe": "casual, grounded, real street moment"
  },
  "wardrobe": {
    "headwear": "dark beanie with small front logo patch",
    "outerwear": "oversized blue denim jacket",
    "bottom": "baggy cargo pants in muted olive/khaki tone",
    "footwear": "black sneakers",
    "styling_notes": "streetwear casual, comfortable fit, no over-styling"
  },
  "environment": {
    "location": "busy downtown street with storefronts and pedestrians",
    "background": "traffic cars with light trails, blurred people on sidewalks, city buildings fading into distance",
    "time_of_day": "evening blue hour, just after sunset",
    "weather": "cool dry evening, slightly hazy atmosphere"
  },
  "lighting": {
    "key_light": "natural blue-hour ambient light",
    "practicals": "warm street lamps and shop lights creating contrast",
    "look": "soft cinematic contrast",
    "realistic exposure",
    "no harsh highlights"
  },
  "camera": {
    "shot_type": "full-body street portrait in motion",
    "angle": "eye-level perspective",
    "lens": "35mm full-frame look",
    "aperture_style": "wide aperture for background separation and bokeh",
    "shutter_effect": "slight motion blur on legs and traffic, subject face still readable",
    "focus": "subject in focus with soft background blur"
  },
  "color_and_texture": {
    "color_palette": "cool blues and greys with warm orange/yellow city lights",
    "grading": "film-like, muted saturation, natural skin tones",
    "texture": "subtle film grain, realistic fabric texture, no smoothing"
  },
  "composition": {
    "framing": "subject centered slightly left, strong leading lines from road and buildings",
    "depth": "deep city perspective with layered lights",
    "energy": "movement in background, calm subject contrast"
  },
  "negative_prompts": [
    "plastic skin",
    "overly sharpened",
    "AI beauty face",
    "perfect symmetry",
    "hyper-saturated colors",
    "cinematic fog overload",
    "cartoon look",
    "studio lighting",
    "unrealistic glow",
    "extra limbs",
    "deformed hands"
  ],
  "quality_tags": [
    "cinematic realism",
    "street photography",
    "blue hour",
    "natural motion blur",
    "35mm film look",
    "authentic texture",
    "subtle bokeh"
  ]
}
```

## Cinematic Voyeuristic Portrait through Rain-Streaked Window

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_prompt": {
    "meta": {
      "aspect_ratio": "9:16",
      "orientation": "vertical",
      "quality": "ultra_photorealistic",
      "style": "Cinematic voyeuristic portrait"
    },
    "subject": {
      "description": "21-year-old woman with natural, alluring beauty",
      "face": "Visible through a rain-streaked window glass, pensive expression, face close to the pane, breathing on the glass creating a tiny fog patch",
      "skin": "Pale, cool-toned skin, appearing soft and diffused through the wet glass",
      "hair": "Loose, messy hair damp at the tips",
      "pose": "Standing behind the glass, one hand resting on the pane near her face, looking out into the night",
      "outfit": "Just an oversized men's white dress shirt, half-unbuttoned, slipping off one shoulder"
    },
    "environment": {
      "location": "A high-rise apartment window during a heavy rainstorm",
      "background_elements": [
        "Raindrops of various sizes on the glass",
        "Blurred bokeh of blue and orange city lights outside",
        "Reflections of the room's interior on the moist glass"
      ]
    },
    "lighting": {
      "type": "Warm interior lamp from behind + Cool blue street light from outside",
      "characteristics": [
        "Soft warm rim light on the hair",
        "Cool blue highlights on the raindrops",
        "Diffused light through the fog on the glass"
      ]
    },
    "photography_style": {
      "style": "Moody cinematic film still",
      "camera_look": "35mm lens with shallow depth of field",
      "imperfections": "Refractions and distortions caused by water droplets, chromatic aberration on the glass edges, authentic film grain",
      "mood": "Melancholic, intimate, alluring, quiet"
    },
    "render_quality": {
      "realism": "Refraction of light through water on glass",
      "detail_level": "Focus on the sharp raindrops on the glass surface vs the soft-focus face behind it"
    }
  }
}
```

## Ultra-realistic Portrait with Miniature Cartoon Self

> Fotogerçekçi, sinematik 3B sahne üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Ultra realistic portrait of a smiling young man with black hair wearing a blue shirt, holding a tiny 3D cartoon version of himself between his fingers. The miniature character is jumping with both hands raised and wearing a blue shirt and white pants. Warm golden bokeh lights in the background. Soft cinematic studio lighting. Shallow depth of field. High detail skin texture. Natural facial expression. Playful and magical mood. Professional photography. 8k. Sharp focus. Creative concept. Pixar style mini character blended into real photo.
```

## Ana de Armas Identity Preservation Fusion Prompt

> Fotogerçekçi görsel üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "request_configuration": {
    "workflow": "image_to_image_fusion",
    "priority": "identity_preservation"
  },
  "source_references": {
    "primary_subject": {
      "id": "image_1",
      "target_element": "facial_identity",
      "subject_name": "Ana de Armas",
      "constraints": "zero_morphing_policy"
    },
    "attire_reference": {
      "id": "image_2",
      "target_element": "full_outfit",
      "transfer_attributes": ["fabric_texture", "color_palette", "layering"]
    }
  },
  "generation_parameters": {
    "subject_specs": {
      "identity": {
        "face": "Ana de Armas (reference image 1)",
        "features": "locked",
        "skin_texture": "hyper-realistic, detailed pores, natural blemishes"
      },
      "anatomy": {
        "pose": "dynamic three-quarter turn, hand resting on hip",
        "body_type": "consistent with Ana de Armas"
      },
      "styling": {
        "outfit": "cloned from image 2",
        "hair": "voluminous, natural wave, catching backlight"
      }
    },
    "environment_specs": {
      "setting": {
        "location": "upscale outdoor terrace",
        "background_depth": "deep_blur",
        "elements": ["soft architectural lines", "golden hour warmth", "vibrant greenery"]
      },
      "lighting": {
        "mode": "vibrant_high_key",
        "primary_source": "bright natural sunlight",
        "secondary_source": "soft rim lighting to separate subject from background",
        "hdr_profile": "ultra-high dynamic range"
      }
    },
    "camera_specs": {
      "optics": "85mm prime lens",
      "aperture": "f/1.8",
      "focus": "sharp on eyes",
      "quality_level": "4K UHD"
    }
  },
  "negative_prompt_constraints": [
    "facial distortion",
    "altered features",
    "low resolution",
    "dull lighting",
    "flat textures"
  ]
}
```

## Cinematic Winter Postcard Scene Prompt for Nano Banana Pro

> Fotogerçekçi, sinematik sahne üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Create an ultra-realistic winter scene of a woman identical to the uploaded face reference (strictly preserve her face 1:1 no stylization or beautification). Scene & Composition Soviet blue street mailbox bolted to a brick entryway or plastered wall; dusk with soft falling snow. Vertical 4:5 from waist to head. The woman stands side-on, gently tucks a handwritten New Year postcard into the slot (stamp visible); a wisp of vapor breath. Background: courtyard garlands and a nearby fir with sparse silver tinsel; warm doorway bulb; faint bokeh from distant windows. Natural, candid, cinematic moment. Outfit Camel/tan double-faced sheepskin coat with plush cream fleece on collar & turn-back cuffs; cream rib-knit turtleneck + matching wide-leg trousers: white wool ushanka; knitted mittens; dark-brown shearling ankle boots. Natural nude makeup with real skin micro-texture. Look & Light Teal & orange tone: warm sodium doorway lamp as key; cool blue ambient fill from snow; soft rim on ushanka/fleece; gentle halation on bulbs; shallow DoF with fine 35mm grain (Canon AE-1/Fujifilm X100V "Classic Chrome" vibe). Color & Texture Frost on mailbox metal, paper fiber of postcard, knit and shearling detail. True-to-skin tones; no smoothing. Technical Tags 50-85 mm look, f/2-f/2.8, ISO 800-1250, 1/125 s, WB 3600-4200 K. mild vignette, high resolution. Negative Prompt wrong face/identity drift, smartphone in hand, modern LED signage, neon HDR, harsh flash, plastic skin, overexposed snow, cartoon/anime, logos/watermarks.
```

## Cozy Candid Snapshot with Giant Teddy Bear Prompt

> Fotogerçekçi hayvan görseli üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "type": "image_generation_prompt",
  "style_preset": "photographic_snapshot",
  "subject": {
    "demographics": "Young woman, light skin tone with visible freckles, petite fit physique",
    "hair": "Long straight platinum white-blonde hair, loose and falling over shoulders",
    "face": "Bright happy smile showing teeth, natural makeup, fresh-faced look"
  },
  "attire": {
    "top": "Tight dark olive green ribbed tank top/camisole, cropped fit",
    "bottom": "Cream/white pajama shorts with a pattern of small brown teddy bears",
    "accessories": "Small text tattoo on inner right forearm, barefoot"
  },
  "pose": {
    "action": "Sitting with knees bent on a grey sofa, hugging a giant beige plush teddy bear, hands gently holding the bear's snout/nose area",
    "body_language": "Affectionate, cozy, cheerful, relaxed"
  },
  "environment": {
    "background": "Indoor bedroom setting, large grey sectional sofa, beige tufted velvet headboard visible behind, vanity mirror with hollywood-style light bulbs in background",
    "lighting": "Soft natural indoor lighting, even illumination"
  },
  "technical_parameters": {
    "quality": "Raw photo, realistic skin texture, 4k, high resolution, candid social media style",
    "camera_angle": "Eye level, medium full shot"
  },
  "positive_prompt_string": "A photorealistic candid snapshot of a smiling young woman with platinum blonde hair and freckles sitting on a grey sofa hugging a giant beige teddy bear. She is holding the bear's snout with both hands. She wears an olive green ribbed crop top and cream shorts with a teddy bear print. In the background, a beige tufted headboard and a vanity mirror with lights are visible. Cozy bedroom atmosphere, 8k, highly detailed.",
  "negative_prompt_string": "cartoon, anime, 3d render, painting, drawing, bad anatomy, deformed hands, missing fingers, extra limbs, blur, noise, low quality, watermark, text, shoes, heavy makeup, dark lighting"
}
```

## Modern Moe Anime Illustration of a Teenage Girl's Eyes

> Elle çizilmiş illüstrasyon üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{ "action": "generate_image", "action_input": "modern moe style anime illustration, close-up of a teenage female character's eyes, cute round eye shape, numerous fine eyelashes with a soft and faint appearance, dense but airy and light-weight lashes drawn with a fine brush without clumps, long eyelashes slightly overlapping and covering the eyes, downcast look, vibrant irises filled with glittering particles and heart-shaped highlights, lovely expression, (framing bangs overlapping the eyes are left {argument name="left bang color" default="black"} and right {argument name="right bang color" default="ash-grey"}), polished finish with soft focus background bokeh, 4k, ultra high resolution, --ar 3:2 --no realistic, --no horror, --no low quality, --no sketch, --no blurry" }
```

## Cinematic Portrait with Miniature Chibi Figurine

> Fotogerçekçi, sinematik 3B sahne üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_description": "A cinematic, ultra-detailed portrait of a young elegant woman with soft blonde hair styled in loose waves, smiling gently while holding a miniature 3D cartoon figurine of herself on her palm. She is dressed in a pastel beige long coat layered over a cream knit sweater. The figurine mirrors her look precisely — same hairstyle, outfit, and colors — but designed in an adorable Pixar-inspired chibi style with oversized sparkling eyes, rounded features, and a joyful pose. The background features a warm studio setup with creamy bokeh lights, creating a cozy and premium atmosphere. Skin textures appear natural and realistic, while the figurine has a smooth, slightly matte toy-like finish.",
  "composition": {
    "shot_type": "Medium close-up",
    "angle": "Eye-level, slight tilt",
    "focus": "Sharp focus on woman’s face and figurine, soft blur background"
  },
  "style": {
    "overall": "Photorealistic portrait blended with stylized 3D character art",
    "lighting": "Soft diffused key light with warm rim glow",
    "colors": "Warm beige, cream, soft gold, muted pastels"
  },
  "technical_details": {
    "camera": "Canon EOS R5, 85mm lens, f/1.8",
    "features": "Ultra-high resolution 8k, cinematic depth, refined textures"
  }
}
```

## Moody Emo/Goth Portrait in Autumn Woodland with Identity Preservation

> Sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Use the same face from the reference image without changing facial features 

{
  "prompt": "young western woman with pale skin and long dyed dark blonde hair, emo/goth style, sitting on forest ground in autumn woodland, moody dark atmosphere, dim blueish twilight lighting, soft shadows, cinematic low key lighting, slight fog in background",
  "subject": {
    "description": "20-25 year old female, delicate features, tired/introspective expression, eyes looking down, slightly parted lips, natural makeup with dark lipstick",
    "hair": "long straight blonde hair falling over shoulders and chest",
    "clothing": {
      "top": "tight white lace-trimmed camisole tank top, thin spaghetti straps, slightly sheer fabric, black bra straps visible underneath",
      "bottom": "baggy low-rise medium-wash blue jeans, intentionally worn and slightly dirty look, dark brown belt loosely visible",
      "accessories": [
        "black velvet choker with small silver pendant",
        "black beaded bracelet on right wrist",
        "black hair scrunchie on left wrist",
        "silver ring with dark stone on left hand ring finger",
        "small subtle tattoo on inner left forearm"
      ]
    },
  "pose": "sitting on forest floor, knees bent, leaning slightly forward, hands resting on/opening the top button of jeans, casual intimate moment, looking down at own hands/clothes",
  "environment": "dense autumn forest, fallen leaves, mossy ground, tree trunks, dim natural light filtering through trees, cold tones, slightly bluish cast, moody melancholic atmosphere",
  "style": "realistic photography, film grain, cinematic, soft bokeh background, shallow depth of field, 35mm lens feel, natural imperfections, raw emotional portrait, dark romantic aesthetic",
  "lighting": "low key, cool color temperature 4500-5500K, soft diffused light, deep shadows on face and body, subtle rim light on hair",
  "quality_tags": "highly detailed, sharp focus on face and upper body, realistic skin texture, detailed fabric texture, natural lighting, masterpiece, best quality, ultra realistic",
  "negative": "blurry, overexposed, bright daylight, warm tones, smiling, happy expression, heavy makeup, plastic skin, cartoon, anime, extra limbs, deformed hands, bad anatomy"
}
```

## Candid Urban Portrait with Identity Preservation

> Minimal, lüks portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
A young woman is sitting casually on a white wooden bench, positioned slightly off-center, with her legs crossed and her posture relaxed yet confident. She is leaning back comfortably, resting her left arm behind her head, creating an effortless, candid pose that feels natural and unforced. Her face is softly angled upward and slightly to the side, with a calm, thoughtful expression and a gentle, almost dreamy gaze. She has medium-length, dark black hair styled in loose, natural waves that frame her face, parted casually and falling around her shoulders. Her skin tone is warm and medium, with smooth, natural texture and minimal makeup, giving a fresh, authentic look. She is wearing a black graphic varsity-style jacket with white sleeves, featuring bold pink and white patches and text designs across the chest and arms, layered over a black top. She pairs this with relaxed-fit dark blue denim jeans, slightly faded, adding to the laid-back street-style aesthetic. Subtle accessories like rings on her fingers add personality without overpowering the look. The background features an elegant white lattice wall with geometric cut-out patterns, creating a textured, architectural backdrop that contrasts softly with her darker outfit. The setting appears outdoors or semi-outdoors, with natural daylight illuminating the scene evenly, producing soft shadows and a clean, neutral color palette dominated by whites, blacks, and muted tones. The lighting is diffused and natural, likely overcast or shaded, enhancing skin tones and preserving fine details without harsh highlights. The overall mood is relaxed, stylish, and introspective, with a modern urban-meets-classic architectural vibe. Use this uploaded photo as the only and exact face reference. The generated image must use this same face exactly as shown, without any changes to identity, facial structure, or expression.
```

## Comic Art Style Prompt

> Minimal görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
#ComicArt @RealCandaceO  #PodcastLife
```

## Reference Character Painting Self-Portrait in Oil Style

> Elle çizilmiş portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
【Input Image】
Image 1: Reference Character (Do not change the appearance of this character under any circumstances)

【Top Priority Rule: Identity Lock】
- Match 100% of the reference image character's "face," "hairstyle," "hair color," "eye shape/color," "skin color," "body proportion," "clothing," "accessories," "patterns," and "color scheme."
- Maintain the expression exactly as in Image 1 (even if a change is necessary, make it "very slight").
- Do not arbitrarily add new small items, clothes, or decorations. Prohibit modifications such as lengthening/shortening hair. Do not change age, gender, physique, or sense of race.
- Changes are only allowed for "pose," "background (location)," "lighting," "camera angle," and "art supplies (brushes/palettes/easels, etc.)."

【Scene to Generate】
Character from Image 1 standing in a painting studio in front of an easel, painting a "self-portrait" in oil.
- Brush in the right hand, palette in the other hand.
- On the desk: tubes of oil paint, solvent oil, brush washing jar, cloth, dirty palette, and a few scattered paint marks on the floor.
- The canvas has an "unfinished self-portrait" that is instantly recognizable as the "same character" as Image 1 (same face, same hair, same clothes, same color scheme). A slightly rough brushstroke is acceptable since it is unfinished.

【Art Style (Overall Expression)】
- Depict the entire work as a classic oil painting. Show the canvas texture, impasto brushstrokes, buildup of paint, and depth of glazing.
- However, the character design (lines/shape/color/features) must absolutely not deviate from Image 1. The oil texture should be applied as an "overlay."

【Composition/Camera】
- 3/4 angle medium wide shot (upper body to knees). Character + easel + canvas visible simultaneously.
- Warm afternoon oblique light enters from the window, hitting the face and canvas. The background is slightly dark to make the subject stand out.

【Output Specification】
- 1 image. Vertical 2:3 aspect ratio.
- Do not include text in the image.
```

## 7/11 Instagram Style Image Generation Prompt

> Görsel üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
7/11 instagram style using subject image reference - Nano Banana Pro
```

## Realistic Instagram Photo of Burj Al Arab

> Fotoğraf üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Realistic Burj Al Arab instagram like photo using subject image as reference in the shot - Nano Banana Pro
```

## Photorealistic Gym Mirror Selfie of Two Subjects

> Fotogerçekçi selfie fotoğrafı üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_type": "photorealistic close-up gym mirror selfie",
  "main_composition": "mirror selfie of two young women standing side by side in a modern gym, backs to the camera with full reflection visible, playfully posing with arched backs and legs positioned to emphasize curves, one holding phone for selfie while the other touches hair, confident teasing vibe, bright indoor gym lighting with rows of cardio machines in background",
  "subject_1_left": {
    "description": "attractive {argument name="subject 1 name" default="Sydney Sweeney"} in her early 20s, fit curvy athletic build with toned glutes and legs, long wavy blonde hair falling down back, tanned smooth skin",
    "clothing": "matching lavender/pastel purple sports bra with halter neck and high-waisted seamless short scrunch-butt leggings with ruched detail, white athletic sneakers",
    "details": "sunglasses perched on head, gold bracelet on wrist, holding iPhone with decorative case for selfie, playful pose with one leg bent and hand on hip"
  },
  "subject_2_right": {
    "description": "attractive {argument name="subject 2 name" default="Kylie Jenner"} in her early 20s, fit curvy athletic build with toned glutes and legs, long straight black hair falling down back, tanned smooth skin",
    "clothing": "bright orange sports bra with white crisscross back straps and matching high-waisted seamless short scrunch-butt leggings with ruched detail, white Nike athletic sneakers",
    "details": "one hand raised touching hair, confident pose with legs slightly apart and hip thrust, subtle smile visible in profile"
  },
  "environment": {
    "foreground": "rubberized gym floor with subtle texture, women's legs and sneakers in sharp focus",
    "midground": "large gym mirror reflecting full scene, women centered",
    "background": "modern spacious gym with rows of black cardio machines (ellipticals, treadmills) on both sides, large windows on left allowing natural light, high ceiling with exposed ducts and bright overhead lights, clean professional fitness center atmosphere"
  },
  "lighting_and_atmosphere": "bright even indoor gym lighting with mix of natural window light and overhead fluorescents, soft highlights on skin and colorful fabric, subtle sheen on leggings, vibrant energetic workout vibe with high detail photorealistic, playful confident fitness aesthetic",
  "technical_quality": "highly detailed, sharp focus on subjects with realistic fabric textures (seamless scrunch leggings, sports bra straps), skin glow, hair strands, and sneaker details, 8k resolution, professional mirror selfie photography style with visible phone and slight wide-angle lens effect",
  "negative_prompt_suggestions": "blurry, deformed, extra limbs, phone screen visible, mirror distortion, overexposed lighting, underexposed shadows, low quality, cartoon, anime, text watermark, extra people in focus, cluttered equipment"
}
```

## Face Preservation Selfie Prompt for Nano Banana Pro

> Fotogerçekçi, minimal selfie fotoğrafı üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
This same face in this photo will be in a different setting. 
Setting: At home, the midday sun shining on her face, taking a selfie, 8 ultra realistic 9:16
```

## Photoreal Candid Street Romance Film Still Prompt (Büyükada)

> Fotogerçekçi, sinematik şehir ve sokak sahnesi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "generation_request": {
    "meta_data": {
      "tool": "NanoBanana Pro",
      "task_type": "photoreal_candid_street_romance",
      "version": "v1.0_BUYUKADA_BICYCLE_RIDE_LOVE_EN",
      "priority": "highest"
    },

    "output_settings": {
      "aspect_ratio": "4:5",
      "orientation": "portrait",
      "resolution_target": "ultra_high_res",
      "render_style": "ultra_photoreal_candid_street_film_still",
      "sharpness": "crisp_but_natural",
      "film_grain": "subtle_35mm",
      "color_grade": "true_to_life_island_daylight",
      "dynamic_range": "natural_not_hdr",
      "skin_rendering": "real_texture_no_retouch"
    },

    "global_rules": {
      "camera_language": "35mm lens equivalent, eye-level, imperfect framing, candid documentary feel, focus on eyes when people are present",
      "authenticity_markers": "subtle halation on sunlit highlights, tiny film gate weave, slight background motion blur only, real street clutter, no studio look",
      "lighting_language": "motivated natural light only (soft sunny daylight + sky fill), deep but detailed shadows"
    },

    "creative_prompt": {
      "scene_summary": "Büyükada, Istanbul. A young couple in their early 20s rides bicycles along a quiet island street. A candid, unposed film-still moment—light, real, and ordinary in the best way.",
      "subjects": {
        "count": 2,
        "description": "the same young man and woman (early 20s), university students, ordinary and real, not model-like; faces visible and eyes sharp when visible",
        "expression": "easy smiles, wind in hair, relaxed closeness; micro-expressions only",
        "skin_and_face": "natural skin texture, no beauty retouch, no plastic skin"
      },
      "wardrobe_and_props": {
        "female": "simple casual outfit in natural tones (light top, cardigan or denim jacket), minimal makeup, long wavy hair moving with the wind",
        "male": "jeans or chinos with a plain t-shirt, neutral overshirt, no logos",
        "props": "two bicycles (classic island style), small backpacks or tote bags"
      },
      "micro_action": "they ride side by side; one looks over and laughs; the other steadies a bag on the handlebar; a brief glance that lingers while they keep moving",
      "environment_details": {
        "location": "Büyükada island street",
        "background": "historic wooden mansions with pastel paint and weathered details, bougainvillea, tree shadows on the road, a glimpse of sea light at the end of the street, a few distant pedestrians softly out of focus",
        "ground_details": "sunlit asphalt with small cracks, scattered leaves, realistic island street texture"
      },
      "lighting": "soft sunny daylight with sky fill; controlled highlights; deep but detailed shadows under bikes and faces; subtle halation on sunlit edges",
      "composition": "eye-level moving candid shot, slightly imperfect framing like a real street photographer pa"
    }
  }
}
```

## Candid Domestic Lifestyle Photography Prompt

> Fotogerçekçi, minimal fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "type": "image_generation_prompt",
  "style": "photorealistic, lifestyle photography",
  "sexualization": "none",
  "description": {
    "subject": "A young woman standing casually in a home kitchen, seen in side profile",
    "pose": "Relaxed posture, one hand resting on her hip while the other holds a small drink carton with a straw",
    "expression": "Neutral, thoughtful, slightly distant gaze looking forward",
    "appearance": {
      "hair": "Dark hair tied in a loose low bun with natural strands framing the face",
      "clothing": "Oversized white t-shirt worn casually, simple underwear partially visible due to the relaxed fit of the shirt",
      "tattoos": "Small, minimal black-ink tattoos on the forearm, subtle and understated"
    }
  },
  "environment": {
    "location": "A modest, lived-in home kitchen",
    "details": "Wooden cabinets, countertop appliances, a refrigerator covered with colorful magnets and souvenirs",
    "lighting": "Soft natural daylight coming from a window, warm and slightly muted",
    "atmosphere": "Quiet, everyday domestic moment"
  },
  "camera": {
    "angle": "Side profile view",
    "framing": "Medium shot capturing the subject from mid-thigh to head",
    "lens": "35mm lifestyle lens",
    "depth_of_field": "Moderate, background softly in focus to preserve environmental context"
  },
  "image_quality": {
    "realism": "High",
    "texture_detail": "Natural fabric folds, skin texture, and kitchen surface details visible",
    "grain": "Light natural film grain for an authentic look"
  },
  "mood": "Calm, intimate, documentary-style",
  "constraints": [
    "Non-sexualized, everyday realism",
    "Focus on natural lifestyle and atmosphere",
    "No exaggerated poses or expressions",
    "Candid, slice-of-life aesthetic"
  ]
}
```

## Curvy Influencer Aesthetic Back-View Portrait

> Fotogerçekçi, lüks portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
"subject": {
"description": "Young woman with a fit, curvy physique standing indoors, viewed from the back and side.",
"hair": "Long, wavy, dirty blonde hair with brighter balayage highlights, falling loosely down the back.",
"face": "Looking back over the left shoulder directly at the viewer, lips slightly parted, neutral to soft expression.",
"skin": "Light olive/tan complexion, realistic texture with natural sheen, no airbrushing.",
"body_type": "Curvy silhouette with defined waist and rounded hips. Bust volume is significant and visible in side profile, showing natural weight and gravity (not defying physics).",
"outfit": {
"top": "Silver rhinestone chainmail halter top, backless design, draped to reveal side torso and back skin.",
"bottom": "Light blue high-waisted denim jeans, tight fit, emphasizing gluteal shape and waist-to-hip ratio.",
"accessories": "Subtle silver necklace visible."
}
},
"pose": {
"orientation": "Standing, body angled 3/4 away from the camera.",
"head_tilt": "Turned sharply over the left shoulder to face the lens.",
"arms": "Relaxed, hands resting naturally on the upper thighs/hips.",
"spine": "Natural curve, upright posture."
},
"environment": {
"location": "Luxury hallway or walk-in closet area.",
"architecture": "White floor-to-ceiling cabinetry/wardrobes with molding details on both sides.",
"flooring": "Dark herringbone wood floor.",
"ceiling": "Crystal chandelier visible at the top center."
},
"camera": {
"shot_type": "Medium shot, captured from mid-thigh up.",
"angle": "Eye-level or slightly lower, creating a flattering perspective of the stature.",
"depth_of_field": "Subject in sharp focus, background slightly softened but distinguishable."
},
"lighting": {
"source": "Soft indoor ambient lighting, likely from the chandelier and recessed lights.",
"direction": "Overhead and diffuse.",
"effect": "Creates natural highlights on the metallic top and skin, soft shadows on the floor."
},
"mood_and_expression": {
"tone": "Confident, allure, 'influencer' aesthetic.",
"expression": "Calm, engaging eye contact."
},
"style_and_realism": {
"style": "Photorealistic, high-fidelity.",
"texture": "Visible denim weave, metallic sparkle of the top, individual hair strands.",
"authenticity": "Raw photo aesthetic, avoiding plastic or 3D-model look."
},
"colors_and_tone": {
"palette": "Cool silver, denim blue, warm skin tones, neutral white background.",
"contrast": "Natural contrast, preserving details in shadows and highlights."
},
"quality_and_technical_details": {
"resolution": "8k",
"sharpness": "High",
"noise": "Subtle, realistic ISO noise."
},
"aspect_ratio_and_output": {
"ratio": "3:4",
"framing": "Vertical composition."
},
"controlnet": {
"pose_control": "OpenPose or DW_Pose for accurate head-turn and arm placement.",
"depth_control": "Depth_Midas to maintain the hallway perspective and body volume."
}
}
```

## Photorealistic Seductive Bunny Cosplay Portrait

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt": "Seductive playful cosplay portrait of a young woman standing in cozy bedroom, full-body view with confident pose, arms raised and bent at elbows in cute bunny gesture, very fair porcelain skin with soft natural glow and subtle freckles, long voluminous platinum blonde straight wig with full fringe bangs framing face, large striking light blue eyes with heavy black winged eyeliner and long lashes, full glossy pink-red lips in subtle pout, wearing ultra-feminine pink floral corset mini dress with sweetheart neckline, boned corset bodice cinching waist, ruffled multi-layer tulle skirt with rose print, sheer pink overskirt and lace trim, high-cut sides emphasizing hips and thighs, large fluffy white bunny ears headband with pink inner fur, white fluffy tail visible at back, silver bracelet and necklace accessories, bedroom background with beige walls white door and soft warm lamp light from side creating golden rim light on hair skin corset and tulle layers, shallow depth of field, strong cinematic bokeh, photorealistic high-fashion bunny cosplay photography, high detail corset boning lace floral print tulle transparency hair volume skin pores and natural imperfections, shot on high-end mirrorless camera, 50mm lens at f/1.8, ultra detailed, 8k resolution",
  "negative_prompt": "cartoon, anime, illustration, painting, deformed, blurry, lowres, plastic skin, doll-like, heavy makeup overload, thick contour, false lashes overload, filters, beauty filter, airbrushed skin, extra limbs, distorted proportions, asymmetrical face, harsh flash, cold lighting, day time, casual clothing, short hair, dark hair, standing straight without pose, crowded room, text watermark, logo, ugly, bad anatomy, overexposed, underexposed, no bunny ears, no corset, aggressive expression",
  "reference_image": {
    "enabled": true,
    "strength": 0.92,
    "description": "Extremely strong reference for exact composition and details: young woman in pink floral corset mini dress with ruffled tulle layers, long platinum blonde hair with bangs, large fluffy white bunny ears headband, arms raised in bunny pose, light blue eyes with heavy eyeliner, glossy pink lips, seductive confident expression, warm bedroom light, full-body view with high-cut dress emphasizing curves"
  },
  "style": "photorealistic seductive bunny cosplay portrait, feminine pink aesthetic, warm golden indoor lighting",
  "aspect_ratio": "3:4",
  "lighting": "soft warm golden lamp light from side, gentle rim light on hair skin corset tulle and bunny ears, subtle highlights on floral print and lace, cozy ambient glow",
  "camera": "Sony A7R IV or Canon R5, 50mm f/1.8 prime lens, natural indoor warm light, slight vignette for intimacy",
  "additional_details": [
    "hair: platinum blonde wig, long straight with soft shine, full straight bangs covering forehead, loose at ends",
    "outfit: pink satin corset top with floral rose print, sweetheart neckline, boned waist cincher, ruffl
```

## Identity-Locked Surreal Minimalist Editorial Portrait

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Create a surreal minimalist editorial portrait with the attached face as the main subject. Preserve the attached face exactly — same proportions, expression, and hyper-detailed photorealism.

The character lies sideways on a smooth floor in a vast empty space with a soft gradient sky background shifting from pale blue to gentle cyan. A single bright linear light streak runs across the floor directly beneath the face, illuminating the eyes and nose with a dramatic glow.

Lighting: highly stylized, soft yet directional — a cinematic beam creates contrast on the face while the environment remains clean and minimalist. Shadows are subtle and diffused.

Pose: head resting on the floor, body fading into shadow, eyes open and looking directly toward camera.

Style: Nano Banana editorial surrealism — ultra-clean composition, precise lighting, minimal color palette, soft gradients, sharp facial detail, and elevated artistic mood.

Maintain the full composition: low camera angle, centered glowing line, face illuminated from below, spacious empty background, and smooth floor reflections.

Preserve the attached face perfectly — hyper-detailed, photorealistic, and unaltered.
```

## Coquette Aesthetic Fashion Portrait on Stone Steps

> Fotogerçekçi, lüks moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_structure": {
    "subject": {
      "description": "A young woman with a slender, curvy figure and light tan skin.",
      "hair": "Long, dark brunette hair styled in a half-up, half-down look, secured with a soft pink ribbon bow at the back. Loose waves fall over her shoulders.",
      "face": "Profile view, looking away to the left. Soft glam makeup with defined eyebrows, contoured cheeks, and glossy lips."
    },
    "attire": {
      "dress": "A pale pink, corset-style mini dress. Features a structured bodice with visible boning, spaghetti straps, lace trim detailing at the neckline and hem, and a flared, pleated skirt.",
      "footwear": "Barefoot on the stone steps. She is holding a pair of white, pointed-toe kitten heels in her right hand by the heel strap.",
      "jewelry": "A pearl necklace featuring a delicate bow charm in the center. Small drop earrings."
    },
    "props": {
      "right_hand": "Holding one white high-heeled shoe.",
      "left_hand": "Holding a single pale pink rose with a long stem."
    },
    "pose_and_action": {
      "stance": "Standing elegantly on outdoor stone steps. Right leg slightly bent at the knee, weight on the left leg. Body angled slightly towards the camera but face turned in profile.",
      "expression": "Serene, distant, and elegant."
    },
    "setting": {
      "location": "Grand outdoor stone staircase leading up to a beige stone building.",
      "background_elements": "A large, multi-paned window with white curtains visible in the background. A stone urn/planter on a pedestal to the left. Green manicured grass at the bottom of the steps.",
      "architecture": "Classic, historic limestone or sandstone masonry."
    },
    "lighting_and_atmosphere": {
      "lighting": "Bright natural daylight. Strong, sharp shadows cast on the steps indicating direct sunlight from the upper left.",
      "mood": "Romantic, feminine, coquette aesthetic, elegant, dreamy."
    },
    "technical_specifications": {
      "quality": "4K Ultra HD, photorealistic, high resolution.",
      "style": "Fashion photography, lifestyle portrait.",
      "focus": "Sharp focus on the subject with detailed texture rendering of the fabric and stone.",
      "color_palette": "Soft pastels, beige, pink, white, and natural greens."
    }
  }
}
```

## Candid Snapshot of Woman Hugging Teddy Bear

> Fotogerçekçi hayvan görseli üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "type": "image_generation_prompt",
  "style_preset": "photographic_snapshot",
  "subject": {
    "demographics": "Young woman, light skin tone with visible freckles, petite fit physique",
    "hair": "Long straight platinum white-blonde hair, loose and falling over shoulders",
    "face": "Bright happy smile showing teeth, natural makeup, fresh-faced look"
  },
  "attire": {
    "top": "Tight dark olive green ribbed tank top/camisole, cropped fit",
    "bottom": "Cream/white pajama shorts with a pattern of small brown teddy bears",
    "accessories": "Small text tattoo on inner right forearm, barefoot"
  },
  "pose": {
    "action": "Sitting with knees bent on a grey sofa, hugging a giant beige plush teddy bear, hands gently holding the bear's snout/nose area",
    "body_language": "Affectionate, cozy, cheerful, relaxed"
  },
  "environment": {
    "background": "Indoor bedroom setting, large grey sectional sofa, beige tufted velvet headboard visible behind, vanity mirror with hollywood-style light bulbs in background",
    "lighting": "Soft natural indoor lighting, even illumination"
  },
  "technical_parameters": {
    "quality": "Raw photo, realistic skin texture, 4k, high resolution, candid social media style",
    "camera_angle": "Eye level, medium full shot"
  },
  "positive_prompt_string": "A photorealistic candid snapshot of a smiling young woman with platinum blonde hair and freckles sitting on a grey sofa hugging a giant beige teddy bear. She is holding the bear's snout with both hands. She wears an olive green ribbed crop top and cream shorts with a teddy bear print. In the background, a beige tufted headboard and a vanity mirror with lights are visible. Cozy bedroom atmosphere, 8k, highly detailed.",
  "negative_prompt_string": "cartoon, anime, 3d render, painting, drawing, bad anatomy, deformed hands, missing fingers, extra limbs, blur, noise, low quality, watermark, text, shoes, heavy makeup, dark lighting"
}
```

## Photorealistic Bathroom Mirror Selfie with Money Piece Highlights

> Fotogerçekçi selfie fotoğrafı üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "meta": {
    "description": "Ultra-detailed reproduction prompt for a specific mirror selfie scenario.",
    "target_quality": "Photorealistic, 8K, Highly Textured, Candid Style",
    "aspect_ratio": "9:16"
  },
  "prompts": {
    "positive_prompt": "A candid, high-resolution mirror selfie photograph taken inside a brightly lit modern bathroom. The subject is a young woman in her early 20s with a curvy, fit physique, sitting sideways on a polished white quartz vanity countertop. Her most distinctive feature is her long, wavy dark brown hair which has prominent, thick blonde 'money piece' highlights framing her face. She has a warm, peachy skin tone, sharp black winged eyeliner, well-defined eyebrows, and a small silver stud nose piercing in her right nostril. She is smiling softly at her reflection holding up a silver iPhone 14/15 Pro with her right hand, showing long, light baby blue coffin-shaped acrylic nails. She is wearing an oversized, slouchy dark charcoal grey off-the-shoulder sweatshirt that falls off her left shoulder, revealing strap, and tight, grey marled cotton athletic jersey shorts. The pose emphasizes her curved hip and thigh. The mirror reflection behind her is detailed, showing a large glass-enclosed shower with white marble subway tiling, chrome fixtures, a ceiling fan, and a glimpse of a bathtub area. In the background (not in reflection), there is a white paneled door and a hand towel with a green pine tree pattern hanging on a rack. The lighting is warm and diffused indoor bathroom lighting, creating soft shadows. The image should have natural film grain, extremely detailed textures on skin pores, hair strands, fabric folds, and stone surfaces. 8k resolution, incredibly detailed, sharp focus on the subject.",
    "negative_prompt": "cartoon, painting, 3d render, anime, blurry, low resolution, grainy, distorted, unattractive, bad anatomy, extra fingers, deformed hands, missing limbs, bad eyes, crossed eyes, overly filtered skin, airbrushed, unnatural lighting, oversaturated colors, ugly, deformed face, noisy, low contrast, watermark, text, signature."
  },
  "parameters": {
    "aspect_ratio": "9:16",
    "cfg_scale": 7.5,
    "steps": 30,
    "sampler": "DPM++ 2M Karras",
    "seed": -1,
    "style_preset": "photographic"
  },
  "breakdown_analysis": {
    "subject": {
      "age": "Early 20s woman",
      "hair": "Long, wavy, dark brown base with distinct thick blonde face-framing highlights",
      "face": "Smiling softly, winged eyeliner, nose stud piercing",
      "body": "Curvy figure, sitting pose on counter"
    },
    "attire": {
      "top": "Oversized charcoal grey off-the-shoulder sweatshirt",
      "bottom": "Grey marled cotton athletic shorts",
      "nails": "Long, light blue acrylics"
    },
    "environment": {
      "location": "Modern bathroom",
      "surface": "White quartz countertop",
      "background_elements": "Large mirror reflection, marble shower, white door, tree-pa"
    }
  }
}
```

## Accidental Smartphone Photograph Contact Sheet (Anti-Aesthetic)

> Fotogerçekçi, sinematik kolaj üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Ultra-realistic accidental smartphone photograph — quad-frame contact sheet.
Single image with four vertical 9:16 frames in a 2×2 grid, captured in a rushed handheld phone burst.
Subject: completely fictional adult woman, non-identifiable.
Reference image used ONLY for general age range and neutral demeanor — no resemblance, no face copying.
Facial details partially unreadable in every frame due to motion blur, flash overexposure, autofocus failure, and rolling-shutter ghosting.
Scene: nighttime Tokyo sidewalk beside a plain white ceramic tile building during a fireworks event.
Fireworks appear only as distant, cropped, smeared light streaks or blown-out blobs — never centered, never celebratory.
Camera failure: modern smartphone, rushed handheld capture.
Unpredictable flash dominates. Missed autofocus. Extreme camera shake. Heavy directional blur, ghosting, double edges, harsh clipped highlights, uneven exposure, strong noise. Nothing clean or sharp.
Frame sequence:
Walking past side-on, unaware.
Sudden head turn, surprised, face smeared by motion.
Hand reflexively blocking the lens, shy restrained smile, strong ghosting.
Almost out of frame, faint embarrassed smile, extreme blur.
Mood: intrusive, awkward, fleeting — images never meant to exist.
Negative: anime, illustration, cinematic fireworks, festival mood, neon, studio or beauty lighting, sharp focus, posed photography, professional camera, face copy, identity match, beauty filters, perfect symmetry.
```

## Raw Night Street Photography with Flash Prompt (Identity Lock)

> Minimal şehir ve sokak sahnesi üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Raw night street photography with flash, early-2000s aesthetic; man (KEEP ORIGINAL FACE FROM UPLOADED PHOTO EXACTLY, do not alter facial features in any way, no face changes even 1%) sitting on concrete stairs near a metal railing; outfit: black t-shirt slightly damp with sweat, loose light pants, minimal accessories; action: he runs his hand through his hair while looking off to the side, as if reacting to something outside the frame; emotion: tired, reflective, emotionally open; lighting: direct flash hitting face and chest, background falling into darkness, harsh contrast; textures: realistic skin with visible pores, light sheen of sweat, rough concrete steps; composition: medium shot, asymmetrical framing, night documentary feel; grain, noise, imperfect flash balance, unpolished realism.
```

## Dua Lipa Cozy Portrait with Maltese Dog Prompt

> Fotogerçekçi, minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "photograph": {
    "style": "ultra-realistic portrait",
    "camera": "full-frame DSLR",
    "lens": "85mm prime",
    "resolution": "high",
    "lighting": {
      "type": "soft natural window light",
      "direction": "from the side",
      "quality": "smooth shadow transitions, subtle highlights"
    },
    "focus": {
      "depth_of_field": "shallow",
      "focal_point": "woman's eyes and dog's face"
    },
    "composition": "candid, relaxed, looking at camera",
    "mood": "calm, warm, gentle"
  },
  "subject": {
    "description": "young beautiful woman",
    "features": {
      "eyes": "green",
      "skin": "fair, realistic tone with visible pores and subtle natural texture",
      "makeup": "minimal refined, emphasizing lips and eyes"
    },
    "hair": "long naturally wavy, brown",
    "clothing": {
      "item": "fitted white ribbed long-sleeve sweater",
      "details": "delicate scalloped edges along neckline and cuffs, realistic knit structure, soft stretch"
    },
    "expression": "calm, warm, gentle"
  },
  "interaction": {
    "action": "tenderly hugging a small fluffy white Maltese or Bichon Frise dog close to chest",
    "dog": {
      "breed": "Maltese or Bichon Frise",
      "fur": "soft, slightly uneven and natural white",
      "position": "head resting gently on her shoulder",
      "expression": "calm, looking at camera"
    }
  },
  "setting": {
    "environment": "cozy indoor",
    "background": "plain light beige wall, no decorative distractions",
    "furniture": {
      "item": "black leather couch",
      "details": "visible leather grain and gentle creases"
    }
  }
}
```

## Political Defiance Photojournalism Prompt

> Fotogerçekçi şehir ve sokak sahnesi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt": "An evocative, photorealistic image of a western woman of 20 age on a snowy city street in daylight, using a burning photograph of {argument name="political figure" default="Benjamin Netanyahu"} to light a cigarette in a powerful act of defiance.",
  "composition": {
    "shot_type": "Medium shot",
    "angle": "Eye-level",
    "focus": "Sharp focus on the woman and the burning photograph, with the city background softly blurred."
  },
  "subject": {
    "description": "A young western woman with a determined expression, looking down at the flame.",
    "hair": {
      "color": "blonde",
      "style": "Shoulder-length, slightly messy from the weather."
    },
    "attire": {
      "jacket": "A light gray or off-white puffer jacket.",
      "pants": "Dark blue jeans.",
      "footwear": "Black boots."
    },
    "actions_and_objects": [
      {
        "action": "Lighting a cigarette",
        "object": "A white cigarette held to her lips."
      },
      {
        "action": "Holding a burning photograph",
        "object": "A portrait-style photograph of {argument name="burning photo subject" default="Ayatollah Ali Khamenei"}.",
        "state": "The top edge of the photograph is actively on fire, with visible orange flames and dark, charred edges."
      }
    ]
  },
  "setting": {
    "location": "A sidewalk on a city street at night.",
    "environment": "The ground and street are covered in snow.",
    "time_of_day": "day",
    "background_elements": [
      "Modern high-rise buildings with lit windows.",
      "Streetlights casting a cool glow.",
      "Out-of-focus car headlights and taillights in the distance, indicating traffic."
    ]
  },
  "lighting": {
    "key_light": "The bright, warm orange flame from the burning photograph, illuminating her face and hands.",
    "ambient_light": "Cool, blue-toned ambient light from the streetlights and surrounding city.",
    "effect": "A strong contrast between the warm, intense light of the fire and the cold, dark urban environment.",
    "details": "Smoke is visible rising from both the cigarette and the burning photo."
  },
  "style_and_mood": {
    "style": "Candid photojournalism, photorealistic.",
    "mood": "Defiant, rebellious, politically charged, intense.",
    "color_palette": "Dominated by cool blues, whites, and grays, with a powerful accent of fiery orange and yellow."
  }
}
```

## Ultra-Realistic Divine Goddess Fantasy Portrait

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Ultra-realistic fantasy portrait of a divine woman inspired by a goddess, photorealistic human, realistic skin texture, natural facial proportions, symmetrical face, sharp eyes, calm and powerful expression

Long black wavy hair flowing naturally, realistic hair strands, subtle flyaway hairs, soft highlights

Wearing an elaborate golden ceremonial crown inspired by ancient mythological royalty, detailed handcrafted metal textures, embedded gemstones, aged gold finish

Luxury fantasy costume: layered flowing turquoise silk dress, semi-transparent fabric, realistic cloth physics, soft folds, natural draping, embroidered gold patterns, realistic fabric reflections

Highly detailed gold jewelry: layered necklaces, arm cuffs, waist belt, gemstone ornaments, realistic metal shine, natural wear and micro scratches

Pose: seated in a meditative divine posture, balanced body anatomy, relaxed shoulders, graceful hands, natural proportions

Background: fantasy divine environment but realistic, warm golden light behind the subject like a glowing halo, floating dust particles, soft mist, autumn leaves and floral elements subtly blended, cinematic depth

Lighting: cinematic studio lighting mixed with natural warm backlight, soft rim light around hair and crown, realistic shadows, volumetric light rays

Camera: Canon EOS R5, 85mm lens, f/1.8, shallow depth of field, face in perfect focus, background softly blurred

Color grading: cinematic warm tones, teal and gold harmony, realistic skin color, no oversaturation

Ultra-high resolution, hyper-realistic, photographic quality, fashion editorial style, fantasy realism, looks like a real human photoshoot in a fantasy setting, 9:16 aspect ratio
```

## Sydney Sweeney Ski Vacation Selfie Portrait

> Fotogerçekçi selfie fotoğrafı üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt": "An extremely detailed, high-resolution smartphone selfie photograph of actress Sydney Sweeney during a sunny winter ski vacation. She is smiling warmly while looking directly into the camera. Her face shows realistic natural skin texture with visible pores, soft freckles, and rosy cheeks flushed from the cold mountain air. Her distinctive blue-green eyes appear bright, sharp, and reflective in the sunlight. She is wearing a thick, textured oatmeal-colored ribbed knit beanie pulled low over her forehead, with large glossy black ski goggles resting on top of her head. She has on a pristine white quilted puffer jacket featuring a contrasting black fleece-lined high collar and a row of black snap buttons down the front. Her long blonde hair falls naturally in soft waves, framing her face and resting on her shoulders. The background shows a breathtaking alpine landscape beneath a clear blue sky, with sun-lit snow-covered mountain peaks. To the right behind her, a ski lift structure with visible chairs and cables can be seen, along with a pair of white alpine skis planted upright in the snow, displaying a black HEAD logo. Bright high-altitude sunlight creates crisp shadows and highlights the textures of the snow, clothing, and facial features."
}
```

## 16K Ultra-Realistic Identity-Locked Luxury Portrait

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "type": "image_generation_prompt",
  "resolution": "16K Ultra HD",
  "aspect_ratio": "3:4",
  "style": "ultra-realistic cinematic lifestyle portrait",
  "identity_preservation": {
    "use_reference_image": true,
    "strict_identity_lock": true,
    "alter_face": false,
    "alter_hair": false,
    "notes": "The woman’s face and hairstyle must be exactly identical to the uploaded reference image. No changes to facial structure, proportions, skin texture, or hair styling."
  },
  "subject": {
    "gender": "female",
    "appearance": {
      "face": "identical to reference image",
      "hair": "same haircut and neatly styled as reference"
    },
    "pose": {
      "description": "leaning slightly with one shoulder against a sleek glass railing",
      "hands": "both hands in pockets",
      "legs": "one leg crossed slightly in front of the other",
      "head": "fully facing the camera"
    },
    "expression": "confident, relaxed, subtle smirk"
  },
  "wardrobe": {
    "top": "white knitted crewneck sweater",
    "bottom": "light-wash denim jeans",
    "footwear": "simple white sneakers",
    "style": "casual, modern, stylish"
  },
  "environment": {
    "location": "modern luxury poolside",
    "elements": [
      "sleek glass railing",
      "modern swimming pool",
      "lush tropical plants"
    ],
    "time_of_day": "bright sunny day",
    "mood": "stylish, relaxed, casual luxury lifestyle"
  },
  "lighting": {
    "type": "soft natural daylight",
    "effects": [
      "reflections on pool water",
      "reflections on glass railing",
      "gentle highlights on face and clothing"
    ]
  },
  "camera": {
    "shot_type": "cinematic portrait",
    "angle": "eye-level",
    "focus": "sharp focus on the woman",
    "depth_of_field": "shallow, softly blurred background",
    "look": "DSLR / cinematic crisp tones"
  },
  "quality": {
    "realism": "ultra-photorealistic",
    "detail_level": "extreme detail in skin, fabric, glass, and water reflections"
  },
  "constraints": [
    "Do not alter face or hairstyle",
    "No stylization or AI-art look",
    "No body distortion",
    "No text, logos, or watermarks"
  ],
  "output_goal": "Create a 16K ultra-realistic cinematic portrait of a stylish young woman leaning against a glass railing by a luxury poolside, preserving her exact facial identity and hairstyle, with a bright, relaxed, modern lifestyle atmosphere."
}
```

## Gym Mirror Selfie with Identity Lock and Dynamic Pose

> Fotogerçekçi, minimal selfie fotoğrafı üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Use the uploaded reference image as a strict identity anchor and preserve the person’s face, facial proportions, skin texture, and hair 100% exactly with no alteration, beautification, or reinterpretation. Ultra-photorealistic gym mirror/selfie style image showing a rear three-quarter back view of the same woman in a modern gym. She is dynamically posing with one leg raised high backward in a natural flexibility stretch or playful kick, looking back over her right shoulder with a subtle, confident smile. One hand casually holds black fingerless weightlifting gloves, posture relaxed and athletic, emphasizing a toned, fit physique without exaggeration. She wears a black fitted long-sleeve crop top with thumb holes and a small white heart logo on the sleeve, high-waisted short gray seamless athletic shorts with a small white activewear logo centered on the back waistband, and white athletic sneakers with black accents. Hair is pulled into a high ponytail with a few loose strands, skin realistic with natural highlights. Environment is a clean modern gym with rubberized flooring, dim cool overhead fluorescent lighting, red plyometric boxes, a black punching bag, and gym equipment softly visible in the background. Lighting is moody and realistic, creating soft shadows and subtle highlights on skin and fabric. Smartphone-realistic candid fitness photography, sharp focus on the subject, natural motion feel, high detail textures. Negative prompt: face or hair changes, frontal view, extra limbs, distortion, beauty filters, plastic skin, cartoon/anime, blur, text, watermark, extra people, cluttered focus.
```

## Detailed Gym Selfie Portrait with Shushing Pose

> Fotogerçekçi selfie fotoğrafı üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
"subject": {
"description": "Young woman with an athletic, curvy physique, standing in a 3/4 rear view. She has tan, olive-toned skin and dirty blonde hair with lighter highlights pulled back into a messy, casual low bun. A white wireless earbud (AirPod style) is visible in her right ear.",
"apparel": {
"outfit": "Matching sage green ribbed seamless activewear set.",
"top": "Cropped tank-style sports bra with thick straps and a scoop back, fitting tightly against the torso.",
"bottom": "High-waisted compression gym shorts, color-matched sage green, highlighting the glute curvature and thigh musculature.",
"fit": "Skin-tight, showing the texture of the ribbed fabric stretching over the body curves."
},
"anatomy_constraints": {
"body_type": "Fit and curvy with significant glute development and defined waist.",
"bust_profile": "Visible side profile of chest showing natural fullness and projection consistent with the reference; gravity-affected natural shape, not flattened.",
"glutes": "Prominent, rounded glute shape emphasized by the rear-facing pose and tight fabric.",
"skin_texture": "Natural skin texture, slight shine on the shoulder and face, realistic moles and skin tone variations."
}
},
"pose": {
"orientation": "3/4 rear angle, body facing slightly right, head turned sharp left over the shoulder to face the camera directly.",
"arms": {
"left_arm": "Raised, elbow bent, with the left index finger pressed vertically against the lips in a 'shushing' gesture (silence sign).",
"right_arm": "Extended to the right, palm placed flat against the tiled wall for support."
},
"torso": "Twisted slightly to allow the face to look back; distinct arch in the lower back accentuating the hips.",
"legs": "Standing straight, weight distributed evenly."
},
"environment": {
"setting": "Public restroom or gym locker room.",
"walls": "Cream/beige square ceramic tiles with a decorative horizontal strip of small brown mosaic tiles at shoulder height.",
"stall": "Grey laminate restroom stall partition and door visible to the left.",
"decor": "A framed white sign on the grey stall door with black text reading: 'I'VE NEVER LOST A GAME I JUST RAN OUT OF TIME'.",
"flooring": "Beige/tan square floor tiles with dark grout.",
"ceiling": "Partial view of a recessed fluorescent light fixture."
},
"camera": {
"shot_type": "Medium shot, capturing from mid-thigh to above the head.",
"angle": "Eye-level relative to the subject, slightly angled from the back left.",
"perspective": "Neutral focal length (approx 35mm-50mm), minimizing distortion while maintaining depth.",
"focus": "Sharp focus on the subject's face and upper body, slight depth of field falloff in the background."
},
"lighting": {
"source": "Overhead fluorescent artificial lighting typical of a commercial bathroom.",
"quality": "Bright but slightly diffused, creating soft shadows under the jawline and defining "
}
```

## Hyper-realistic Portrait with Chibi Figurine Prompt

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_description": "A high-quality, cinematic portrait of a beautiful young woman with long {argument name="hair color" default="blonde"} hair, styled in a half-updo, smiling warmly while holding a small, stylized 3D cartoon figurine of herself. The woman is wearing a {argument name="coat color" default="light pink"} woolen coat over a white turtleneck sweater. The figurine mimics her appearance exactly, including the blonde hair, pink coat, white top, and blue jeans, but is rendered in a cute, large-eyed 'chibi' or Pixar-inspired animation style with arms raised in joy. The lighting is soft and golden, creating a professional studio bokeh background with warm, circular light orbs. The focus is sharp on the woman's face and the figurine, highlighting the realistic skin textures and the smooth, matte finish of the toy.",
  "composition": {
    "shot_type": "Close-up",
    "angle": "Eye-level",
    "focus": "Macro focus on figurine and facial expression"
  },
  "style": {
    "overall": "Hyper-realistic photography blended with 3D character design",
    "lighting": "Soft rim lighting, golden hour aesthetic, warm tones",
    "colors": "Pastel pink, cream white, golden yellow, soft beige"
  },
  "technical_details": {
    "camera": "85mm lens, f/1.8",
    "features": "Deep depth of field, sharp textures, high resolution 8k"
  }
}
```

## High-Fashion Winter Editorial in Snow

> Fotogerçekçi, sinematik moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "scene": {
    "environment": "snowy_outdoor_setting",
    "weather": "light_falling_snow",
    "season": "winter",
    "atmosphere": "soft_cinematic_cold",
    "ground": "snow_covered_with_subtle_footprints"
  },

  "camera": {
    "shot_type": "full_body_three_quarter",
    "angle": "eye_level",
    "lens": "85mm",
    "aperture": "f/2.8",
    "depth_of_field": "shallow_background_blur",
    "focus": "sharp_on_subject"
  },

  "subject": {
    "gender": "female",
    "identity": "general_elegant_woman_not_reference",
    "pose": "graceful_weight_shift_on_one_leg",
    "body_language": "poised_relaxed_confident",
    "expression": "calm_elegant_composed",
    "gaze": "slightly_off_camera_or_soft_direct"
  },

  "outfit": {
    "outerwear": "long_tailored_winter_coat",
    "coat_fit": "structured_and_flowing",
    "footwear": "long_leather_boots_below_knee",
    "leg_visibility": "lower_legs_visible_below_coat_hem",
    "color_palette": "neutral_winter_tones_beige_gray_black"
  },

  "styling": {
    "hair": "long_or_mid_length_gently_moving_with_breeze",
    "makeup": "natural_winter_soft_glow",
    "accessories": "minimal_no_distracting_elements"
  },

  "lighting": {
    "type": "soft_diffused_natural_light",
    "direction": "overcast_sky_even_lighting",
    "highlights": "subtle_cold_highlights_on_coat_and_hair"
  },

  "aesthetic": {
    "style": "high_fashion_editorial",
    "mood": "elegant_serene_timeless",
    "color_grading": "cool_whites_soft_blues_muted_contrast",
    "realism": "photorealistic"
  },

  "quality": {
    "resolution": "ultra_high",
    "details": "fabric_texture_visible_snow_particles_crisp",
    "noise": "none",
    "artifacts": "none"
  }
}
```

## Photoreal Candid Street Romance Film Still Prompt (Moda Seaside)

> Fotogerçekçi, sinematik şehir ve sokak sahnesi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "generation_request": {
    "meta_data": {
      "tool": "NanoBanana Pro",
      "task_type": "photoreal_candid_street_romance",
      "version": "v1.2_MODA_SEASIDE_SIMIT_SUNNY_CHERRY_DRESS_EN",
      "priority": "highest"
    },

    "output_settings": {
      "aspect_ratio": "4:5",
      "orientation": "portrait",
      "resolution_target": "ultra_high_res",
      "render_style": "ultra_photoreal_candid_street_film_still",
      "sharpness": "crisp_but_natural",
      "film_grain": "subtle_35mm",
      "color_grade": "true_to_life_sunny_natural",
      "dynamic_range": "natural_not_hdr",
      "skin_rendering": "real_texture_no_retouch"
    },

    "global_rules": {
      "camera_language": "35mm lens equivalent, eye-level, imperfect framing, candid documentary feel, focus on eyes when people are present",
      "authenticity_markers": "subtle halation on highlights, tiny film gate weave, real street clutter, slight background motion blur only, no studio look",
      "lighting_language": "motivated natural light only (sunlight + sky fill), deep but detailed shadows"
    },

    "creative_prompt": {
      "scene_summary": "Moda seaside in Istanbul on a sunny day. A young couple in their early 20s sits near the shore eating simit. A candid, unposed film-still moment—quiet love inside everyday life.",

      "subjects": {
        "count": 2,
        "description": "the same young man and woman (early 20s), ordinary and real, not model-like; faces visible and eyes sharp",
        "expression": "small genuine smiles, relaxed presence, natural micro-expressions",
        "skin_and_face": "natural skin texture, no beauty retouch, no plastic skin, slight imperfections preserved"
      },

      "wardrobe_and_props": {
        "female": "pink dress with colorful cherry pattern, simple fit, slightly moving in sea breeze, natural minimal makeup, long wavy hair",
        "male": "blue denim jeans and a plain white t-shirt, slightly wrinkled, no logos",
        "props": "two simits in their hands, a simple tote/backpack nearby, no branding"
      },

      "micro_action": "they break pieces of simit, share a bite, laugh softly; the wind lifts the dress hem slightly; crumbs fall naturally onto their hands",

      "environment_details": {
        "location": "Moda coast, Istanbul",
        "background": "sea horizon, gentle waves, a few distant people walking softly out of focus, seagulls in the sky, sunlit railing and rocks",
        "ground_details": "worn stone or concrete edge, small everyday clutter (a bottle cap or leaf), but clean and believable, no staged props"
      },

      "lighting": "bright sunny daylight with soft sky fill; controlled highlights; subtle halation on sunlit edges; deep but detailed shadows under chins and clothing folds",

      "composition": "eye-level medium shot, slightly off-center, imperfect framing like real street photography; faces sharp; background gently receding; no per"
    }
  }
}
```

## Hyper-Realistic Underwater Snorkeling Portrait

> Fotogerçekçi portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Subject: Person in the image

Create a hyper-realistic underwater close-range portrait captured with a wide-angle action camera in a waterproof housing. The camera is very close to the Subject (≈0.5–1 m), positioned slightly below face level and angled upward, with wide-angle distortion emphasizing depth while keeping the Subject dominant.

Mid-shot to ¾ body framing. The Subject fills most of the frame, with face and upper body clearly visible. Schools of tropical fish swim closely around, some passing near the lens to create layered depth, with mild motion blur on fish closest to the camera.

Natural sunlight enters from above, producing bright caustic patterns on the Subject and surrounding water, strong highlights near the surface, and soft blue gradients below. Floating water particles are visible between the camera and Subject, with slight refraction distortion around mask edges and hands.

The Subject appears calm and relaxed, floating effortlessly with subtle body movement suggesting buoyancy and breathing through the snorkel.

A shallow coral reef is visible below, slightly softened by depth, while nearby fish remain sharper. The water surface shimmers above with gentle ripples.

Color behavior reflects natural underwater absorption: dominant blues and aquas, vibrant yellow and black fish patterns retained, and skin tones realistic with a slightly cool cast.

The image should feel like a real close-distance snorkeling travel photo intimate, immersive, and authentic.

Do not alter facial structure or identity. The Subject must remain 1000% identical to the reference image.
```

## Tropical Water Park Portrait with Thai Architecture

> Fotogerçekçi, sinematik mimari görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A young, beautiful woman stands confidently in the shallow turquoise water of a massive tropical water park wave pool, water gently rippling around her feet, merging with wet sand at the beach zone. Behind her, elaborate ancient Thai/Asian-inspired stone architecture rises, featuring tall intricately carved columns, elegant thatched-roof pavilions, and a large amphitheater stage with professional lighting rigs in the distance. Lush green forested hills and distant misty mountains frame the scene under an overcast cloudy sky, soft diffused natural light illuminating the environment. She wears a light blue long-sleeve athletic rash guard top with a subtle white logo, a black sports skirt layered over black leggings, and a white baseball cap adorned with sparkling crystal/jewel embellishments. Her hair is slightly damp, her skin naturally glowing in the misty humid atmosphere, and she smiles subtly, looking directly at the camera. Photorealistic textures: detailed skin pores, wet fabric, water reflections, sand grains, carved stone surfaces, and foliage. Cinematic composition with shallow depth of field, volumetric mist, soft natural lighting, subtle lens flare, high contrast, ultra-realistic reflections and refractions, dramatic but natural color grading, 8k, hyper-detailed, ultra-photorealistic, cinematic style, immersive tropical environment.
```

## AI Manga: Cat Doesn't Want to Sleep

> Çizgi roman karesi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
I don't want to sleep yet, but if you pet me, I'll fall asleep nya 💤
```

## 13 Snow Globe Prompts for Nano Banana Pro

> Sinematik, fütüristik fantastik sahne üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A dreamy snow globe with a miniature fantasy world inside, glowing softly. 
Inside the dome: surreal landscape, floating islands, glowing trees, 
shimmering stars, pastel colors, soft light, cinematic and ethereal.

① Basic Form (All-rounder)

A dreamy snow globe with a glowing fantasy world inside, pastel colors, soft light, cinematic and ethereal.

② Fantasy/Healing Type

A magical snow globe, floating islands, glowing trees, shimmering stars, inside soft pastel world, dreamy and calm.

③ Cinematic/Grand Scale

An epic snow globe with a miniature cinematic world, dramatic lighting, glowing castle, vast landscapes, majestic atmosphere.

④ Kawaii/Dreamy Cute Type

A kawaii snow globe filled with pastel clouds, cute animals, glowing stars, pink and blue tones, dreamy and adorable.

⑤ Starry Sky Type

A snow globe with a night sky inside, glowing constellations, shooting stars, dreamy atmosphere, cosmic fantasy world.

⑥ Fantasy RPG Style

A fantasy snow globe with a tiny castle, floating islands, glowing magic circles, epic RPG atmosphere.

⑦ Cyberpunk/Near Future

A futuristic snow globe with neon lights, cyberpunk city, glowing holograms, surreal sci-fi atmosphere.

⑧ Japanese Emo Style

A snow globe with cherry blossoms, glowing torii gate, traditional Japanese garden, dreamy spring night.

⑨ Underwater World

A snow globe with an underwater world inside, glowing jellyfish, coral reefs, dreamy blue light.

⑩ Starry Sky Cafe

A cozy snow globe with a tiny glowing café, surrounded by stars, warm light, dreamy night atmosphere.

⑪ Fairytale Style

A snow globe with a fairytale village, glowing cottages, forest with lights, dreamy and nostalgic.

⑫ Dark Fantasy

A mysterious snow globe with dark forests, glowing moon, gothic castle, ethereal and eerie.

⑬ Christmas Style

A festive snow globe with glowing Christmas tree, tiny snowy village, warm lights, dreamy holiday atmosphere.
```

## Raw, Motion-Blurred Nighttime Smartphone Flash Portrait

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Ultra-realistic candid smartphone photograph,
9:16 vertical.

Use the attached image only as a strong visual inspiration for general facial proportions and vibe,
while ensuring the generated subject remains fully original, non-identifiable, and not a face copy.

Scene
Nighttime on a quiet Tokyo city sidewalk beside a building with white ceramic tile walls.
The subject is walking past the camera, partially side-on, captured mid-step in a rushed, accidental moment.

Poses & Gestures (combined naturally)
The subject reacts instinctively to being photographed:
turning her head back mid-walk as if surprised,
raising one hand close to the lens to partially block the camera,
shy, restrained smile forming as she suppresses laughter,
body angled in half-profile while continuing to walk forward,
motion carries her slightly out of frame, imperfect framing.
Expressions are subtle and spontaneous — embarrassed, playful, fleeting — never posed.

Camera & Motion
Shot on a modern smartphone, handheld, rushed capture. Strong uncontrolled camera shake. Heavy directional motion blur across the raised hand, hair, and face. Facial features appear smeared and streaked by movement, faintly recognizable but distorted. Partial ghosting around the body. Imperfect framing, subject nearly leaving the frame.

Lighting
Flash-only lighting fired mid-motion. Harsh flash highlights on skin and hand. Deep surrounding darkness. Uneven exposure, blown highlights, hard shadows typical of hurried night phone photography.

Background
White ceramic tile wall stretches into streaked light bands due to motion blur. Street surroundings fade into darkness with minimal readable detail.

Mood
Candid, shy, slightly playful. Feels intrusive, raw, imperfect, and authentic — like a fleeting memory accidentally captured and never meant to be perfect.

Image Quality
Extremely noisy. Heavily blurred. Raw smartphone look. Not cinematic. Not editorial. Not polished.

Negative Prompt
anime, illustration, painting, stylized,
studio lighting, beauty lighting, soft portrait,
sharp focus, clean face, perfect anatomy, smooth skin,
fashion editorial, posed portrait, cinematic grading, film still,
tripod shot, professional photography,
identity match, face copy, real person replication.

– no anime, illustration, cartoon, or doll-like features
– no beauty filters, no airbrushed skin
– no face reshaping or eye enlargement
– no exaggerated body curves
– no extra or missing fingers
– no distorted arms, shoulders, or neck
– no studio or cinematic lighting
– no fashion posing
```

## Meme-to-Toy Box Conversion Template

> Retro, lüks karakter görseli üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
<instruction>
Input A is an internet viral moment or meme origin ({argument name="meme name" default="meme name"}, video screenshot, or cultural phenomenon).
Analyze the original context, why it resonated, cultural impact, and spread pattern.
Optional Input B is a style reference (pop culture museum / internet archive). If missing, choose Gen Z nostalgia meets contemporary art aesthetic.
Goal: Ironic-but-premium display containing the exact viral moment in miniature form, with figurines, props, and screens showing spread metrics. Exact pose, position, and reaction of the characters should be replicated. 
Rules:
- Recreate the exact scene with 2-8 figurines
- Include miniature phone/camera capturing the moment
- Show tiny screens with share counts, platforms, timeline
- Add "before viral" vs "after viral" comparison elements
- Mix irony with genuine appreciation for internet culture
- Label with moment/meme name, origin date, platform, shares/views
Output: ONE image, 1:1 social media optimized format
</instruction>
```

## Playful Beach Selfie with Bikini and Jewelry

> Fotogerçekçi selfie fotoğrafı üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_prompt": {
    "subject": {
      "description": "Young woman , Fair skin tone, long straight light brown hair with some strands blowing in the wind.",
      "pose": "Selfie angle, slightly tilted head, sticking tongue out playfully, looking off-camera to the side.",
      "visible_body": "Shoulders, chest, and partial upper torso visible."
    },
    "attire": {
      "top": "Black bikini top with lace trim detailing on the edges and thin straps.",
      "jewelry": [
        "Gold layered necklace.",
        "Gold cross pendant with small embedded crystals.",
        "Gold 'CD' logo charms integrated into the chain (Dior style)."
      ]
    },
    "environment": {
      "location": "Beach setting.",
      "background": {
        "ocean": "Choppy ocean waves with white foam, blue-grey water.",
        "sky": "Overcast sky with bright patches, white and grey clouds.",
        "distant_details": "Silhouette of a distant pier or structure and small figures in the water."
      }
    },
    "lighting_and_atmosphere": {
      "type": "Natural daylight, slightly backlit causing soft shadows on the face.",
      "mood": "Playful, casual, summer vibe, beach day.",
      "color_palette": "Natural tones, cool ocean blues, warm skin tones, bright sky."
    },
    "technical_specs": {
      "quality": "4k, HD, Ultra-realistic, high resolution.",
      "style": "Photorealistic selfie, candid shot.",
      "focus": "Sharp focus on the face, slightly softer background depth of field."
    }
  }
}
```

## Low-Angle Cinematic Portrait with Identity Lock

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Use the uploaded image strictly as the identity and face reference.
Preserve 100% exact face, facial structure, skin tone, hair texture, age, and overall identity. Do not change her look in any way.
Create a photorealistic cinematic portrait of the same young South Asian woman sitting on a concrete surface against a partly cloudy sky.
She is wearing a light gray t-shirt under a denim jacket, paired with wide-leg denim jeans.
Her long dark hair is naturally flowing. She is wearing multiple rings and a bracelet on her left wrist.
She is smiling gently with closed lips and pointing directly toward the camera with her right index finger, creating a friendly, inviting connection with the viewer.
Camera angle: low-angle shot, looking slightly upward at her.
Lighting: warm golden-hour light (late afternoon / early evening), soft cinematic glow on her face and hair.
Mood: casual, confident, warm, engaging.
Composition: centered subject, clear focus on her face and hand gesture.
Background: open sky with soft clouds, minimal distractions.
Style: ultra-realistic, DSLR quality, shallow depth of field, sharp facial details, natural skin texture, cinematic color grading, 8K clarity.
```

## Sensual Bedroom Selfie with Black Satin Slip Dress and Floating Hearts

> Fotogerçekçi, sinematik selfie fotoğrafı üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt": "Seductive bedroom selfie portrait of a young woman lying on bed propped on elbows, upper body leaning forward toward camera, very fair porcelain skin with soft natural glow and subtle texture, long voluminous platinum blonde wavy hair with loose curls cascading over shoulders and framing face, strands slightly messy, large striking light green-hazel eyes with heavy black winged eyeliner and long lashes, intense direct gaze at camera, full glossy deep pink-red lips in subtle pout, wearing glossy black satin slip dress with thin spaghetti straps, deep plunging neckline and high-cut sides emphasizing curves, silver chain necklace visible, pink heart emojis floating above head in playful digital overlay, bedroom background with beige walls, white bed sheets, black clothing rack with hangers, soft warm golden lamp light from side creating rim glow on hair skin and satin sheen, subtle highlights on curls lips and collarbone, shallow depth of field, strong cinematic bokeh on background, photorealistic sensual intimate selfie photography, high detail hair volume curls skin pores eyeliner sharpness satin texture and natural imperfections, shot on smartphone close-up style with slight wide-angle, ultra detailed, 8k resolution",
  "negative_prompt": "cartoon, anime, illustration, painting, deformed, blurry, lowres, plastic skin, doll-like, heavy contour makeup, thick false lashes, filters, beauty filter, airbrushed skin, extra limbs, distorted proportions, asymmetrical face, harsh flash, cold lighting, day time, fully clothed, short hair, dark hair, standing pose, crowded room, text watermark except floating hearts, logo, ugly, bad anatomy, eyes closed, no hearts, aggressive expression",
  "reference_image": {
    "enabled": true,
    "strength": 0.92,
    "description": "Extremely strong reference for exact composition: young woman with long platinum blonde wavy hair, lying on bed propped on elbows, black satin slip dress with thin straps, deep neckline, intense gaze direct at camera, pink floating heart emojis above head, warm bedroom light, black clothing rack in background, seductive intimate selfie vibe"
  },
  "style": "photorealistic sensual bedroom selfie, intimate glossy aesthetic, warm golden indoor lighting with playful digital hearts",
  "aspect_ratio": "3:4",
  "lighting": "soft warm golden lamp light from side, gentle rim light on hair curls skin and satin fabric, subtle highlights on eyes lips and collarbone, cozy ambient glow",
  "camera": "smartphone selfie (iPhone style), close-up angle slightly from above, natural indoor warm light, minor grain for realism",
  "additional_details": [
    "hair: platinum blonde, long voluminous loose waves and curls, soft shine with strands framing face",
    "outfit: glossy black satin slip dress, thin spaghetti straps, deep plunging neckline, high-cut sides, silky sheen catching light",
    "pose: lying on stomach/elbows propped, upper body leaning toward camera, relaxed "
}
```

## Two-Part Cinematic Portrait with Identity Lock

> Sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Two-part photo Don't alter facial features Create a photo of a woman(me 100% same face as uploaded) lying down, her face illuminated by soft sunlight, highlighting every detail of her face. Her skin appears smooth with a natural flush. The top part of the photo focuses on her eyes with long lashes, her hand resting on her hair, and the angle is from above and to the side. The bottom part is an extreme close-up of her lips, her hand running over them, and only the lips are in the frame. The hair is thick and shiny, with bright highlights that emphasize its texture and volume. The surroundings are dark, with sunlight on the woman's face. High-quality 8K image quality with detailed texture. The hair in both frames is long and straight. The lips have a subtle, soft pink sheen. Each frame features a cinematic effect with added grain.
```

## High-Angle Supine Poolside Portrait Prompt

> Fotogerçekçi portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
"subject": {
"description": "A young woman lying supine on a stone pool edge, viewed from above with her head closest to the camera (inverted orientation). She has a deep golden tan, sun-kissed skin with visible sheen and oil texture. Her face is heavily freckled, particularly across the nose and cheeks. She has dark eyebrows and full lips. Her hair is dark blonde to light brown with blonde highlights, wavy and spread out on the stone surface beneath her head. She is wearing a black crochet bikini; the top is a triangle style with visible knit texture and varying knot patterns, the bottoms have side ties. Her body is lean but soft, with visible ribcage definition and a flat stomach. The chest volume is full, exhibiting natural gravity-affected displacement due to the supine position (spreading slightly to the sides while retaining fullness).",
"anatomy_constraints": "Preserve exact body proportions; chest mass must appear natural for a supine pose (gravity pulling tissue slightly sideways but maintaining volume in the cups); visible skin texture including pores, freckles, and fine hairs; knees and shins are visible in the background due to foreshortening.",
"clothing": "Black crochet bikini, triangle top with intricate knit pattern, matching bottoms with side ties."
},
"pose": {
"orientation": "Supine (lying on back), head in immediate foreground, body receding into background.",
"limbs": "Legs are bent at the knees, knees pointing upwards; arms are relaxed at her sides on the stone edge.",
"head_and_gaze": "Head is tilted back slightly against the ground, chin up, eyes looking directly into the camera lens; face is oriented upside-down relative to the body's recession.",
"alignment": "Spine is straight along the pool edge."
},
"environment": {
"location": "Tropical poolside, outdoor setting.",
"foreground": "Light beige/white travertine or limestone pool coping/edge where the subject is lying.",
"background": "Turquoise swimming pool water on the right; lush green tropical plants and palm fronds in the upper background behind the pool; a textured wall is partially visible behind the plants.",
"context": "Sunny vacation atmosphere."
},
"camera": {
"shot_type": "High-angle close-up / Overhead shot.",
"perspective": "Inverted top-down perspective; the camera is positioned above the subject's head, looking down the length of her body. Strong foreshortening effect.",
"focal_point": "Sharp focus on the face and eyes; knees and feet fall slightly out of focus (shallow depth of field).",
"framing": "Head and shoulders occupy the lower foreground, torso in mid-ground, legs in background."
},
"lighting": {
"type": "Natural hard sunlight.",
"direction": "Overhead/Top-down sun.",
"quality": "Bright, high-contrast lighting creating distinct shadows.",
"highlights": "Strong specular highlights on the forehead, nose, chest, and knees due to skin oil/sweat.",
}
```

## Monk Delivering Life Advice Video Still Prompt

> Mimari görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "scene_type": "spiritual_teaching_courtyard",
  "setting": {
    "location": "outdoor Buddhist temple courtyard",
    "background": {
      "architecture": "traditional East Asian temple with intricate wood carvings, red pillars, and curved roof tiles",
      "nature": "lush green trees to the left",
      "ground": "grey stone pavement",
      "weather": "overcast to soft natural daylight"
    }
  },
  "subject": {
    "type": "elderly_monk",
    "position": "seated cross-legged on the ground",
    "pose": "sitting behind a low table, speaking directly to camera",
    "expression": "earnest, wise, and instructional",
    "appearance": {
      "hair": {
        "style": "shaved/bald",
        "color": "none"
      },
      "skin_features": "aged skin with deep wrinkles",
      "eye_color": "dark"
    },
    "clothing": {
      "top": "light grey inner robe with saffron yellow outer robe draped over shoulder",
      "bottom": "saffron yellow robe fabric covering legs"
    },
    "accessories": []
  },
  "objects": [
    {
      "type": "furniture",
      "name": "low wooden table",
      "material": "light wood",
      "position": "foreground in front of monk"
    },
    {
      "type": "book",
      "name": "large open scripture",
      "state": "open with visible text columns",
      "position": "on wooden table"
    },
    {
      "type": "light_source",
      "name": "candle",
      "color": "white wax",
      "state": "lit with small yellow flame",
      "position": "on table next to book"
    }
  ],
  "camera": {
    "device": "iPhone 17 Pro",
    "angle": "eye-level",
    "framing": "medium shot",
    "orientation": "portrait vertical 9:16",
    "quality": "4k video still, high definition, sharp focus"
  },
  "mood": "serene, philosophical, didactic",
  "lighting": "soft, diffuse natural daylight",
  "image_style": "viral social media video, realistic",
  "activity": "monk delivering life advice"
}
```

## Pixar-Style Miniature Interaction Studio Portrait

> Fotogerçekçi, sinematik 3B sahne üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "Objective": "Create a studio portrait blending a real human with a tiny Pixar-style 3D cartoon version of themselves in a playful, whimsical interaction",
  "PersonaDetails": {
    "PrimarySubject": {
      "Type": "Real human",
      "Wardrobe": "Casual grey sweater or t-shirt",
      "Expression": "Surprised and delighted",
      "Pose": "Holding a tiny character in one hand and pointing at it with the other",
      "Skin": "Photorealistic skin texture with natural detail"
    },
    "SecondarySubject": {
      "Type": "Tiny 3D cartoon version of the human",
      "Scale": "Miniature, resting in the human’s hand",
      "Style": "Pixar-style 3D character",
      "Proportions": "Exaggerated cute proportions with rounded features",
      "FacialFeatures": {
        "Eyes": "Large, expressive",
        "Expression": "Friendly, playful"
      },
      "Consistency": "Matching hairstyle and outfit of the real human"
    }
  },
  "Composition": {
    "Framing": "Medium close-up studio portrait",
    "InteractionFocus": "Clear visual relationship between human and miniature character",
    "DepthOfField": "Shallow depth of field",
    "Focus": "Ultra-sharp focus on both faces"
  },
  "LightingAndBackground": {
    "LightingStyle": "Soft cinematic studio lighting",
    "LightQuality": "Smooth highlights with gentle shadow falloff",
    "Background": "Dark blue gradient studio backdrop",
    "Separation": "Subtle rim light for subject-background separation"
  },
  "ArtDirection": {
    "StyleFusion": [
      "Photorealistic human portrait photography",
      "High-quality Pixar-style 3D character rendering"
    ],
    "Integration": "Seamless blending between real and 3D elements",
    "DetailLevel": "Ultra-detailed textures on skin, fabric, and 3D materials"
  },
  "MoodAndTone": {
    "Mood": "Whimsical, fun, lighthearted",
    "Energy": "Playful surprise and delight"
  },
  "PhotographyStyle": {
    "Genre": "Professional studio portrait photography",
    "CameraLook": "High-end cinematic realism",
    "ImageQuality": "High resolution, clean and sharp"
  },
  "NegativePrompt": [
    "uncanny valley",
    "cartoon human",
    "low-quality 3D",
    "harsh lighting",
    "oversaturated colors",
    "blurry focus",
    "flat composition"
  ],
  "ResponseFormat": {
    "Type": "Single image",
    "Orientation": "Portrait",
    "AspectRatio": "2:3"
  }
}
```

## Paparazzi Style Glamour Portrait with Hard Flash

> Minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_details": {
    "subject_appearance": {
      "demographics": "Young woman, fair  complexion",
      "hair": "Voluminous, dark brunette, messy textured waves, deep side part, tousled look, high shine",
      "makeup": "Full glam, heavy bronze and copper smokey eyeshadow, winged eyeliner, thick false lashes, defined eyebrows, heavy contour, matte mauve-nude lipstick, luminous high-gloss skin finish"
    },
    "apparel_and_styling": {
      "clothing": "White long-sleeved ribbed knit top, button-down henley style, plunging V-neckline, form-fitting",
      "accessories": "Delicate gold chain necklace with a small geometric pendant",
      "styling_aesthetic": "Early 2000s glam, Instagram model aesthetic, casual chic"
    },
    "pose_and_expression": {
      "body_language": "Right hand running through hair lifting roots, head slightly tilted back and to the side",
      "facial_expression": "Sultry, confident, direct eye contact, parting lips slightly",
      "angle": "Medium close-up shot, front-facing"
    },
    "environment": {
      "setting": "Indoor studio or interior wall",
      "background": "Plain white wall, minimal texture",
      "spatial_relation": "Subject standing close to the wall creating a visible cast shadow"
    },
    "lighting": {
      "type": "Direct on-camera flash (hard flash)",
      "characteristics": "High contrast, harsh drop shadow behind the subject on the wall, specular highlights on forehead and cheeks, sharp fall-off",
      "vibe": "Paparazzi style, Terry Richardson aesthetic"
    },
    "camera_technical": {
      "lens": "35mm or 50mm prime lens",
      "aperture": "f/8 (to capture sharp flash details)",
      "film_stock": "Kodak Portra 400 simulation",
      "focus": "Sharp focus on eyes and lips"
    },
    "photorealism_and_mood": {
      "quality_tags": "Photorealistic, 8k resolution, highly detailed skin texture, pores visible, realistic hair strands",
      "mood": "Seductive, bold, intense, glamorous, raw",
      "color_grading": "Slightly warm undertones, high contrast"
    }
  }
}
```

## Realistic Mirror Selfie in Bandeau Top and Sweatpants

> Fotogerçekçi selfie fotoğrafı üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_analysis": {
    "type": "Mirror Selfie / Lifestyle Portrait",
    "aspect_ratio": "4:5 (Vertical)"
  },
  "subject_details": {
    "demographics": "Young adult Caucasian female.",
    "skin_tone": "Fair to light complexion with warm/golden undertones, smooth texture, natural highlights on shoulder and hip.",
    "hair": "Blonde, shoulder-length, slightly messy/tousled with deep side part and visible darker roots.",
    "facial_features": {
      "eyes": "Looking downward at the phone screen.",
      "nose": "Mostly obscured by the smartphone.",
      "lips": "Neutral, relaxed expression with natural pink tone, partially hidden by phone.",
      "cheeks": "Soft natural contour, left cheek partially covered.",
      "expression": "Focused, casual selfie expression."
    },
    "physique": "Athletic, toned build with visible abdominal definition, hourglass silhouette, prominent hip curve.",
    "distinctive_marks": "Small text tattoo on inner right forearm/wrist."
  },
  "attire_and_accessories": {
    "top": "Black strapless bandeau tube top, tight and cropped above the navel.",
    "bottoms": "Heather grey sweatpants, loose and baggy with elastic waistband.",
    "jewelry": "Small stud earring in left ear, thin gold bangle bracelet.",
    "tech_wearables": "Smartwatch resembling Apple Watch with light pink/sand sport band on right wrist.",
    "phone": "{argument name="phone color" default="Green"} smartphone resembling iPhone 11/12 Pro, held vertically with visible camera lenses."
  },
  "pose_and_action": {
    "stance": "Standing three-quarter/profile pose facing the mirror.",
    "hands": {
      "right_hand": "Holding phone at face level for the selfie.",
      "left_hand": "Thumb hooked into waistband, pulling it down slightly to accentuate waist and hip bone."
    }
  },
  "environment_and_background": {
    "setting": "Bedroom interior.",
    "flooring": "Thick silver/grey shag rug.",
    "furniture_left": "Tall white dresser with dark round knobs, ring light and jar candle on top.",
    "furniture_right": "White bed frame with dark brown/plum comforter, gold/yellow textured pillow, and white furry pillow.",
    "wall_decor": {
      "shelves": "Two dark wood floating shelves holding books.",
      "corkboard": "Cork bulletin board with pinned envelopes.",
      "mirror": "Large floor mirror with silver frame visible at the edge."
    },
    "wall_color": "Medium grey."
  },
  "technical_qualities": {
    "lighting": "Soft, diffused natural daylight from the left, gentle highlights and soft shadows.",
    "composition": "Eye-level mirror reflection shot.",
    "color_palette": "Neutral greys, white furniture, black top, natural skin tones, green phone accent."
  },
  "master_prompt_string": "Realistic mirror selfie of a fit young blonde woman in a bedroom, 4:5 aspect ratio. Wearing a black strapless tube top and loose heather grey sweatpants. Three-quarter profile pose, holding a {argument name="phone color" default="green"} iPhone vertically in front of her face with the rig"
}
```

## Coquette Aesthetic Bedroom Pose (Legs Raised)

> Minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "scene": "indoor bedroom, lying on back pose, legs raised, looking at camera",
  "subject": {
    "character": "YOUNG WOMAN, blonde hair, slender frame",
 
    "face": {
      "structure": "soft delicate features, youthful",
      "skin": "fair porcelain, natural clear",
      "eyes": {
        "shape": "large",
        "color": "blue/green",
        "expression": "direct gaze at camera, soft neutral expression"
      },
      "mouth": {
        "lips": "full, natural pink, relaxed"
      },
      "makeup": "minimal natural, barely there"
    },
    
    "hair": {
      "color": "BLONDE",
      "length": "long",
      "texture": "soft waves, voluminous",
      "style": "loose, resting on pillow",
      "shine": "healthy shine, silky",
      "visible": "fully visible"
    },
    
    "accessories": {
      "hat": null,
      "bag": null
    }
  },

  "pose": {
    "overall": "lying on back on bed, legs raised vertically",
    
    "position": {
      "base": "lying flat on white linen bed",
      "orientation": "face up, body aligned vertically"
    },
    
    "legs": {
      "position": "raised straight up into the air",
      "thighs": "vertical",
      "feet": "pointed towards the ceiling"
    },
    
    "hips": {
      "position": "flat on the bed",
      "emphasis": "neutral"
    },
    
    "torso": {
      "direction": "facing up",
      "back": "on the mattress",
      "twist": "none"
    },
    
    "arms": {
      "position": "resting on chest, holding a {argument name="item held" default="white rose"}"
    },
    
    "head": {
      "turn": "facing straight up at camera",
      "expression": "soft, calm, direct gaze"
    }
  },

  "outfit": {
    "top": {
      "type": "white ribbed crop top",
      "style": "short sleeve, fitted",
      "color": "white",
      "back": "covered"
    },
    
    "bottom": {
      "type": "white fishnet tights",
      "wash": null,
      "fit": "tight",
      "details": "cutouts along the side of legs held by small pastel pink ribbon bows",
      "style": "coquette aesthetic"
    },
    
    "shoes": {
      "type": "none",
      "style": null,
      "color": null
    }
  },

  "body": {
    "type": "slender",
    "back": "on bed",
    "skin": "fair"
  },

  "environment": {
    "location": "indoor, modern bedroom",
    
    "background": {
     "wall": "dark grey concrete finish",
     "headboard": "textured grey upholstered"
    },
    
    "ground": {
      "surface": "bed with white linen bedding",
    }
  },

  "lighting": {
    "type": "soft natural daylight",
    
    "quality": {
      "intensity": "soft, diffused, even",
      "mood": "gentle, intimate"
    },
    
    "on_subject": {
      "skin": "soft even lighting from the left",
      "hair": "illuminated from the side"
    }
  },

  "photography": {
    "angle": "medium shot, vertical orientation, looking down slightly",
    "framing": "full body on bed"
  }
}
```

## Intimate Low-Light Bedroom Selfie Portrait

> Fotogerçekçi, sinematik selfie fotoğrafı üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt": "Intimate low-light bedroom selfie portrait of a young woman, very fair porcelain skin with subtle natural glow and light freckles, large captivating light blue eyes with soft natural lashes and slight winged liner, direct melancholic gaze at camera, full glossy nude-pink lips in subtle pout with finger gently touching lower lip, long voluminous platinum blonde wavy hair with loose curls cascading over shoulders and framing face, wearing oversized soft pink-white striped ribbed knit sweater with frayed cuffs, high neck, cozy and slightly oversized fit, sitting or leaning in dimly lit bedroom, warm golden lamp light from side creating gentle rim light on hair curls skin and sweater texture, subtle highlights on freckles and eyes, blurred background with neutral walls and soft curtains, shallow depth of field, strong cinematic bokeh, photorealistic intimate fashion selfie photography, high detail hair volume curls skin pores freckles knit texture fabric fuzz and natural imperfections, shot on smartphone close-up style with slight wide-angle, ultra detailed, 8k resolution",
  "negative_prompt": "cartoon, anime, illustration, painting, deformed, blurry, lowres, plastic skin, doll-like, heavy makeup overload, thick eyeliner, false lashes, filters, beauty filter, airbrushed skin, extra limbs, distorted proportions, asymmetrical face, harsh flash, cold lighting, day time overexposure, formal clothing, short hair, dark hair, crowded room, text watermark, logo, ugly, bad anatomy, eyes closed, no freckles, aggressive expression",
  "reference_image": {
    "enabled": true,
    "strength": 0.92,
    "description": "Strong primary reference for exact composition and vibe: young woman with long platinum blonde wavy hair, fair freckled skin, light blue eyes direct melancholic gaze, finger touching lower lip, pink-white striped oversized knit sweater, warm dim bedroom light, intimate close-up selfie style"
  },
  "style": "photorealistic intimate cozy bedroom selfie, soft melancholic aesthetic, warm golden indoor lighting",
  "aspect_ratio": "3:4",
  "lighting": "soft warm golden lamp light from side, gentle rim light on hair curls skin and sweater, subtle highlights on freckles eyes and lip gloss, cozy ambient glow with soft shadows",
  "camera": "smartphone selfie (iPhone style), close-up angle slightly from below, natural indoor warm light, minor grain for realism",
  "additional_details": [
    "hair: platinum blonde, long voluminous loose waves and curls, soft shine with strands falling over face and shoulders",
    "outfit: oversized pink-white horizontal striped ribbed knit sweater, high neck, frayed cuffs, cozy slightly baggy fit",
    "pose: sitting or leaning forward slightly, one hand with finger touching lower lip thoughtfully, relaxed intimate posture",
    "skin: very fair porcelain with light natural freckles across nose cheeks and forehead, realistic pores and dewy glow",
    "eyes: large light blue with detailed"
  ]
}
```

## Colored Pencil Illustration Style Prompt

> Minimal, elle çizilmiş illüstrasyon üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Illustration style: {argument name="illustration medium" default="hand-drawn colored pencil illustration"}, clean line art with slightly rough pencil outlines, soft pastel coloring with increased brightness, lighter and more vivid color tones, enhanced saturation while staying natural, visible pencil strokes and gentle shading texture, warm and friendly tone, semi-cartoon realistic proportions, simple facial features with dot eyes and small smiles, flat yet detailed coloring, minimal shadows, soft highlights, storybook illustration feel, cozy and cheerful atmosphere, vibrant yet soft color palette, children-book / lifestyle sketch style, high clarity, no realism, no photo texture.
```

## Documentary Realism Boxing Portrait

> Portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Medium close-up portrait of a female boxer resting in the corner of a ring between rounds, cropped from the chest up. Hyper-detailed skin texture showing sweat mixed with a little blood from a nosebleed, a slight swelling over one eye, and her braided hair slightly messy. She is breathing heavily, looking straight ahead with a determined, weary expression. Wearing a mouthguard and boxing gloves, with a towel draped over her shoulder. The background shows the ropes and blurry corner staff. harsh indoor ring lighting. Neutral color science, no crushed blacks, no artificial smoothing. Shot on smartphone portrait lens, shallow depth of field. Documentary photographic realism, Shot in a realistic smartphone photography style.
```

## Hyper-Realistic Macro Fine Art Portrait Prompt

> Fotogerçekçi portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Utilize exclusively and obligatorily the uploaded reference photos as the primary and authoritative source for the model’s face, facial structure, proportions, skin tone, real skin texture, and the exact natural characteristics of her hair.
Do not idealize, beautify, alter, rejuvenate, slim the face, smooth the skin, or modify any real features.
Do not remove or change freckles, pores, fine lines, or natural imperfections.The appearance must match the reference images exactly, with absolute fidelity.
Create a hyper-realistic, ethereal macro Fine Art portrait photograph, captured with a {argument name=\"camera lens\" default=\"Leica APO-Macro-Elmarit-R 100mm f/2.8\"}, full-frame.
An extreme close-up of a young woman’s face with pale skin, fully respecting the real physiognomy of the model as shown in the reference photos.
Skin texture is ultra-detailed and completely natural, with clearly visible pores and no artificial smoothing.
One crystal-clear, melancholic eye is in perfect critical focus, displaying natural micro-contrast characteristic of Leica optics.
Long, natural eyelashes.
Lips slightly parted, in a natural pale pink tone, with no excessive or artificial makeup.
Delicate wildflowers in {argument name=\"flower color\" default=\"soft lilac and muted purple\"} tones rest gently on the cheek and intertwine with loose, naturally imperfect hair strands, exactly following the real hair pattern seen in the reference images.
Some flowers appear softly out of focus in the foreground, creating organic depth and layered composition.
Soft, cool, diffused natural light, as on an overcast day.
No harsh shadows, no artificial lighting.
A serene, fragile, poetic, and subtly melancholic atmosphere.
Macro photography with an extremely shallow depth of field, edges and background melting into a creamy, smooth bokeh.
Absolute critical focus on the iris and the true skin texture.
Desaturated color palette, cool pastel tones — soft gray, beige, and lilac.
Fine Art aesthetic, authentic Leica optical fidelity, true photographic appearance.
Ultra-high resolution 8K, with no AI-generated look.
```

## Reference-Based Photo Editing for Candid Night Scene

> Fotoğraf üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "task": "photo_editing",
  "instruction": "Replicate the exact appearance of the person from the reference image—including their face, hair, and the specific clothing they are wearing. Place this person into the pose and setting described below. The subject should be performing the actions (sitting, using phone, holding drink) while maintaining their visual identity and attire from the reference photo.",
  "photo_style": {
    "type": "candid_smartphone_photo",
    "aspect_ratio": "3:4",
    "time": "night",
    "device": "low-end Android phone",
    "shooting_style": "handheld, rushed, imperfect",
    "quality": "realistic, unpolished"
  },
  "subject": {
    "appearance_reference": "EXACT match of the person's face, features, and hair from reference image",
    "vibe": [
      "girl-next-door",
      "young",
      "fresh",
      "everyday",
      "not model-like",
      "not glamorous",
      "not influencer",
      "not styled"
    ]
  },
  "pose_and_action": {
    "seating": "sitting casually at a café table",
    "moment": "unplanned, unposed",
    "hands": {
      "one_hand": "holding a glass of drink",
      "other_hand": "using phone"
    },
    "attention": "focused on her phone, unaware of camera (candid)"
  },
  "clothing_and_appearance": {
    "attire": {
      "requirement": "MUST be an exact replica of the clothing (style, color, material) worn in the reference image",
      "fit": "retained from reference but adapted to the sitting pose"
    },
    "hair": {
      "style": "matches reference image",
      "detail": "flowing naturally in the night breeze"
    },
    "skin": {
      "look": "matches reference image",
      "restrictions": [
        "no beauty filter",
        "no retouching",
        "no AI-polished skin"
      ]
    }
  },
  "camera_angle_and_framing": {
    "angle": "slightly from the side and slightly behind",
    "perspective": "authentic candid",
    "framing": "medium-wide",
    "visibility": "upper body and part of table visible"
  },
  "lighting": {
    "type": "harsh and imperfect",
    "sources": [
      "rooftop café lights",
      "city street lights"
    ],
    "effects": [
      "uneven exposure",
      "blown highlights",
      "deep shadows",
      "imperfect white balance"
    ]
  },
  "focus_and_quality": {
    "focus": "slightly more on subject",
    "background_blur": "soft blur due to low light and camera limitations",
    "artifacts": [
      "visible digital noise",
      "grain",
      "slight motion blur",
      "imperfect focus accuracy"
    ]
  },
  "background":
```

## Intimate Portrait with Messy Blonde Hair and Natural Light

> Fotogerçekçi, minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt": {
    "subject": {
      "description": "A woman {argument name="subject name" default="Ana de Armas"} with messy, shoulder-length blonde hair with dark roots.",
      "eyes": "Piercing blue eyes, looking directly at the camera with a relaxed gaze.",
      "face": "Natural, dewy skin, rosy cheeks, slightly parted lips.",
      "pose": "Head tilted back slightly, shoulders and upper chest bare, looking up towards the lens.",
      "clothing": "A magenta suede or velvet top with a low, square neckline and dark floral pattern trim."
    },
    "environment": {
      "background": "A textured, warm beige plaster wall."
    },
    "lighting": {
      "type": "Soft, warm, diffused natural light from the front.",
      "highlights": "Gentle sheen on her skin and collarbones."
    },
    "styling": {
      "hair": "Tousled, textured blonde bob with natural waves and visible roots.",
      "makeup": "Natural, minimal makeup emphasizing glowing skin."
    },
    "mood": "Intimate, natural, raw, and slightly provocative."
  },
  "camera": {
    "type": "Portrait photography, medium close-up.",
    "lens": "85mm lens.",
    "aperture": "f/2.8",
    "focus": "Sharp focus on her eyes and face, shallow depth of field.",
    "details": "Ultra photorealistic, fine film grain, warm color grading." Ratio 9:16 
  }
}
```

## Photorealistic Woman Hugging Giant Spoon in Kitchen Prompt

> Fotogerçekçi kadın figürlü görsel üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "type": "image_generation_prompt",
  "language": "en",
  "style": "photorealistic lifestyle photography",
  "aspect_ratio": "3:4",
  "identity_preservation": {
    "use_reference_image": true,
    "strict_identity_lock": true,
    "alter_face": false,
    "alter_features": false,
    "notes": "Preserve the subject’s facial features, proportions, skin texture, hair, age, and gender exactly as in the reference image."
  },
  "environment": {
    "location": "the subject’s own kitchen",
    "background": [
      "visible kitchen cabinets",
      "countertops",
      "everyday kitchen details"
    ],
    "lighting": {
      "type": "natural daylight",
      "source": "window light",
      "effect": "soft, realistic illumination across the scene"
    }
  },
  "subject": {
    "gender": "female",
    "pose": {
      "position": "standing",
      "body_language": "relaxed and natural",
      "hands": "both hands wrapped around a giant metal spoon held in front of the body"
    },
    "expression": "smiling naturally while looking directly at the camera",
    "wardrobe": {
      "top": "brown knitted sweater",
      "bottom": "blue denim jeans"
    },
    "prop": {
      "object": "giant metal cooking spoon",
      "scale": "almost as tall as the subject",
      "material": "shiny polished metal",
      "interaction": "the subject hugs the spoon with both arms"
    }
  },
  "camera": {
    "shot_type": "full or medium-full body shot",
    "angle": "eye-level",
    "focus": "sharp focus on the subject and spoon",
    "depth_of_field": "natural depth with background slightly softened"
  },
  "quality": {
    "realism": "highly realistic, natural photo look",
    "details": "clear textures of clothing, metal spoon, and kitchen elements"
  },
  "constraints": [
    "No artificial lighting effects",
    "No stylization or fantasy elements",
    "No distortion of proportions",
    "No text, logos, or watermarks"
  ],
  "output_goal": "Create a natural, photorealistic photo of a woman standing in her own kitchen, smiling at the camera while holding an oversized shiny metal spoon, illuminated by soft daylight coming through a window."
}
```

## Shocked Expression Candid Photo Prompt

> Fotoğraf üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Use the same face from the reference image without changing facial features 
{
  "image_description": {
    "subject": {
      "person": "Young woman with {argument name="hair color" default="blonde"} hair and fair skin",
      "expression": "Extremely shocked and surprised, mouth wide open in a gasp, eyes rolled slightly upward, dramatic facial expression",
      "pose": "Reclining or lying down, captured from a low-angle perspective looking up"
    },
    "clothing_and_style": {
      "top": "{argument name="top color" default="Purple"} sheer or mesh top with a solid chest panel featuring a large, colorful butterfly print (yellow, orange, and red wings)",
      "details": "Small iridescent sequins or rhinestones on the fabric, dark nail polish on visible hand"
    },
    "environment": {
      "background": "A patterned pillow with a floral or leaf motif in shades of burgundy and beige, plain off-white wall behind it",
      "lighting": "Soft, indoor ambient lighting, slightly shadowed"
    },
    "technical_attributes": {
      "camera_angle": "Close-up, extreme low angle (worm's eye view)",
      "image_quality": "Slightly grainy, candid smartphone photography style, soft focus",
      "color_palette": "Deep purples, vibrant yellows from the butterfly print, and muted earth tones in the background"
    }
  }
}
```

## Soft-Glow Night Portrait with On-Camera Flash

> Retro portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{ "composition": { "framing": "vertical portrait orientation", "shot_type": "medium shot from waist to head", "camera_angle": "eye-level with slight rightward angle", "subject_position": "center-right of frame", "pose": "three-quarter profile facing left with head turned toward camera", "negative_space": "large dark sky occupying upper half of frame", "depth_of_field": "shallow to moderate, subject sharply in focus, background softly blurred" }, "subject": { "type": "human female-presenting subject", "age_appearance": "young adult", "expression": "soft, calm, slightly inquisitive", "gaze": "direct eye contact with camera", "skin_tone": "fair with warm undertones", "facial_features": { "eyes": "large, dark brown appearance, enhanced contrast", "cheeks": "pronounced rosy blush", "lips": "soft red-pink, matte finish", "nose": "natural shape with subtle highlight" }, "hair": { "color": "dark brown", "style": "messy updo with loose face-framing strands", "texture": "smooth with slight flyaways" } }, "wardrobe": { "outfit_type": "dress with layered blouse", "dress": { "pattern": "plaid", "colors": ["muted pink", "beige", "gray"], "fit": "fitted bodice" }, "blouse": { "color": "off-white", "fabric": "lightweight, semi-sheer", "sleeves": "short puff sleeves with soft ruffled hems" }, "style_influence": "soft vintage / cottagecore aesthetic" }, "lighting": { "primary_light": "on-camera flash", "light_quality": "hard frontal light", "direction": "front-facing, slightly above eye level", "effect_on_subject": "brightly illuminated face and torso with crisp edges", "background_lighting": "ambient city lights and house lights", "shadow_behavior": "minimal facial shadows, slight falloff behind subject" }, "color_palette": { "dominant_colors": ["black", "soft pink", "cream", "warm beige"], "accent_colors": ["warm yellow lights", "cool blue window light"], "overall_tone": "warm subject against cool-dark background" }, "background": { "environment": "outdoor residential area at night", "elements": [ "balcony railing in foreground", "houses and buildings", "windows with warm interior lighting", "dark night sky" ], "setting_mood": "quiet, intimate nighttime atmosphere" }, "artistic_style": { "aesthetic": "soft-glow night portrait", "mood": "romantic, gentle, slightly dreamy", "influences": ["social media portrait photography", "modern cottagecore"], "retouching_style": "beauty-focused with emphasis on skin smoothness and blush" }, "technical_details": { "camera_type_assumption": "smartphone camera", "lens_equivalent": "wide to standard (24–35mm equivalent)", "flash_usage": "enabled", "iso_appearance": "low to moderate with minimal noise", "sharpness": "high on subject, reduced in background", "contrast": "moderate with lifted highlights" }, "post_processing": { "skin_smoothing": "moderate", "color_grading": "warm highlights, neutral shadows", "blush_enhancement": "strong", "eye_enhancement": "subtle brightness and contrast increase"}
```

## Refining Image Generation for Natural Expression

> Kadın figürlü görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
I want a slightly more stylish room, cuter loungewear, and the girl to look a bit more coquettish.
```

## Custom Character Latte Art Generation Prompt

> Fotogerçekçi karakter görseli üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
[Character Settings Section]
*Please rewrite the content within 【 】 below

【Character Appearance Features】:
(Example: An anime-style girl with bright brown long hair, winking and smiling)
{argument name="character appearance features" default="Brown hair, short twin tails, red eyes, slightly pointed teeth (giza teeth)."}

【Character Name】:
(Example: Latte Chan)
{argument name="character name" default="Tsuno-chan"}

[Fixed Section]

A photo of latte art placed on a wooden table, taken directly from above. Vertical aspect ratio.

Subject:
Cafe latte in a white ceramic coffee cup.
A white saucer is beneath the cup, and a silver spoon is placed beside it.
The table has a textured wood grain.

Latte Art Details:
On the fine milk foam surface of the cup, an illustration of "{argument name="character appearance features" default="Brown hair, short twin tails, red eyes, slightly pointed teeth (giza teeth)."}" is delicately and artistically drawn using the shades of chocolate sauce and espresso.
The lines are drawn with smooth brown syrup, reproducing an anime-style drawing.

Accessory Details:
A small white memo pad (or card) is placed right next to the cup.
The text "{argument name="character name" default="Tsuno-chan"}" is clearly written on the memo in an easy-to-read, handwritten style font.

Quality/Style:
Photorealistic, high resolution, warm cafe lighting, appetizing texture, food photography.
```

## Photorealistic image generation prompt for a woman in a gym, high-angle shot

> Fotogerçekçi, retro kadın figürlü görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_type": "descriptive_image_generation",
  "subject": {
    "description": "A young woman resembling {argument name="subject description" default="Sydney Sweeney standing in a gym."}",
    "hair": "Long, straight dirty blonde hair with lighter highlights and visible roots, parted in the middle.",
    "eyes": "Blue eyes, looking directly up at the camera lens.",
    "expression": "Neutral, slightly pouty, serious gaze.",
    "pose": "Standing straight, arms at sides, looking up. The perspective is distorted due to the camera angle (head appears larger, body tapers down)."
  },
  "attire": {
    "outfit_style": "Matching athletic wear.",
    "top": "White sports bra with a small keyhole cutout at the chest.",
    "bottom": "White high-waisted tight compression shorts.",
    "footwear": "Red, white, and burgundy retro-style athletic sneakers.",
    "accessories": [
      "Yellow crew socks with text",
      "Pink matte water bottle held in left hand",
      "Visible tattoo on the left forearm"
    ]
  },
  "environment": {
    "location": "Modern commercial gym.",
    "flooring": "Light wood laminate flooring.",
    "background_elements": [
      "Large floor-to-ceiling mirror on the left wall reflecting dumbbell racks and weights",
      "Row of black cardio machines (ellipticals/treadmills) on the right",
      "Teal/turquoise accent walls in the deep background",
      "Dumbbell rack in the center background"
    ]
  },
  "technical_details": {
    "camera_angle": "Extreme high-angle, overhead shot (bird's-eye view).",
    "lens_style": "Wide-angle, slightly distorted perspective similar to a phone's 0.5x zoom mode.",
    "lighting": "Bright, cool-toned artificial gym lighting, even illumination.",
    "aesthetic": "Candid, social media influencer style, high definition, photorealistic, sharp focus on the face."
  }
}
```

## Structured JSON Prompt for Luxury Couple Editorial Campaign

> Fotogerçekçi, minimal çift fotoğrafı üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "generation_request": {
    "meta_data": {
      "tool": "NanoBanana Pro",
      "task_type": "photorealistic_couple_editorial_campaign",
      "version": "v1.2_MUSEUM_LUXURY_COUPLE_EDITORIAL",
      "priority": "highest"
    },
    "references": {
      "reference_image_1": "UPLOAD_REFERENCE_IMAGE (POSE + COMPOSITION + MOOD LOCK)"
    },
    "output_settings": {
      "aspect_ratio": "2:3",
      "orientation": "portrait",
      "resolution": "ultra_high_res",
      "render_style": "ultra_photoreal_high_fashion_editorial",
      "sharpness": "crisp_but_natural",
      "film_grain": "none_or_minimal",
      "color_grade": "warm_museum_luxury_true_to_life"
    },
    "hard_constraints": [
      "EXACTLY 2 people only (one woman, one man).",
      "Perfect identity match if faces are provided (no face or body changes).",
      "Pose and framing must match the reference: seated side-by-side on a gallery bench, relaxed crossed-leg posture.",
      "No readable text, no logos, no watermarks (newspapers must be blank or abstract).",
      "Perfect anatomy: hands, fingers, legs, feet, and posture fully correct.",
      "Photoreal skin texture; no plastic smoothing.",
      "No extra people, reflections, or background faces."
    ],
    "creative_prompt": {
      "scene_summary": "Ultra-photoreal luxury fashion editorial set inside a high-end art museum or gallery. A stylish couple sits casually on a wooden gallery bench beneath a large framed classical landscape painting. The woman wears a strapless white mini dress with a sculpted silhouette, white high heels, and elegant sunglasses; hair pulled back in a refined updo; minimal gold jewelry. The man wears a tailored black suit with a white shirt and dark sunglasses; polished shoes; relaxed but confident posture.\n\nBoth are reading newspapers in a playful, ironic editorial moment; all newspaper pages are visually abstract with NO readable text or headlines. Composition mirrors the reference: balanced symmetry, legs crossed, effortless elegance. Lighting is soft museum gallery lighting—warm, diffused, shadow-controlled—creating a refined cinematic atmosphere. Color palette: warm neutrals, ivory walls, golden frame accents, natural wood tones. Mood: chic, intellectual, modern luxury, quietly confident, fashion-house campaign quality.\n\nCamera: 85mm editorial portrait look, medium depth of field, subjects tack sharp, background painting slightly softened but recognizable. Overall feel: Vogue / luxury brand campaign, timeless and sophisticated."
    },
    "negative_prompt": [
      "any readable text",
      "logos, branding, watermarks",
      "extra people or reflections",
      "distorted legs, hands, feet",
      "identity drift",
      "cartoon, anime, CGI look",
      "plastic or over-smoothed skin",
      "harsh flash or blown highlights",
      "busy or cluttered background",
      "cheap fashion styling"
    ]
  }
}
```

## Photorealistic Pilates Outfit Lifestyle Photo

> Fotogerçekçi fotoğraf üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
A photorealistic lifestyle photo of a woman sitting on a stone bench attached to a wall. The woman is seated sideways on the bench, hips fully resting on the stone surface. One leg is bent inward and tucked on the bench, while the other leg is bent and folded forward with the foot resting flat on the bench. She is wearing a black sports bra and black high-waisted leggings, white crew socks, and white sneakers. Her torso is upright and facing the camera directly. Her right arm is raised, holding a clear plastic cup of iced coffee. A straw is touching her lips as she is sipping the drink, creating a subtle pout expression. Her left arm is relaxed and resting naturally, holding a pair of sunglasses in her hand. A black structured handbag is placed on the bench to her left side, very close to her body, clearly visible in the frame. The environment is a café exterior seating area. On the left side of the image there is a plain light concrete wall; on the right side there is a light wall with rounded stone texture. Behind her, a café service window is visible with menu boards inside, and a ceiling fan can be seen through the window. Lighting is natural daylight with soft, realistic shadows. The camera is positioned at eye level, vertical portrait framing, medium-to-full body composition. The face must use the identity from the provided face reference image, blended naturally and realistically, while keeping the exact pose, body proportions, outfit, environment, object placement, and camera angle unchanged. Ultra-realistic photography, natural skin texture, no stylization.
```

## Y2K K-Pop Digital Scrapbook Collage

> Retro kolaj üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
"art_style_description": {
      "type": "Digital Scrapbook / Fan-Edit Collage.",
      "aesthetic": "Y2K, Coquette, K-pop Idol Fan Art.",
      "visual_structure": "Multiple photographic cutouts of the same subject arranged in a chaotic but cohesive layout on top of a vintage textured background. Each cutout has a thick white stroke/outline to resemble a sticker."
    },
    "subject_details": {
      "demographics": "Young Asian woman (K-pop idol aesthetic), fair skin, delicate features.",
      "hair": "Long, voluminous, dark wavy hair with air bangs. In one panel, she wears a small white ribbon clip.",
      "outfit": "Black sequined/embellished crop top (bralette style), dark denim jeans.",
      "makeup": "Peach-toned blush, glossy lips, soft eyeliner."
    },
    "pose_breakdown_panels": {
      "panel_1_top_center": "Portrait shot. Subject looking straight ahead/slightly down with hand in hair, elbows raised. Background shows a blurred cityscape.",
      "panel_2_bottom_right": "Seated/Reclining pose. Subject leaning back, one arm supporting weight, looking coolly at the camera. Wearing jeans.",
      "panel_3_middle_right": "Over-the-shoulder shot. Subject looking back at the camera with a soft gaze, arm raised touching head.",
      "panel_4_bottom_left": "Close-up portrait. Subject looking to the side, wearing a white bow hair clip.",
      "panel_5_top_left": "Bust-up shot. Subject gazing off-camera with a dreamy expression."
    },
    "graphic_elements_and_overlays": {
      "background_texture": "Vintage newspaper print text (sepia/beige toned).",
      "stickers": {
        "text": "Ransom-note style text blocks reading '{argument name="text block 1" default="iqrasaifiii"}', '{argument name="text block 2" default="i swear she's an angel"}', and '{argument name="text block 3" default="beyoutiful"}'.",
        "objects": "A brown plush teddy bear sticker in the bottom left corner.",
        "decor": "White daisy flower graphics, jagged torn paper edges."
      }
    },
    "camera_technical_values": {
      "source_photo_style": "High-end fashion editorial photography.",
      "lens": "85mm (Portrait telephoto).",
      "lighting": "Natural Window Light (Soft, directional sunlight coming from the side).",
      "color_grading": "Slightly desaturated source photos contrasted against the warm beige newspaper background.",
      "resolution": "High fidelity cutouts."
    },
    "composition": "Overlapping layers. The center and right photos are larger, while smaller details fill the corners."
```

## Flash Photography Influencer Candid in Upscale Restaurant

> Fotoğraf üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
"meta": {
"aesthetic": "Flash Photography/Influencer Candid",
"imperfections": [
"Direct Flash",
"Hard Shadows",
"High Contrast",
"Digital Noise"
]
},
"global_context": {
"scene_description": "Nighttime indoor dining scene captured with direct flash.",
"lighting": {
"source": "Hard Direct On-Camera Flash",
"shadows": "Sharp/Distinct on wall behind subject"
}
},
"subject_analysis": {
"pose": "Sitting upright on a dining chair, legs crossed at the knee, one hand resting on the thigh, the other hand gently touching the cheek/jawline with elbow raised.",
"expression": "Poised, confident, soft smile directed at camera",
"clothing": "Oversized cream graphic t-shirt with dark gothic/dog print, sheer brown thigh-high stockings, white biker shorts visible underneath",
"accessories": "Shoulder bag with thick strap, small hoop earrings, delicate necklace, wrist tattoo visible",
"identity_protection": {
"face_command": "USE_REFERENCE_FACE",
"hair_command": "USE_REFERENCE_HAIR",
"skin_command": "USE_REFERENCE_SKIN"
}
},
"environment": {
"location": "Upscale restaurant interior",
"background_details": "White wainscoting/paneled walls, tables with white tablecloths and candles, large mirror reflecting dried floral arrangements, silver ice bucket stand"
},
"generative_prompt_string": "A raw, candid photo of a person, sitting upright on a dining chair, legs crossed at the knee, one hand resting on the thigh, the other hand gently touching the cheek/jawline with elbow raised, poised, confident, soft smile directed at camera. USE_REFERENCE_FACE, USE_REFERENCE_HAIR, USE_REFERENCE_SKIN. Wearing Oversized cream graphic t-shirt with dark gothic/dog print, sheer brown thigh-high stockings, white biker shorts visible underneath. Hard Direct On-Camera Flash, Direct Flash, Hard Shadows, High Contrast, Digital Noise. Background is Upscale restaurant interior with White wainscoting/paneled walls, tables with white tablecloths and candles, large mirror reflecting dried floral arrangements, silver ice bucket stand. iPhone aesthetic, unedited, authentic."
```

## Flash Photography Portrait in Satin Corset Set

> Portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
"subject": {
"description": "Young woman with a bronzed, tanned complexion and glowing skin.",
"hair": "Long, wavy, dirty blonde to light brown hair, parted in the center, falling loosely over shoulders and back, with loose strands framing the face.",
"outfit": "A cream or off-white satin two-piece set. The top is a structured corset with boning, a dipped hemline, and draped off-the-shoulder sleeves. The corset fits tightly, emphasizing a full, heavy bust with significant upward projection and deep cleavage. The bottom is a matching satin maxi skirt with a high slit on the left thigh, revealing the leg.",
"physique": "Curvaceous and fit figure. Bust volume is full and heavy, visibly projecting forward and outward, sitting high due to the corset support but maintaining natural soft tissue weight and gravity. Distinct cleavage is visible. Toned legs and defined collarbones.",
"skin_details": "High-gloss skin finish, likely from oil or lotion, creating strong specular highlights on the shoulders, chest, and thigh. Natural skin texture visible under flash lighting.",
"makeup": "Glamorous makeup with defined eyebrows, highlighter on the nose and cheeks, and glossy mauve-nude lips."
},
"pose": {
"orientation": "Standing, body angled roughly 30 degrees to the left.",
"head": "Head turned almost in profile to the left, chin slightly elevated, gaze directed away from the camera toward the left.",
"arms": "Right arm extended downwards naturally by the side. Left arm bent slightly, with the left hand gripping the edge of the skirt slit near the upper thigh.",
"legs": "Left leg stepping forward slightly through the skirt slit, creating a dynamic line. Weight distributed on the back right leg.",
"spine": "Upright posture with a slight arch in the lower back, accentuating the hip curve."
},
"environment": {
"setting": "Outdoor courtyard or patio at twilight.",
"elements": "Stucco walls in neutral tones, tall cactus plants (saguaro style) silhouetted against the sky, paved stone ground.",
"background_details": "A warm, yellow artificial light emanating from a doorway or window in the background, contrasting with the cool ambient light."
},
"camera": {
"shot_type": "Medium shot, framing from mid-thigh/knees up to the top of the head.",
"angle": "Slightly low angle to eye-level, emphasizing the subject's stature.",
"focal_length": "Portrait focal length, approximately 50mm to 85mm.",
"perspective": "Preserves strong three-dimensional depth between the subject and the background walls."
},
"lighting": {
"type": "Mixed lighting: Flash photography combined with ambient twilight.",
"key_light": "Direct, hard on-camera flash or strobe from the front-right, creating sharp shadows behind the subject and strong specular highlights on the satin fabric and oily skin.",
"ambient_light": "Cool, deep blue skylight from the evening sky (blue hour).",
"accent_light": "Warm tungsten glow from the background stru"
}
}
```

## Photorealistic Gym Selfie Prompt

> Fotogerçekçi selfie fotoğrafı üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_type": "photorealistic gym selfie",
  "main_composition": "rear three-quarter back view of a single young woman in a modern gym, dynamically posing with one leg raised high backward (flexibility stretch or playful kick), looking over her right shoulder with a subtle confident smile, one hand holding black fingerless weightlifting gloves, relaxed athletic stance emphasizing toned physique, dim overhead gym lighting with equipment visible in background",
  "subject": {
    "description": "beautiful young woman in her early 20s, attractive feminine features with light natural makeup (subtle blush, defined eyes, glossy lips), long straight light brown hair styled in a high ponytail with loose strands framing face, fair to tanned smooth skin with athletic toned hourglass figure and strong legs/glutes",
    "clothing": "fitted black long-sleeve crop top with small white heart logo on left sleeve and thumb holes, high-waisted short gray seamless athletic shorts/leggings with white brand text 'DFYNE' (or similar activewear logo) centered on back waistband, white athletic sneakers with black accents, black fingerless gym gloves held in hand",
    "details": "playful confident expression with slight smile and direct eye contact over shoulder, red manicured nails visible on glove hand, hair slightly tousled with natural movement, dynamic stretch pose with excellent flexibility and balance"
  },
  "environment": {
    "foreground": "light rubberized or padded gym floor with subtle texture",
    "midground": "woman centered in open gym space",
    "background": "modern gym interior with dim overhead fluorescent lighting, red plyometric soft boxes stacked on left with white branding, black heavy punching bag on right, equipment racks and weights visible, clean professional fitness studio atmosphere"
  },
  "lighting_and_atmosphere": "dim indoor gym lighting with cool overhead fluorescents creating soft shadows and subtle highlights on skin, hair, and glossy fabric, moody athletic vibe with high contrast on gray shorts and black top, energetic fitness motivation feel, photorealistic detail",
  "technical_quality": "highly detailed, sharp focus on subject with realistic fabric textures (seamless shorts shine, cotton crop top matte, glove leather), hair movement, skin glow, and sneaker details, 8k resolution, professional candid gym photography style with dynamic composition and natural motion in pose",
  "negative_prompt_suggestions": "blurry, deformed, extra limbs, frontal view, harsh overhead shadows, overexposed floor, underexposed face, low quality, cartoon, anime, text watermark, extra people, cluttered equipment in focus, static pose"
}
```

## Cinematic Fashion Contact Sheet Prompt (Red Dress)

> Fotogerçekçi, sinematik moda çekimi üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "generation_request": {
    "meta_data": {
      "tool": "NanoBanana Pro",
      "task_type": "photoreal_cinematic_fashion_contact_sheet",
      "version": "v1.0_RED_DRESS_INTIMATE_EDITORIAL_3x3_NO_TEXT",
      "priority": "highest"
    },

    "references": {
      "reference_image_1": {
        "source": "UPLOAD_REFERENCE_IMAGE (OPTIONAL)",
        "purpose": "FACE_IDENTITY_LOCK",
        "strict_lock": true,
        "face_similarity_priority": "MAX",
        "no_identity_blending": true,
        "no_beautify": true,
        "preserve_skin_texture": true,
        "preserve_facial_proportions": true
      }
    },

    "output_settings": {
      "aspect_ratio": "1:1",
      "resolution_target": "ultra_high_res",
      "render_style": "cinematic_fashion_editorial",
      "sharpness": "soft_cinematic_focus",
      "film_grain": "subtle_analog_35mm",
      "dynamic_range": "natural_not_hdr",
      "color_grade": "muted_warm_reds_dark_neutrals",
      "skin_rendering": "real_skin_microtexture_no_plastic"
    },

    "layout": {
      "type": "contact_sheet",
      "grid": "3x3",
      "spacing": "thin_clean_dividers",
      "panel_consistency": "same_subject_same_outfit_same_scene",
      "no_text_overlay": true
    },

    "camera": {
      "camera_type": "full_frame_cinema_camera",
      "lens": "50mm_and_85mm_mix",
      "aperture": "f1.8",
      "depth_of_field": "shallow",
      "focus_behavior": "eyes_priority_some_frames_soft_motion",
      "processing": "no_ai_sharpening_no_hdr"
    },

    "lighting": {
      "type": "low_key_cinematic_indoor_light",
      "source": "window_light_side_falloff",
      "contrast": "medium_to_low",
      "shadows": "soft_deep",
      "highlights": "controlled_skin_specular"
    },

    "wardrobe_and_styling": {
      "dress": "deep_red_silk_satin_slip_dress",
      "fabric_behavior": "fluid_realistic_drape_soft_specular",
      "straps": "thin_delicate",
      "overall_style": "intimate_high_fashion_editorial"
    },

    "hair_and_makeup": {
      "hair": "natural_loose_with_soft_bangs",
      "movement": "subtle_natural_motion",
      "makeup_style": "soft_editorial",
      "eyes": "natural_smoky_low_contrast",
      "lips": "muted_rose_nude",
      "skin_finish": "natural_luminous_real"
    },

    "posing_and_storytelling": {
      "poses": [
        "close_up_shoulder_touch",
        "mid_body_turning_away",
        "full_body_walking_away",
        "leaning_against_wall",
        "head_tilted_back_emotional",
        "eyes_closed_intimate",
        "soft_motion_blur_moment",
        "hands_touching_face",
        "dress_detail_closeup"
      ],
      "emotion": "introspective_sensual_vulnerable",
      "movement": "slow_natural_unposed"
    },

    "background": {
      "environment": "dark_interior_gallery_or_room",
      "colors": [
        "deep_red",
        "charcoal_gray",
        "dark_green"
      ],
      "texture": "matte_walls_soft_reflections",
      "distract"
```

## Authentic, Frantic Nightlife Selfie

> Fütüristik selfie fotoğrafı üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Sloane had been dancing for two hours straight in the warehouse space and needed a moment to breathe—and check her outfit. She stepped into the tiny, tiled bathroom, barely able to see through the neon haze. Pulling out her phone, she used the flash for lighting, not for the photo itself, catching herself mid-grimace as she adjusted her slicked-back hair. The photo is a frantic, authentic record of the peak of the night, sweat and all.
```

## Cinematic Evening Fashion Portrait with Identity Lock

> Fotogerçekçi, sinematik moda çekimi üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_type": "Cinematic Evening Fashion Portrait (Reference Character)",
  "style": [
    "ultra-realistic",
    "vogue editorial style",
    "low-key lighting",
    "cinematic atmosphere",
    "8K resolution"
  ],
  "subject": {
    "identity": "Use the same woman from the provided reference image",
    "consistency": [
      "maintain identical facial structure",
      "preserve skin tone and complexion",
      "match eye shape, nose, lips, and facial proportions",
      "retain hair color, texture, and length from reference"
    ],
    "age": "young adult (as inferred from reference image)",
    "pose": "standing elegantly by a floor-to-ceiling window, turning slightly over shoulder, one hand resting gently on glass",
    "expression": "captivating gaze, confident and sophisticated, soft relaxed mouth",
    "hair_accessories": "hair styled in loose glamour waves, diamond drop earrings catching the light"
  },
  "outfit": {
    "top": "sleek {argument name="dress color" default="midnight-black"} satin evening gown with a cowl neckline and thin straps",
    "bottom": "gown flows into a fitted silhouette with a subtle side slit",
    "accessories": [
      "minimalist silver bracelet",
      "black stiletto heels"
    ],
    "fit_guidance": "dress should drape fluidly and highlight the silhouette elegantly"
  },
  "environment": {
    "location": "upscale high-rise lounge at night",
    "background": "blurred city lights (bokeh effect) in deep blues and golds, reflection in glass, dark luxury interior",
    "lighting": "moody ambient city glow, cool blue backlight contrasting with warm soft key light on face"
  },
  "camera": {
    "shot_type": "three-quarter length portrait",
    "angle": "eye-level",
    "lens": "85mm f/1.8",
    "focus": "sharp focus on eyes, smooth background blur"
  },
  "color_palette": [
    "midnight blue",
    "black",
    "silver",
    "warm skin tones"
  ],
  "mood": "sophisticated, glamorous, mysterious, charismatic",
  "quality_tags": [
    "photorealistic",
    "luxurious fabric texture",
    "award-winning photography",
    "dramatic lighting",
    "identity-accurate"
  ],
  "reference_image_instructions": [
    "do not alter facial identity",
    "focus on photorealism",
    "maintain character likeness strictly"
  ]
}
```

## Photorealistic Historical Turkish Woman with Black Horse

> Fotogerçekçi, sinematik hayvan görseli üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "generation_request": {
    "meta_data": {
      "tool": "NanoBanana Pro",
      "task_type": "photoreal_historical_turkish_woman_with_black_horse",
      "version": "v1.0_TR_PERIOD_WOMAN_BLACK_HORSE_EN",
      "priority": "high"
    },
    "references": {
      "reference_image_1": {
        "source": "UPLOAD_REFERENCE_IMAGE (REQUIRED)",
        "purpose": "MAIN_SUBJECT_IDENTITY_AND_STYLE_LOCK",
        "strict_lock": true,
        "preserve_face_identity": true,
        "preserve_facial_proportions": true,
        "preserve_hairstyle_and_headpiece": true,
        "preserve_outfit_silhouette": true,
        "no_beautify_no_face_morph": true,
        "no_age_shift": true
      }
    },
    "output_settings": {
      "aspect_ratio": "match_reference",
      "orientation": "portrait",
      "resolution_target": "ultra_high_res",
      "render_style": "ultra_photoreal_cinematic_editorial",
      "sharpness": "crisp_but_natural",
      "film_grain": "subtle_analog",
      "color_grade": "warm_historical_natural"
    },
    "camera": {
      "camera_style": "cinematic portrait",
      "lens": "85mm",
      "aperture": "f/2.0",
      "shutter_speed": "1/250",
      "iso": 200,
      "white_balance": "daylight_warm"
    },
    "global_scene": {
      "setting": "historical Anatolian / late Ottoman inspired courtyard in front of a traditional wooden mansion, rustic balcony railings, soft greenery, authentic period atmosphere",
      "time_of_day": "late afternoon",
      "lighting": "soft directional natural light, gentle rim light, realistic shadows, no harsh highlights",
      "mood": "dignified, powerful, heritage, cinematic realism"
    },
    "subjects": {
      "primary_subject": {
        "type": "human",
        "description": "old-era Turkish woman (Anatolian / late Ottoman inspiration), keep identity 1:1 with the reference image, strong presence, calm confident expression",
        "wardrobe": "Turkish-blue / turquoise + earthy leather layers, authentic Anatolian/Ottoman embroidery motifs (Rumi + Hatayi floral + Seljuk geometric star), fur-trimmed shoulders, ornate headband with a central gemstone",
        "pose": "standing as in reference, squared shoulders, relaxed hands, upright posture",
        "placement": "center frame"
      },
      "secondary_subject": {
        "type": "horse",
        "description": "majestic {argument name="horse color" default="black"} horse, tall and muscular, glossy black coat with subtle sheen, well-groomed mane, elegant stance; Ottoman/Anatolian tack with tasteful brass/bronze metalwork, no modern accessories",
        "pose": "standing beside the woman, calm, head slightly turned toward camera, ears forward, noble expression",
        "placement": "slightly behind and to the woman's side, matching perspective and depth of field"
      }
    },
    "composition": {
      "framing": "medium-full portrait (knees to head) for the woman, include the horse head and upper body clearly, keep the reference framing as close "
    }
}
```

## Midnight Rooftop Fashion Portrait with Identity Preservation

> Fotogerçekçi, sinematik moda çekimi üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_type": "Midnight Rooftop Fashion Portrait (Reference Character)",
  "style": [
    "ultra-realistic",
    "high-fashion editorial",
    "dramatic low-light photography",
    "cinematic depth of field",
    "8K detail"
  ],
  "subject": {
    "identity": "Use the same woman from the provided reference image",
    "consistency": [
      "maintain identical facial structure",
      "preserve skin tone and complexion",
      "match eye shape, nose, lips, and facial proportions",
      "retain hair color, texture, and length from reference"
    ],
    "age": "young adult (as inferred from reference image)",
    "pose": "standing near a glass railing, one leg subtly forward, shoulders relaxed, confident stance",
    "expression": "soft, self-assured gaze with a hint of allure, consistent with reference personality",
    "hair_accessories": "sleek black sunglasses held loosely in one hand or tucked into hair"
  },
  "outfit": {
    "top": "black satin corset-style bodice with structured seams and a subtle sheen",
    "bottom": "high-waisted skirt with a thigh-high slit, flowing fabric that catches the night breeze",
    "accessories": [
      "delicate gold body chain tracing the waist and hip",
      "statement heels with minimalist straps",
      "minimal jewelry"
    ],
    "fit_guidance": "outfit should accentuate curves naturally while remaining elegant and realistic to the reference body shape"
  },
  "environment": {
    "location": "luxury rooftop lounge overlooking a city skyline",
    "background": "glowing city lights, blurred skyscrapers, glass and metal architectural elements",
    "lighting": "moody nighttime lighting with warm highlights on skin and cool ambient city glow"
  },
  "camera": {
    "shot_type": "three-quarter length portrait",
    "angle": "slightly low angle for added confidence and presence",
    "lens": "85mm portrait lens",
    "focus": "sharp focus on reference character, city lights rendered as soft bokeh"
  },
  "color_palette": [
    "deep black",
    "gold accents",
    "midnight blue",
    "warm skin tones"
  ],
  "mood": "seductive, confident, upscale nightlife glamour",
  "quality_tags": [
    "photorealistic",
    "high detail skin texture",
    "editorial fashion photography",
    "luxury aesthetic",
    "identity-accurate reference rendering"
  ],
  "reference_image_instructions": [
    "do not alter facial identity",
    "do not beautify or stylize beyond realism",
    "no face swapping or generic features",
    "prioritize likeness accuracy over aesthetic exaggeration"
  ]
}
```

## JSON Prompt for Cinematic Male Studio Portrait

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "scene": {
    "type": "studio",
    "environment": {
      "background_color": "midnight_navy_blue",
      "lighting": {
        "style": "low_key_directional",
        "quality": "soft_focused_spotlight",
        "contrast": "moody_cinematic"
      },
      "depth_of_field": "smooth_filmic_bokeh"
    }
  },
  "subject": {
    "identity": "male_matching_reference",
    "pose": "natural_relaxed_confidence",
    "expression": "composed_with_subtle_attitude",
    "wardrobe": {
      "style": "modern_street_luxury",
      "outerwear": "blue_denim_jacket_structured_fit",
      "innerwear": "charcoal_slim_tshirt",
      "bottomwear": "dark_tapered_trousers",
      "accessories": [
        "minimal_metal_watch"
      ],
      "aesthetic": "clean_effortless_cool"
    }
  },
  "camera": {
    "lens": "85mm_portrait_prime",
    "framing": "mid_torso_composition",
    "visual_tone": "cinematic_studio_drama"
  },
  "rendering": {
    "resolution": "ultra_high_definition",
    "realism_level": "hyper_realistic",
    "detail_priority": "sharp_subject_soft_background"
  }
}
```

## Cinematic Extreme Top-Down Skyscraper Portrait

> Sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt": "Cinematic film still, **extreme top-down MEDIUM shot**. The woman is positioned at the center of the frame, **looking directly up into the camera lens with intense eye contact**. Her figure is prominent and fills a significant portion of the frame. **Replicate the exact hairstyle, clothing, and accessories from the reference image faithfully.** She is sitting on the edge of the tallest skyscraper. The rooftop environment features rough concrete textures and chaotic steel structures. Far below, the blurred city buildings create a dizzying urban vertigo mood. **Dramatic warm natural daylight, high contrast, with sunlight reflecting in her eyes.** Muted industrial tones with visible film grain, Kodak Portra 800 aesthetic. Ultra-detailed, sharp focus on her face and eyes, 8K realism. --ar 3:4",
  "negative_prompt": "looking away, eyes closed, looking down, wide shot, tiny subject, person too small, changing hairstyle, different clothing, low quality, distorted face",
  "style": "high-fashion editorial, cinematic film still, analog film aesthetic",
  "camera": "Top-down medium shot, looking directly up at camera",
  "aspect_ratio": "3:4",
  "lighting": "natural daylight, high contrast, catchlights in eyes"
}
```

## Cinematic Fashion Portrait on Rainy Street

> Sinematik, fütüristik moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "render_goal": "Narrative cinematic fashion portrait",
  "subject": {
    "pose": "female walking, holding umbrella, relaxed stride",
    "expression": "playful confident smirk"
  },
  "wardrobe": "sleek navy trench coat with leather boots",
  "environment": {
    "location": "glossy wet city street",
    "props": "reflections on pavement, neon lights, raindrops"
  }
}
```

## Candid Lo-Fi Night Photo Editing Instruction

> Minimal fotoğraf üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "task": "photo_editing",
  "instruction": "Edit the photo according to the description without changing the face in the slightest. The face must remain 100% authentic and identical to the original.",
  "photo_style": {
    "type": "candid_smartphone_photo",
    "aspect_ratio": "3:4",
    "time": "night",
    "device": "low-end Android phone",
    "shooting_style": "handheld, rushed, imperfect",
    "quality": "realistic, unpolished"
  },
  "subject": {
    "gender": "female",
    "age_appearance": "early 20s",
    "ethnicity": "Indonesian",
    "expression": {
      "mood": "soft, youthful, naturally cute",
      "face": "relaxed",
      "lips": "gently closed",
      "eyes": "calm and warm",
      "smile": "none"
    },
    "vibe": [
      "girl-next-door",
      "young",
      "fresh",
      "everyday",
      "not model-like",
      "not glamorous",
      "not influencer",
      "not styled"
    ]
  },
  "pose_and_action": {
    "seating": "sitting casually",
    "moment": "unplanned, unposed",
    "hands": {
      "one_hand": "holding a glass of drink",
      "other_hand": "using phone"
    },
    "attention": "focused on her phone, unaware of camera"
  },
  "clothing_and_appearance": {
    "top": {
      "type": "plain long-sleeved top",
      "color": "White",
      "style": "simple, fitted, no patterns"
    },
    "hair": {
      "length": "waist-length",
      "color": "Platinum white",
      "texture": "smooth, straight, natural",
      "style": "flowing freely"
    },
    "skin": {
      "look": "clean, youthful, lightly smooth",
      "details": "subtle pores, mild natural variation",
      "health": "healthy and soft",
      "restrictions": [
        "no beauty filter",
        "no retouching",
        "no AI-polished skin",
        "no plastic look"
      ]
    }
  },
  "camera_angle_and_framing": {
    "angle": "slightly from the side and slightly behind",
    "perspective": "authentic candid",
    "framing": "medium-wide",
    "visibility": "upper body and part of table visible",
    "composition": "subject slightly smaller in frame, minor imbalance"
  },
  "lighting": {
    "type": "harsh and imperfect",
    "sources": [
      "rooftop café lights",
      "city street lights"
    ],
    "effects": [
      "uneven exposure",
      "blown highlights",
      "deep shadows",
      "imperfect white balance"
    ]
  },
  "focus_and_quality": {
    "focus": "slightly more on subject",
    "background_blur": "soft blur due to low light and camera limitations",
    "restrictions": [
      "not portrait mode blur",
      "not artificial bokeh"
    ],
    "artifacts": [
      "visible digital noise",
      "grain",
      "slight motion blur",
      "imperfect focus accuracy",
      "limited dynamic range"
    ]
  },
  "background": {
    "location": "Jakarta rooftop café",
    "elements": [
      "tables",
      "railing",
      "other people casually visible",
      "distant Jakart"
    ]
  }
}
```

## Hyper-Detailed Arctic Cinematic Portrait

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "project_metadata": {
    "output_format": "RAW_Photography",
    "version": "3.0_High_Fidelity",
    "aspect_ratio": "3:4",
    "style_preset": "Cinematic_Portrait"
  },
  "subject_definition": {
    "identity": {
      "biometrics": {
        "gender": "Female",
        "apparent_age": "20-25",
        "ethnicity_profile": "Northern European"
      },
      "face_mapping": {
        "eyes": { "iris_color": "Crystal Blue", "expression": "Intense, direct" },
        "skin": { 
          "texture_type": "Hyper-detailed dermis",
          "imperfections": ["Freckles", "Cold-induced flushing"],
          "moisture_level": "Slightly damp from snow"
        },
        "hair": {
          "base_color": "Blonde",
          "state": "Messy/Wind-swept",
          "interaction": "Tucked under goggle strap with wisps framing face"
        }
      }
    },
    "styling_layers": {
      "layer_0_skin": "Natural pink lips, unadorned",
      "layer_1_base": {
        "item": "Knit Turtleneck",
        "color": "Black",
        "texture": "Vertical ribbing"
      },
      "layer_2_outer": {
        "item": "Parka/Coat",
        "accent": "Black faux fur collar",
        "interaction": "Snow-dusted"
      },
      "accessories": {
        "item": "Ski Goggles",
        "frame": "Tan Matte",
        "lens": "Brown Mirror Finish",
        "placement": "Forehead"
      }
    }
  },
  "environment_simulation": {
    "geography": {
      "primary_location": "Alpine mountain slope",
      "background_elements": ["Snow-capped peaks", "Basalt rock outcrops"],
      "depth_mapping": "Extreme bokeh/background blur"
    },
    "particle_effects": {
      "type": "Fresh powder snow",
      "placement": ["Fur collar fibers", "Hair strands", "Goggle edges"]
    },
    "lighting_engine": {
      "source": "Overcast daylight",
      "diffusion": "High (soft shadows)",
      "color_temp": "6500k (Cool winter tones)",
      "highlights": "Reflective glints on snow crystals and goggles"
    }
  },
  "optical_parameters": {
    "camera_specs": {
      "lens_type": "85mm Prime",
      "aperture": "f/1.8",
      "shot_distance": "Close-up (CU)",
      "focus_priority": "Iris of the eyes"
    },
    "render_passes": [
      "Subsurface scattering (skin)",
      "Micro-displacement (knit texture)",
      "Volumetric cold air haze",
      "Individual follicle rendering"
    ],
    "mood_profile": ["Serene", "Arctic", "Exploration", "High-Contrast"]
  }
}
```

## Ultra-Realistic Café Portrait with Identity Lock

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Create an ultra-realistic, high-end lifestyle portrait of one adult subject, captured in a calm, elegant, modern café environment. The subject is seated casually inside a circular wooden frame embedded with warm LED rim lighting, surrounded by lush green foliage and soft floral decor. The pose is relaxed and natural: one leg crossed over the other, body slightly angled, shoulders relaxed, hands resting naturally while holding a small bouquet of fresh flowers. Overall mood is warm, clean, elegant, youthful, and approachable — pure realism only. No stylization, no fantasy, no cinematic exaggeration.

Use my uploaded face image as the ONLY facial identity reference

Maintain 100% facial accuracy: exact bone structure, eye shape, eyelid fold, eyebrow shape, nose bridge and tip, lip shape, jawline, chin, cheek volume, hairline, and facial proportions

Identity must remain perfectly consistent from all angles (front, 3/4, side, seated pose, slight head tilt)

No face blending, no beautification, no symmetry correction

No AI face drift

Preserve real skin texture: pores, fine lines, natural imperfections

Expression: soft, natural smile, relaxed and genuine

Soft pastel long-sleeve knit top ({argument name="top color" default="dusty pink / muted rose tone"})

High-waisted, straight-fit {argument name="bottom color" default="beige or cream"} trousers

Clean white chunky sneakers

Minimal accessories only (simple earrings, smartwatch or minimal wrist accessory)

Hair neatly styled, natural, pulled back or softly tied

Natural makeup: realistic skin tones, no heavy retouching

Modern café or lifestyle studio interior

Circular wooden structure with embedded warm LED light ring

Green plants and floral arrangements integrated into the frame

Soft bokeh background with warm ambient lighting

Clean, uncluttered setting with depth and realism

Full-body or 3/4 body vertical portrait

Eye-level camera angle

50mm–85mm lens look

Natural perspective, no distortion

Subject centered within the circular frame

Shallow depth of field, background softly blurred

Soft, warm, diffused lighting

LED rim light gently outlining the circular frame

Even facial illumination with natural shadow falloff

No harsh highlights, no blown whites

Realistic skin reflections and depth

Negative prompt:

No stylization

No cinematic color grading

No beauty filters

No smooth or plastic skin

No exaggerated proportions

No painterly or illustrated look

No artificial glow

No face morphing or identity shift

Ultra-photorealistic

Editorial lifestyle photography quality

Natural colors, true-to-life skin tones

Identity remains unchanged and accurate from every angle
```

## Surreal Pizza Landscapes and Cyberpunk Cars

> Fotogerçekçi, sinematik manzara üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "Objective": "Create a surreal, hyper-detailed fantasy world where pizza becomes an integral part of landscapes and technology",
  "Concept": "Imaginative surrealism blending photorealistic food textures with cinematic fantasy environments",
  "Scenes": [
    {
      "SceneName": "Pizza Coastline Mountain Road",
      "SceneDescription": {
        "Environment": "Dramatic coastal cliffs overlooking the ocean",
        "PrimaryStructure": "A giant pepperoni pizza forming a winding mountain road",
        "WorldIntegration": {
          "Cheese": "Melted cheese forming the roadway surface",
          "Toppings": "Pepperoni slices and basil leaves acting as traffic islands and terrain features"
        },
        "ScaleElements": {
          "Vehicles": "Tiny cars driving across the pizza road",
          "ScaleContrast": "Massive pizza landscape versus miniature vehicles"
        }
      },
      "LightingAndMood": {
        "TimeOfDay": "Golden hour",
        "Lighting": "Warm coastal sunlight with long shadows",
        "Mood": "Whimsical, epic, playful wonder"
      },
      "Composition": {
        "Camera": "Cinematic wide-angle view",
        "Perspective": "Elevated, sweeping landscape shot",
        "DepthOfField": "Moderate depth with foreground and background clarity"
      }
    },
    {
      "SceneName": "Pizza Futuristic Car",
      "SceneDescription": {
        "Environment": "Rainy neon-lit cyberpunk city street at night",
        "PrimarySubject": "A pizza slice transformed into a futuristic car",
        "DesignDetails": {
          "Body": "Pizza crust and melted cheese forming aerodynamic shape",
          "Toppings": "Pepperoni and basil integrated into vehicle design",
          "Wheels": "Realistic rubber tires attached to the pizza vehicle"
        },
        "Motion": "Speeding through the street with dynamic motion blur"
      },
      "LightingAndMood": {
        "TimeOfDay": "Night",
        "Lighting": "Moody cyberpunk neon lights in red, teal, and magenta",
        "Atmosphere": "Rain, mist, reflections on wet asphalt",
        "Mood": "Energetic, futuristic, playful surrealism"
      },
      "Composition": {
        "Camera": "Low-angle wide shot",
        "Perspective": "Dynamic chase-style framing",
        "DepthOfField": "Shallow depth of field with background bokeh"
      }
    }
  ],
  "ArtDirection": {
    "Style": "Playful yet photorealistic surrealism",
    "TextureQuality": {
      "Food": "Ultra-realistic pizza textures, visible oil sheen, stretchy melted cheese",
      "Environment": "High-detail rocks, asphalt, rain droplets, reflections"
    },
    "RealismBalance": "Photorealistic materials combined with impossible scale and concepts"
  },
  "VisualStyle": {
    "Resolution": "8K ultra-high detail",
    "ColorGrading": "Cinematic contrast with warm coastal tones and cool neon city tones",
    "Depth": "Strong sense of scale and dimensionality"
  },
  "Mood": ""
}
```

## Ruri and Chiikawa Scenario

> Karakter görseli üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Create a photo of Ruri pushing a woman with a Chiikawa face onto a bed and trying to kiss her.
```

## Cinematic Close-up Portrait in Alpine Environment

> Sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "project_metadata": {
    "output_format": "RAW_Photography",
    "version": "3.0_High_Fidelity",
    "aspect_ratio": "3:4",
    "style_preset": "Cinematic_Portrait"
  },
  "subject_definition": {
    "identity": {
      "biometrics": {
        "gender": "Female",
        "apparent_age": "20-25",
        "ethnicity_profile": "Northern European"
      },
      "face_mapping": {
        "eyes": { "iris_color": "Crystal Blue", "expression": "Intense, direct" },
        "skin": { 
          "texture_type": "Hyper-detailed dermis",
          "imperfections": ["Freckles", "Cold-induced flushing"],
          "moisture_level": "Slightly damp from snow"
        },
        "hair": {
          "base_color": "{argument name="hair color" default="Blonde"}",
          "state": "Messy/Wind-swept",
          "interaction": "Tucked under goggle strap with wisps framing face"
        }
      }
    },
    "styling_layers": {
      "layer_0_skin": "Natural pink lips, unadorned",
      "layer_1_base": {
        "item": "Knit Turtleneck",
        "color": "Tan",
        "texture": "Vertical ribbing"
      },
      "layer_2_outer": {
        "item": "Parka/Coat",
        "accent": "Brown faux fur collar",
        "interaction": "Snow-dusted"
      },
      "accessories": {
        "item": "Ski Goggles",
        "frame": "{argument name="goggle frame color" default="Tan Matte"}",
        "lens": "Brown Mirror Finish",
        "placement": "Forehead"
      }
    }
  },
  "environment_simulation": {
    "geography": {
      "primary_location": "Alpine mountain slope",
      "background_elements": ["Snow-capped peaks", "Basalt rock outcrops"],
      "depth_mapping": "Extreme bokeh/background blur"
    },
    "particle_effects": {
      "type": "Fresh powder snow",
      "placement": ["Fur collar fibers", "Hair strands", "Goggle edges"]
    },
    "lighting_engine": {
      "source": "Overcast daylight",
      "diffusion": "High (soft shadows)",
      "color_temp": "6500k (Cool winter tones)",
      "highlights": "Reflective glints on snow crystals and goggles"
    }
  },
  "optical_parameters": {
    "camera_specs": {
      "lens_type": "85mm Prime",
      "aperture": "f/1.8",
      "shot_distance": "Close-up (CU)",
      "focus_priority": "Iris of the eyes"
    },
    "render_passes": [
      "Subsurface scattering (skin)",
      "Micro-displacement (knit texture)",
      "Volumetric cold air haze",
      "Individual follicle rendering"
    ],
    "mood_profile": ["Serene", "Arctic", "Exploration", "High-Contrast"]
  }
}
```

## Tender Portrait of Woman Nuzzling a Kitten

> Fotogerçekçi, lüks portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_type": "photorealistic_portrait",
  "subject_details": {
    "demographics": "Young woman with light skin tone",
    "hair": "Long, straight, light brown hair with blonde highlights, falling over shoulders",
    "attire": "Black ribbed sleeveless crop top, black pants/shorts (waistband visible)",
    "body_modifications": "Silver belly button piercing (navel ring), small nose piercing",
    "pose": "Sitting on a bed, holding a kitten up to her face, nuzzling/kissing the kitten's side, profile view of the woman's face"
  },
  "animal_details": {
    "species": "Cat",
    "age": "Kitten (very young)",
    "color": "{argument name="kitten color" default="Ginger / Orange Tabby"} with white chest",
    "eye_color": "Blue",
    "pose": "Held in hands, paws suspended in air, looking slightly upward and away"
  },
  "environment": {
    "setting": "Bedroom",
    "background": "Large, plush, diamond-tufted velvet headboard in champagne/silver color with crystal buttons",
    "foreground": "White bed sheets and bedding"
  },
  "lighting_and_atmosphere": {
    "lighting_style": "Soft indoor lighting, slight studio flash feel",
    "shadows": "Soft shadows, even illumination on face",
    "mood": "Tender, affectionate, cute, cozy"
  },
  "technical_parameters": {
    "aspect_ratio": "3:4",
    "resolution": "8k",
    "focus": "Sharp focus on the kitten and woman's face",
    "texture_quality": "High detail on hair strands, kitten fur, and velvet fabric texture"
  }
}
```

## Lo-Fi Gym Mirror Selfie Prompt

> Minimal selfie fotoğrafı üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "scene": {
    "type": "commercial gym interior",
    "capture_style": "mirror selfie",
    "camera": "smartphone front camera",
    "aesthetic": "raw, candid, lo-fi realism"
  },

  "subject": {
    "character": "same as reference image",

    "body": {
      "build": "athletic with feminine curves",
      "legs": "toned, strong thighs and hips",
      "proportions": "natural, realistic"
    },

    "pose": {
      "position": "standing inside squat rack",
      "stance": "one knee slightly bent",
      "hips": "angled forward",
      "interaction": "leaning casually against barbell",
      "energy": "confident, relaxed, unposed"
    },

    "appearance": {
      "face": {
        "features": "exact same facial structure as reference image",
        "expression": "relaxed, confident, casual",
        "makeup": "minimal, gym-appropriate",
        "skin": "realistic texture, no smoothing"
      },
      "hair": {
        "color": "same as reference image",
        "style": "natural, worn down or loosely styled",
        "state": "slightly messy, mid-workout feel"
      }
    },

    "outfit": {
      "top": {
        "type": "tank top",
        "color": "black",
        "neckline": "deep neckline",
        "fit": "fitted athletic"
      },
      "bottom": {
        "type": "high-waisted workout shorts",
        "color": "olive green",
        "fit": "snug, functional"
      },
      "footwear": {
        "socks": "white crew socks",
        "shoes": "white trainers"
      }
    }
  },

  "environment": {
    "foreground": "squat rack and barbell",
    "midground": "subject reflected in mirror",
    "background": {
      "elements": [
        "metal gym racks",
        "weight machines",
        "rubber gym flooring",
        "other gym-goers blurred"
      ],
      "architecture": "high industrial ceiling with exposed beams",
      "lighting": "warm overhead gym lights"
    }
  },

  "camera_style": {
    "lens": "smartphone front camera",
    "distortion": "slight wide-angle distortion",
    "focus": "imperfect, slightly soft",
    "resolution": "low to medium",
    "artifacts": [
      "compression artifacts",
      "mild blur",
      "digital noise",
      "film grain"
    ]
  },
  "lighting": {
    "type": "uneven indoor gym lighting",
    "color_cast": "slightly warm",
    "quality": "non-cinematic, practical lighting"
  },

  "mood_and_style": {
    "vibe": "casual, confident, candid",
    "aesthetic": "modern lo-fi gym selfie",
    "authenticity": "looks like a real mirror selfie posted online"
  },

  "negative_prompt": [
    "ultra-high resolution",
    "professional photoshoot",
    "cinematic lighting",
    "studio polish",
    "flawless skin",
    "exaggerated curves",
    "plastic look",
    "studio background",
    "cartoon",
    "illustration",
    "text",
    "watermark",
    "celebrity likeness",
    "identity drift"
  ],

  "critical_req"
}
```

## Gemini Nano Banana Pro Prompt for Reflective Self-Improvement

> Görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Mirror says keep going… 💪
```

## Timeless 1920s-Inspired Studio Editorial

> Fotogerçekçi, sinematik fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
"project": "MPNB — Studio Editorial",
"version": "1.2",
"style_intent": "Cinematic, high-fashion editorial, photorealistic with controlled imperfections",
"era": "Early 20th century inspired (Mata Hari–era influence, timeless studio reinterpretation)",
"scene": {
"location": "Studio setting with theatrical elegance",
"environment": {
"background": "Minimalist dark backdrop with subtle tonal gradients",
"atmosphere": "Refined, intimate, controlled studio ambiance"
}
},
"subject": {
"type": "Woman",
"age": "early 20s",
"appearance": {
"skin": "Natural tone, realistic texture, softly glowing under studio lights",
"hair": {
"color": "Dark",
"style": "Lush, voluminous hair with elegant waves, rich density and movement"
}
},
"wardrobe": {
"outfit": "Elegant early-20th-century–inspired evening attire, sensual but refined, revealing the legs while remaining tasteful and editorial",
"fabric": "Silk or satin with soft sheen and fluid drape",
"accessories": {
"necklace": "Silver necklace with a diver-heart–shaped pendant set with a vivid green gemstone, elegant proportions, softly reflecting studio light",
"bracelets": "One or more refined silver bracelets on the wrist, polished finish, subtle highlights enhancing hand gestures"
}
},
"pose": {
"seating": "Sitting on a refined chair with sculptural lines",
"leg_position": "Legs crossed elegantly, fully visible, confident and intentionally sensual",
"upper_body": "Torso upright yet relaxed, shoulders open",
"arm_position": "One arm resting naturally, the other holding a glass of wine",
"gesture": "Wine glass held with effortless control, fingers relaxed, bracelets subtly catching the light",
"body_language": "Very confident, deliberately sexy, self-possessed"
},
"expression": {
"gaze": "Directly at the camera",
"smile": "Mona Lisa–like charm — discreet, subtle, yet unmistakably present",
"emotion": "Calm confidence, quiet power, magnetic allure"
}
},
"cinematography": {
"camera": {
"shot_type": "Medium-full body studio portrait",
"angle": "Eye-level to slightly low angle",
"lens": "85mm prime",
"depth_of_field": "Shallow, strong subject separation from background"
},
"lighting": {
"setup": "Professional studio lighting",
"key_light": "Soft directional key light sculpting face, legs, and jewelry",
"fill_light": "Controlled low fill for depth",
"rim_light": "Subtle rim light accentuating hair volume and metallic highlights",
"contrast": "Elegant high-contrast with smooth tonal transitions"
}
},
"aesthetic_details": {
"color_palette": "Deep blacks, warm skin tones, silver highlights, emerald-green gemstone accents, dark wine reds",
"texture_enhancements": "Fine film grain, fabric micro-texture, glass reflections, gemstone light refraction",
"imperfections": "Natural skin detail, slight asymmetry in pose, gentle light falloff"
},
"mood": "Seductive, powerful, composed, timeless, quietly intoxicating",
"quality_targets": {
"res
```

## Vertical Cinematic Arctic Portrait (Tan/Brown Palette)

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "project_metadata": {
    "output_format": "RAW_Photography",
    "version": "3.0_High_Fidelity",
    "aspect_ratio": "9:16",
    "style_preset": "Cinematic_Portrait"
  },
  "subject_definition": {
    "identity": {
      "biometrics": {
        "gender": "Female",
        "apparent_age": "20-25",
        "ethnicity_profile": "Northern European"
      },
      "face_mapping": {
        "eyes": { "iris_color": "Crystal Blue", "expression": "Intense, direct" },
        "skin": { 
          "texture_type": "Hyper-detailed dermis",
          "imperfections": ["Freckles", "Cold-induced flushing"],
          "moisture_level": "Slightly damp from snow"
        },
        "hair": {
          "base_color": "Blonde",
          "state": "Messy/Wind-swept",
          "interaction": "Tucked under goggle strap with wisps framing face"
        }
      }
    },
    "styling_layers": {
      "layer_0_skin": "Natural pink lips, unadorned",
      "layer_1_base": {
        "item": "Knit Turtleneck",
        "color": "Tan",
        "texture": "Vertical ribbing"
      },
      "layer_2_outer": {
        "item": "Parka/Coat",
        "accent": "Brown faux fur collar",
        "interaction": "Snow-dusted"
      },
      "accessories": {
        "item": "Ski Goggles",
        "frame": "Tan Matte",
        "lens": "Brown Mirror Finish",
        "placement": "Forehead"
      }
    }
  },
  "environment_simulation": {
    "geography": {
      "primary_location": "Alpine mountain slope",
      "background_elements": ["Snow-capped peaks", "Basalt rock outcrops"],
      "depth_mapping": "Extreme bokeh/background blur"
    },
    "particle_effects": {
      "type": "Fresh powder snow",
      "placement": ["Fur collar fibers", "Hair strands", "Goggle edges"]
    },
    "lighting_engine": {
      "source": "Overcast daylight",
      "diffusion": "High (soft shadows)",
      "color_temp": "6500k (Cool winter tones)",
      "highlights": "Reflective glints on snow crystals and goggles"
    }
  },
  "optical_parameters": {
    "camera_specs": {
      "lens_type": "85mm Prime",
      "aperture": "f/1.8",
      "shot_distance": "Close-up (CU)",
      "focus_priority": "Iris of the eyes"
    },
    "render_passes": [
      "Subsurface scattering (skin)",
      "Micro-displacement (knit texture)",
      "Volumetric cold air haze",
      "Individual follicle rendering"
    ],
    "mood_profile": ["Serene", "Arctic", "Exploration", "High-Contrast"]
  }
}
```

## Soft Girl Era Summer Park Portrait

> Fotogerçekçi portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
gorgeous 19-21 year old blonde girl, very long silky straight platinum hair, innocent beautiful face, big dreamy blue eyes, long lashes, light freckles, soft blush, lovely gentle smile, {argument name="top color" default="red"} cold-shoulder fitted ribbed top with lace details and tiny bow, showing cleavage, grey comfy joggers, sitting casually on grass in bright summer park, golden sunlight, bokeh, soft dreamy atmosphere, ultra realistic, highly detailed skin texture, professional photography, 8k
```

## Structured JSON Prompt for Floor Balance Yoga Photography

> Sinematik, minimal fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "content_goal" 
 "viral floor balance fitness post",
  "image_type":
 "floor balance yoga photography",
  "visual_style":
 "clean cinematic fitness editorial",
  "pose_concept": {
    "pose_name": 
"floor balance pose",
    "pose_type": 
"static balance on floor",
    "difficulty_level":
 "advanced control and stability",
    "motion_state": 
"perfectly still, controlled hold"
  },
  "subject": {
    "description": 
"athletic feminine body performing a floor balance yoga pose",
    "physique": 
"lean, flexible, strong core",
    "body_control": "high balance precision",
    "body_language":
 "calm, confident, grounded"
  },
  "pose_details": {
    "base_support": 
"hands or forearms grounded firmly on the floor",
    "leg_position": 
"one or both legs lifted or extended with balance",
    "spine_alignment": 
"elongated spine with controlled arch or neutral line",
    "core_engagement": 
"tight core visibly supporting balance",
    "balance_quality": 
"stable, effortless, graceful"
  },
  "facial_details": {
    "expression":
 "calm focus with inner strength",
    "eyes": "soft, steady gaze",
    "micro_details":
 "relaxed jaw, composed facial muscles"
  },
  "wardrobe": {
    "clothing": "professional yoga or athletic wear",
    "fit": "body-hugging to show form and alignment",
    "fabric": "stretch breathable performance fabric",
    "color_tones": "soft neutral or earthy tones"
  },
  "environment": {
    "location": "minimal yoga studio or clean indoor space",
    "floor": "mat or smooth studio floor",
    "background": "plain or softly textured backdrop",
    "atmosphere": "peaceful, focused, distraction-free"
  },
  "lighting": {
    "type": "soft studio lighting",
    "quality": "balanced and natural",
    "direction": "side lighting to define muscles gently",
    "effect": "enhanced depth without harsh shadows"
  },
  "camera_details": {
    "angle": "eye-level or slightly low for balance emphasis",
    "framing": "full-body or three-quarter body",
    "focus": "sharp subject clarity",
    "realism": "high-end editorial realism"
  },
  "color_palette": {
    "primary_colors": ["warm neutrals", "natural skin tones"],
    "contrast_level": "medium",
    "mood": "serene, strong, elegant"
  },
  "emotional_impact": {
    "viewer_reaction": "calm admiration and inspiration",
    "message": "true strength is balance and control"
  },
  "quality_control": {
    "detail_level": "high-definition body alignment",
    "pose_accuracy": "yoga-anatomy correct",
    "ai_artifacts": "none",
    "professional_finish": "editorial-grade"
  },
  "intended_use": {
    "primary": "viral floor balance post on X",
    "secondary": "yoga branding, wellness inspiration"
  }
}
```

## Ultra Photorealistic Night Portrait of a Young Woman at a Luxury Resort

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_type": "Ultra Photorealistic Night Portrait",
  "subject": {
    "description": "Young woman with a slim, curvy figure",
    "hair": "{argument name="hair style" default="Long, sleek, straight platinum blonde hair reaching down to the lower back"}",
    "face": "Soft glamorous makeup, neutral tones, nude lipstick, defined eyebrows, looking directly at the camera over the shoulder",
    "skin": "Fair complexion, highly detailed skin texture, realistic pores, slight sheen from flash lighting"
  },
  "clothing": {
    "outfit": "{argument name="outfit description" default="Black form-fitting maxi dress, backless design with thin strappy details across the mid-back, hugging the silhouette"}",
    "accessories": "Silver diamond tennis bracelet on the left wrist",
    "style": "Elegant evening wear, resort glam"
  },
  "pose": {
    "stance": "Standing 3/4 turned away from the camera showing the back and side profile",
    "head_position": "Turned over the left shoulder to face the viewer",
    "arms": "Left arm hanging naturally by the side, right hand slightly pulling the dress fabric"
  },
  "environment": {
    "setting": "Outdoor luxury resort walkway at night",
    "ground": "Paved stone pathway with steps",
    "background_elements": "Dark tropical foliage, palm trees silhouetted against the night sky",
    "atmosphere": "Exclusive vacation vibe, warm tropical night"
  },
  "lighting": {
    "style": "Direct flash photography aesthetic",
    "foreground_light": "Bright, cool-toned flash illuminating the subject clearly against the dark background",
    "background_light": "Warm bokeh string lights (bistro lights) hanging in the distance, low-level garden lanterns emitting a golden glow on the ground"
  },
  "camera_settings": {
    "type": "DSLR or High-end Mirrorless",
    "lens": "35mm or 50mm portrait lens",
    "aperture": "f/2.8 (creating soft background blur/bokeh)",
    "shutter_speed": "1/60s",
    "iso": "800",
    "resolution": "8k, UHD",
    "quality": "Raw photo, hyper-realistic, sharp focus on subject, cinematic lighting"
  },
  "mood": "Sultry, elegant, confident, high-end nightlife, cinematic"
}
```

## Structured JSON Prompt for Arctic Cinematic Portrait

> Sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "project_metadata": {
    "output_format": "RAW_Photography",
    "version": "3.0_High_Fidelity",
    "aspect_ratio": "3:4",
    "style_preset": "Cinematic_Portrait"
  },
  "subject_definition": {
    "identity": {
      "biometrics": {
        "gender": "Female",
        "apparent_age": "20-25",
        "ethnicity_profile": "Northern European"
      },
      "face_mapping": {
        "eyes": { "iris_color": "Crystal Blue", "expression": "Intense, direct" },
        "skin": { 
          "texture_type": "Hyper-detailed dermis",
          "imperfections": ["Freckles", "Cold-induced flushing"],
          "moisture_level": "Slightly damp from snow"
        },
        "hair": {
          "base_color": "Blonde",
          "state": "Messy/Wind-swept",
          "interaction": "Tucked under goggle strap with wisps framing face"
        }
      }
    },
    "styling_layers": {
      "layer_0_skin": "Natural pink lips, unadorned",
      "layer_1_base": {
        "item": "Knit Turtleneck",
        "color": "Tan",
        "texture": "Vertical ribbing"
      },
      "layer_2_outer": {
        "item": "Parka/Coat",
        "accent": "Brown faux fur collar",
        "interaction": "Snow-dusted"
      },
      "accessories": {
        "item": "Ski Goggles",
        "frame": "Tan Matte",
        "lens": "Brown Mirror Finish",
        "placement": "Forehead"
      }
    }
  },
  "environment_simulation": {
    "geography": {
      "primary_location": "Alpine mountain slope",
      "background_elements": ["Snow-capped peaks", "Basalt rock outcrops"],
      "depth_mapping": "Extreme bokeh/background blur"
    },
    "particle_effects": {
      "type": "Fresh powder snow",
      "placement": ["Fur collar fibers", "Hair strands", "Goggle edges"]
    },
    "lighting_engine": {
      "source": "Overcast daylight",
      "diffusion": "High (soft shadows)",
      "color_temp": "6500k (Cool winter tones)",
      "highlights": "Reflective glints on snow crystals and goggles"
    }
  },
  "optical_parameters": {
    "camera_specs": {
      "lens_type": "85mm Prime",
      "aperture": "f/1.8",
      "shot_distance": "Close-up (CU)",
      "focus_priority": "Iris of the eyes"
    },
    "render_passes": [
      "Subsurface scattering (skin)",
      "Micro-displacement (knit texture)",
      "Volumetric cold air haze",
      "Individual follicle rendering"
    ],
    "mood_profile": ["Serene", "Arctic", "Exploration", "High-Contrast"]
  }
}
```

## Puri-kura Style Processing and Drawn Wings Test

> Fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Nano Banana Pro might find 'drawn wings' difficult, but 'add Puri-kura style processing' was successful.
```

## Opulent Café Portrait with Voluminous Hair

> Minimal portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "subject": {
    "description": "Young male subject seated at a dark wooden table, leaning forward with left elbow resting on the table and left hand supporting the chin/jawline. Posture is relaxed and confident.",
    "age": "Early 20s (approx. 19-23)",
    "expression": "Subtle, confident smirk with a closed mouth; eyes looking directly at the camera with a soft, engaging gaze.",
    "hair": {
      "color": "Dark brown",
      "style": "Thick, wavy texture with significant volume on top ('fluffy' style), messy fringe falling over the forehead, shorter sides."
    },
    "clothing": {
      "top": {
        "type": "Pullover Hoodie",
        "color": "Solid Black",
        "details": "Heavyweight cotton fabric, relaxed fit, hood resting flat on back, long sleeves."
      },
      "bottom": {
        "type": "Trousers/Sweatpants",
        "color": "Grey",
        "details": "Only upper thigh visible, soft fabric texture."
      }
    },
    "face": {
      "preserve_original": true,
      "makeup": "None visible, natural skin texture, clean-shaven defined jawline."
    },
    "body_modifications": {
      "tattoos": "Black ink tattoo visible on the back of the left hand, extending slightly towards the wrist (design indistinct due to angle)."
    }
  },
  "photography": {
    "camera_style": "High-quality smartphone portrait",
    "angle": "Eye-level, slightly close proximity",
    "shot_type": "Medium shot (waist-up)",
    "aspect_ratio": "Vertical (approx 3:4)",
    "texture": "Warm color temperature, slight digital grain in shadows, soft focus on the deep background."
  },
  "background": {
    "setting": "Grand historic European café interior (resembling Belle Époque or Baroque architecture).",
    "wall_color": "Teal/Green ceiling panels with extensive Gold trim",
    "elements": [
      "High arched ceilings with gold leaf detailing",
      "Multiple ornate crystal chandeliers emitting warm light",
      "Marble columns with gilded capitals",
      "Dark wooden furniture",
      "Brown paper takeout bag on the table to the left",
      "Small table stand with QR code/menu"
    ],
    "atmosphere": "Opulent, cozy, historic, warm ambient dining.",
    "lighting": "Warm artificial indoor lighting provided by chandeliers and wall sconels, creating soft ambient illumination on the subject's face."
  }
}
```

## Cinematic Black-and-White Editorial Fashion Prompt

> Sinematik, minimal moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Create a cinematic black‑and‑white editorial fashion photograph featuring a young woman sitting confidently on a simple wooden stool in an open, slightly wild grassy field, with a powerful black horse standing closely behind her. She holds the horse’s reins loosely in one hand, exuding quiet control. The woman wears a dark oversized luxury blazer, straight‑cut trousers, leather boots, minimal jewelry, sunglasses, and has her head slightly tilted down with a calm, introspective, dominant yet relaxed expression.

Use a minimalist composition with strong negative space, high‑contrast monochrome tones, and soft natural daylight. Apply a shallow depth of field to blur the empty rural landscape (no buildings, only textured grass with distant blur). Capture an editorial luxury fashion vibe with a moody, poetic atmosphere, sharp details, subtle film grain texture, and dramatic shadows in a Vogue‑style photography style. Shoot with an 85mm lens for cinematic realism.
```

## Photorealistic Beach Portrait with Curvy Subject

> Fotogerçekçi, minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_type": "Realistic Beach Portrait",
  "subject": {
    "demographics": "Young adult woman",
    "appearance": {
      "skin": "Fair to warm natural complexion with smooth texture",
      "hair": "Long natural blonde loose waves",
      "face": "Soft feminine facial features, natural eyebrows, subtle makeup, calm neutral expression, direct gaze toward camera",
      "body": "Curvy feminine figure with natural proportions"
    },
    "pose": {
      "position": "Standing",
      "hands": "Both hands raised, gently holding hair behind the head",
      "posture": "Relaxed and confident"
    }
  },
  "clothing": {
    "outfit_type": "Beachwear / Bikini",
    "top": "White textured halter-style crop bikini top with deep V neckline and front tie detail",
    "bottom": "White textured bikini bottoms, minimal design",
    "fabric": "Lightweight, slightly crinkled fabric with soft natural folds"
  },
  "environment": {
    "location": "Tropical beach",
    "background": "Soft sandy shoreline with shallow water, lush green tropical trees and palm leaves",
    "atmosphere": "Calm, serene, natural"
  },
  "lighting": {
    "type": "Natural daylight",
    "quality": "Soft, diffused sunlight",
    "shadows": "Gentle shadows enhancing natural contours"
  },
  "camera": {
    "angle": "Eye-level",
    "framing": "Mid-to-full body portrait",
    "focus": "Sharp focus on subject with softly blurred background",
    "lens_style": "Professional portrait photography"
  },
  "image_quality": {
    "resolution": "Ultra high resolution",
    "style": "Photorealistic",
    "details": "High texture detail on skin, fabric, and environment",
    "color_grading": "Natural tones with soft contrast"
  },
  "mood": "Natural, confident, relaxed beach aesthetic",
  "negative_prompt": [
    "cartoon",
    "anime",
    "illustration",
    "over-saturated colors",
    "harsh lighting",
    "distorted anatomy",
    "blurred face",
    "unnatural skin texture"
  ]
}
```

## 4-Panel Collage Portrait with Flash

> Kolaj üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_request": {
    "format": "4-panel collage",
    "style": "Realistic portrait",
    "perspective": "High-angle shot, close to face",
    "constraints": "Face must be 100% identical across all panels",
    "subject": {
      "appearance": "Beautiful young woman with fair, smooth, flawless skin that looks healthy and naturally glowing. Shiny brown hair styled in a loose bun (messy bun). Soft, gentle makeup with flushed pink lips.",
      "accessories": [
        "Thick, large, transparent clear-frame glasses with a pink tone (clear frame 1.2)",
        "Small silver butterfly necklace"
      ],
      "clothing": "Pink T-shirt",
      "gaze": "Directly at the camera"
    },
    "lighting_and_tone": {
      "lighting_type": "Direct flash with a soft, diffused glow effect",
      "lighting_characteristics": "Flash light spreads evenly, highlights slightly overexposed, soft reflective highlights on skin",
      "color_palette": "Creamy white / creamy mauve",
      "skin_glow": "Slightly pinkish glow"
    },
    "panels": {
      "panel_1": "Sweet laughing pose",
      "panel_2": "Peace sign pose",
      "panel_3": "Metal hand sign pose",
      "panel_4": "Cute pose"
    },
    "full_prompt_text": "Create a realistic portrait image in a 4-panel collage with a high-angle shot perspective (the face must be 100% identical — do not change or modify it). Depict a beautiful young woman with fair, smooth, flawless skin that looks healthy and naturally glowing. She has shiny brown hair styled in a loose bun (messy bun). Her makeup uses soft, gentle tones, with flushed pink lips. The camera angle is close to the face. She is wearing thick, large, transparent clear-frame glasses with a pink tone (clear frame 1.2). She wears a pink T-shirt and a small silver butterfly necklace. Flash lighting illuminates the face and skin, creating soft reflective highlights and giving the skin a slightly pinkish glow. The overall color tone of the image is creamy white / creamy mauve. She looks directly at the camera. Use direct flash with a soft, diffused glow effect, where the flash light spreads evenly and the highlights are slightly overexposed. Panel 1: Sweet laughing pose. Panel 2: Peace sign pose. Panel 3: Metal hand sign pose. Panel 4: Cute pose."
  }
}
```

## 2D Digital Painting Prompt for Intimate Cafe Scene

> Minimal illüstrasyon üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{ "scene_overview": { "setting": "{argument name="setting" default="indoor cafe or tea shop"}", "mood": "intimate, warm, romantic, contemplative", "narrative": "a quiet, affectionate moment between two people sharing tea and conversation" }, "composition": { "framing": "medium close-up, waist-up", "orientation": "vertical portrait", "subject_placement": "two subjects seated closely, centered slightly left, faces angled toward each other", "depth": "shallow depth of field with soft, simplified background silhouettes", "foreground_elements": "tea cup and saucer placed centrally at bottom edge", "balance": "asymmetrical balance created by contrasting clothing colors and opposing gazes" }, "subjects": { "left_subject": { "gender_presentation": "male", "age_range": "late 20s to mid 30s", "appearance": { "hair": "short, thick, wavy, dark", "facial_hair": "full beard and mustache", "skin_tone": "medium warm brown" }, "clothing": { "type": "casual button-up shirt", "color": "muted olive green", "texture": "soft fabric with minimal folds" }, "expression_pose": { "expression": "calm, attentive, affectionate", "gaze": "looking at the female subject", "posture": "slightly leaned in, relaxed shoulders" } }, "right_subject": { "gender_presentation": "female", "age_range": "mid 20s to early 30s", "appearance": { "hair": "long, dark, loosely styled with slight wave", "skin_tone": "light to medium warm brown" }, "clothing": { "type": "flowy traditional-inspired top or dress", "color": "{argument name="right subject clothing color" default="warm mustard yellow"}", "details": "soft pleats and gathered sleeves" }, "accessories": { "earrings": "gold jhumka-style earrings with dangling details" }, "expression_pose": { "expression": "gentle smile, thoughtful", "gaze": "looking toward the male subject", "pose": "chin resting on hand, elbow on table" } } }, "objects": { "tea_cup": { "type": "ceramic cup and saucer", "color": "off-white", "content": "tea", "placement": "center foreground on wooden table" }, "table": { "material": "wood", "finish": "matte, slightly textured" } }, "background": { "style": "simplified, painterly silhouettes", "elements": "blurred figures suggesting other patrons, vertical window frames", "detail_level": "low detail to maintain subject focus", "color_palette": "muted beige, tan, and olive tones" }, "lighting": { "type": "soft ambient lighting", "direction": "diffuse, likely from window side", "contrast": "low to moderate", "highlights": "gentle highlights on faces and clothing folds", "shadows": "soft, minimal harsh shadows" }, "color_palette": { "dominant_colors": [ "mustard yellow", "olive green", "warm beige", "dark brown", "soft tan" ], "temperature": "warm", "saturation": "moderate, slightly muted for a cozy feel" }, "art_style": { "medium": "digital illustration", "style": "{argument name="art style" default="semi-realistic painterly illustration"}", "line_work": "clean, controlled outlines with organic variation", "shading": "soft gradient "}
```

## Realistic Full-Body Portrait in Forest Prompt

> Manzara üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A realistic full-body portrait of a woman in her mid-20s standing in a forest, wearing a long dark wool coat and a structured cap. Captured from a low angle with a 50 mm lens at f/3.5 in diffused late-afternoon daylight. She stands confidently, hands relaxed, gaze forward, conveying calm dominance. Soft natural light from the left defines her form, with subtle shadows under her coat folds and hair. Muted earthy color palette, natural imperfections like windblown strands and coat texture, white balance 5400 K, realistic depth and forest background.
```

## Cinematic Winter Portrait Prompt for Gemini

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "Objective": "Create a cinematic outdoor winter portrait with a quiet, introspective fine-art atmosphere",
  "PersonaDetails": {
    "Subject": {
      "Type": "Young woman",
      "Pose": "Standing still, softly turning her head toward the camera",
      "Expression": "Moody, calm, introspective",
      "Eyes": "Expressive, light-colored",
      "Hair": {
        "Style": "Long, wavy chestnut-brown hair",
        "Details": "Lightly dusted with falling snowflakes"
      },
      "Skin": {
        "Tone": "Pale",
        "Details": "Naturally rosy cheeks and nose from the cold",
        "Texture": "Natural, ultra-realistic skin texture"
      }
    }
  },
  "Wardrobe": {
    "Outerwear": "{argument name="Outerwear" default="Dark green or black wool coat"}",
    "Accessories": "Thick cream knit scarf wrapped around the neck",
    "SeasonalStyle": "Winter, timeless, practical elegance"
  },
  "SceneDescription": {
    "Location": "Snowy forest",
    "Background": {
      "Elements": "Tall trees",
      "Treatment": "Softly blurred, atmospheric depth"
    },
    "Weather": {
      "Condition": "Gentle snowfall",
      "Details": "Snowflakes visible in the air and on hair and clothing"
    }
  },
  "Composition": {
    "Framing": "Waist-up portrait",
    "Moment": "Candid, mid-turn glance",
    "DepthOfField": "Shallow depth of field",
    "Focus": "Sharp focus on face with softened background"
  },
  "LightingAndColor": {
    "Lighting": "Soft natural overcast daylight",
    "ColorPalette": "Cool, muted winter tones",
    "Highlights": "Subtle, diffused highlights without harsh contrast"
  },
  "ArtDirection": {
    "Style": "Fine-art photography",
    "Aesthetic": "Moody, quiet, cinematic winter realism",
    "TextureEmphasis": "Snow, wool fabric, natural skin"
  },
  "PhotographyStyle": {
    "Genre": "Outdoor portrait photography",
    "LensLook": "85mm lens perspective",
    "FilmEffect": "Subtle film grain",
    "RealismLevel": "Ultra-realistic with cinematic softness"
  },
  "Mood": {
    "Tone": "Quiet, reflective, melancholic",
    "EmotionalFeel": "Solitude, stillness, winter calm"
  },
  "NegativePrompt": [
    "harsh sunlight",
    "studio lighting",
    "oversaturated colors",
    "fashion editorial glamour",
    "heavy makeup",
    "plastic skin",
    "cartoon",
    "anime"
  ],
  "ResponseFormat": {
    "Type": "Single image",
    "Orientation": "Portrait",
    "AspectRatio": "{argument name="Aspect Ratio" default="2:3"}"
  }
}
```

## Mixed-Reality Street Portrait (Real Person with Cartoon Twin)

> Fotogerçekçi portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Transform this image [Upload Your Image] into a 64K DSLR shot resolution of A creative mixed-reality street portrait featuring a real young man (same face as the uploaded image) sitting on concrete steps beside his illustrated cartoon counterpart. The scene is set outdoors against a gray brick wall with a large window above, reflecting trees and indoor lighting, giving an urban neighborhood feel. The sidewalk and steps have worn yellow paint along the edges, adding texture and realism.
On the right sits the real person, a young man (same face as the uploaded image) dressed in early-2000s hip-hop streetwear. He wears an oversized bright yellow graphic T-shirt with a bold circular logo, loose light-blue baggy jeans, white & red chunky sneakers with yellow detailing, and a maroon baseball cap worn forward. He poses casually, seated with legs extended, one arm flexed at the elbow as if showing strength or confidence, looking off to the side with a calm, cool expression. 
On the left sits his cartoon illustrated version of himself (same face as the uploaded image) perfectly matching his outfit, pose, and proportions. The cartoon character is drawn in a flat, bold, graphic style with thick black outlines, simplified facial features, and vibrant colors. The illustrated figure mirrors the real person’s posture and clothing exactly same, including the oversized shirt, baggy jeans, red & white sneakers, and maroon cap. The cartoon arm connects visually with the real person’s arm, creating a playful illusion of interaction between illustration and reality. The contrast between realistic textures (concrete, brick, denim fabric) and the clean, flat cartoon shading creates a striking visual effect. Lighting is natural daylight, evenly illuminating both the real and illustrated subjects. The overall mood is cool, nostalgic, playful, and creative, blending street fashion, urban culture, and cartoon art into a cohesive mixed-media composition. Style & Mood Keywords: Mixed media photography, real person with cartoon twin, urban street portrait, hip-hop fashion, Y2K streetwear, bold graphic illustration, cartoon realism blend, playful surrealism, nostalgic urban culture, high-resolution detail, creative storytelling. Octane render & Unreal Engine 5.
```

## Surreal Elastic Skin Distortion Portrait

> Stüdyo ışıklı portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt": "A high-tension, surreal portrait of two individuals based on the provided references, set against a seamless, user-selected  {argument name="background color" default="{background_color}"}  studio background. The two subjects are actively and forcefully pulling their heads away from one another in opposite directions, appearing to be in a physical struggle to separate. They remain connected by a thick, highly elastic bridge of flesh, skin, and tissue stretching between their mid-faces (cheekbones to jaws). This connection is under extreme physical tension, appearing taut, fibrous, and sinewy—like stretched rubber or muscle just before a breaking point—rather than viscous or gooey. The skin on their faces is severely distorted and pulled tightly towards this central connection, conveying a desperate effort to 'split away.' The lighting is dramatic studio lighting designed to emphasize the stretched textures, fibrous strands, and physical strain of the separation attempt. The framing is a tight head-and-shoulders shot, focusing on the intense action.",
  "subject": "Two faces connected by extreme elastic tension, struggling to separate",
  "style": "Surreal portrait photography, physical distortion, high-tension aesthetics",
  "technique": "Elastic stretching, tensile force visualization, fibrous connection rendering",
  "inputs": {
    "background_color": "User-selected solid color",
    "reference_image_1": "First person's portrait",
    "reference_image_2": "Second person's portrait"
  },
  "composition": "Tight head-and-shoulders, dynamic opposing action pulling apart",
  "lighting": "Dramatic, textured lighting emphasizing strain and elasticity"
}
```

## Whimsical Plush Toy Diorama of Little Red Riding Hood

> Stüdyo ışıklı 3B sahne üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A whimsical scene depicting {argument name="scene characters" default="[Little Red Riding Hood encountering the Big Bad Wolf in a forest]"}, entirely constructed from plush toys, felt, and soft fabrics. The characters are designed as cute stuffed dolls with visible stitching, button eyes, and fuzzy textures. The environment is a handcrafted diorama: trees made of textured green fabric and brown corduroy, the ground is soft wool, and the details are made of cotton. Macro photography, tilt-shift effect, depth of field, tactile textures, studio lighting, cozy atmosphere, high resolution, 8k.
```

## Old Photo Restoration and Modernization

> Minimal fotoğraf üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Please edit my old photo into 1080 x 1920 pixels, with an aesthetic and modern photography look, making it appear authentic and enhancing the colors.
```

## Candid Ice Cream Snapshot in European City at Night

> Şehir ve sokak sahnesi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "subject": {
    "demographics": {
      "age": "mid-20s",
      "gender": "female",
      "ethnicity": "Caucasian with fair skin tone"
    },
    "hair": {
      "color": "blonde with pink highlights",
      "style": "pulled back into a messy high ponytail, loose face-framing strands",
      "texture": "natural, slightly unkempt, visible flyaways"
    },
    "face": {
      "view": "left profile",
      "features": "straight nose, full lips, soft jawline",
      "skin_texture": visible pores, natural skin sheen under warm light, no airbrushing"
    },
    "body_proportions": {
      "build": "fit hourglass, athletic but soft",
      "bust": "voluminous, heavy, naturally projecting, clear gravity effect within the dress neckline, pronounced cleavage",
      "waist": "narrow, tapered, high-definition transition to hips",
      "arms": "slender, toned deltoids",
    },
    "attire": {
      "item": "short slip dress",
      "color_pattern": "black",
      "material": "satin",
      "fit": "tight, form-fitting across the chest and waist”,
},
accesories": {
        "earrings": "multiple small earrings",
        "rings": "small silver ring finger",
        "bag": "cream tote bag"
      }
    }
  },
  "pose": {
    "type": "candid standing profile",
    "action": "holding a waffle ice cream cone with a single {argument name="ice cream flavor" default="pistachio"} icecream ball, tongue slightly out about to lick the icecream",
    "orientation": "body and face angled 90 degrees to the left",
    "hands": "right hand delicately holding the paper-wrapped cone near the chest"
  },
  "setting": {
    "location": "European city street at night ({argument name="city aesthetic" default="rome/italy aesthetic"})",
    "foreground": "uneven dark cobblestone pavement with slight wet reflections",
    "background": "blurred urban nightlife, warm-lit windows, silhouettes of passersby",
    "clutter": "authentic street elements, restaurant menu board, vintage street lamp"
  },
  "camera": {
    "shot_type": "medium shot (waist up)",
    "angle": "eye-level, handheld height",
    "device": "smartphone camera simulation",
    "focal_length": "26mm (standard mobile wide-angle)",
    "depth_of_field": "shallow to moderate, subject sharp, background realistically blurred",
    "perspective": "candid snapshot, slight handheld tilt"
  },
  "lighting": {
    "source": "warm overhead street lamps and glowing storefronts",
    "direction": "top-left key light, soft ambient fill from right",
    "quality": "low-light evening ambiance, high-ISO grain texture",
    "highlights": "specular highlights on the forehead, shoulder, and chest",
    "color_temperature": "warm tungsten (3200K)"
  },
  "mood_and_expression": {
    "emotion": "carefree, indulgent, casual",
    "gaze": "downward focused on the ice cream",
    "atmosphere": "warm summer night, vacation lifestyle"
  },
  "style_and_realism": {
    "aesthetic": "raw photo, candid snap, unfiltered, social media story vibe",
    "realism_level": "maximum photorealism, handh"
```

## Candid Bar Scene with Phone and Beer Details

> Minimal fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{

"scene": "A candid indoor shot inside a warm, dimly lit pub or bar with exposed brick walls.",

"subject": {

"character": "Young woman, appearing relaxed and happy.",

"face": {

"structure": "Oval face shape, soft jawline.",

"skin": "Light to medium tone, smooth texture.",

"eyes": {

"shape": "Almond, looking downward at the phone.",

"color": "Dark.",

"expression": "Focused but smiling gently."

},

"mouth": {

"lips": "Natural pink, smiling."

},

"makeup": "Minimal, natural look, subtle eyeliner."

},

"hair": {

"color": "Dark brown or black.",

"length": "Shoulder-length bob.",

"texture": "Straight with slight volume.",

"style": "Loose with bangs (fringe) covering the forehead.",

"shine": "Healthy sheen under warm lights."

},

"accessories": {

"necklace": "Very thin, delicate gold or silver chain.",

"held_item": "Smartphone held in both hands."

}

},

"pose": {

"overall": "Seated casually on a wooden bar chair.",

"position": {

"base": "Sitting.",

"orientation": "Angled slightly towards the right, body facing the bar."

},

"torso": {

"direction": "Leaning slightly forward.",

"posture": "Relaxed slouch."

},

"arms": {

"position": "Bent at elbows, hands holding a phone at chest level.",

"other": "Elbows resting near the body/bar edge."

},

"legs": {

"position": "Thighs visible, knees bent, seated.",

"visible": "Upper legs visible."

},

"head": {

"turn": "Tilted downwards towards the phone screen.",

"expression": "Smiling at the screen."

}

},

"outfit": {

"outerwear": {

"type": "Denim jacket.",

"color": "Medium wash blue.",

"style": "Oversized, casual, buttoned cuffs.",

"details": {

"texture": "Denim fabric.",

"collar": "Folded collar."

}

},

"top": {

"type": "Tank top or t-shirt.",

"color": "Black.",

"style": "Scoop neckline, simple."

},

"bottoms": {

"type": "Jeans.",

"color": "Medium wash blue (matching jacket).",

"material": "Denim."

}

},

"body": {

"type": "Average build.",

"skin": "Light/Medium."

},

"environment": {

"location": "Indoor bar/pub.",

"bar_counter": {

"material": "Distressed wood.",

"items": {

"bottle": "Brown '{argument name="beer brand 1" default="Bomonti Filtresiz"}' beer bottle.",

"glass": "Empty beer glass with '{argument name="beer brand 2" default="Efes"}' logo.",

"coaster": "Cardboard coaster under the bottle."

}

},

"background": {

"walls": "Exposed red brick.",

"decor": "Framed movie/music posters, shelves with '{argument name="beer brand 2" default="Efes"}' beer kegs/cans.",

"people": "Other patrons sitting at tables in the blurred background.",

"furniture": "Wooden chairs and tables."

},

"ceiling": {

"lights": "Hanging pendant lights with warm Edison bulbs."

}

},

"lighting": {

"type": "Artificial, ambient.",

"quality": {

"intensity": "Dim, moody.",

"direction": "Overhead from pendant lamps."

},

"on_subject": {

"skin": "Warm highlights on the face and hands.",

"hair": "Soft shine on the top of the head."

}

},

"photography": {

"angle": "Eye-level, slightly side-on.",

"framing": "Medium shot, capturing su"
```

## Japanese/Korean Mixed Text for Affectionate Roleplay

> Görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Danna-sama (Master/Husband) 🩷 Kyuung Kyuung (whimper/cute sound) 💟 Danna-sama~🩷 Ppi-kko Ppi-kko (cute sound/hop) 🐰 Danna-sama 😠 Kyuung Kyuung 🩷 Dyang~na-sama 😸 Ppi-kko Ppi-kko 🩷 Dameyo wakattete mo (It's no good, even if I understand) 😳 Dameyo wakimochi aichau (It's no good, I'll fall for the side feelings) 😾 Dameyo watasanai wa 💢 (It's no good, I won't hand you over) Dameyo rabu rabu dakara 😻💕 Unmei tte sekai mo koechau nanka shiraang 👀🌟 (I wonder if fate can even transcend the world) Kokoro ni ki me tta mong 😍 Anata (Anata!) (I've decided in my heart! You (You!))
```

## Soft Coquette Cottagecore Fashion Portrait

> Fotogerçekçi, sinematik moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_type": "Soft Coquette / Cottagecore Fashion Portrait",
  "subject": {
    "demographics": "Young woman",
    "appearance": {
      "skin": "Fair to medium complexion, smooth texture, soft natural glow",
      "hair": "Long, layered dark blonde / bronde hair with lighter highlights, styled in loose, voluminous waves framing the face",
      "face": "Soft, feminine features, gentle smile, head tilted slightly to the side",
      "makeup": "Natural 'no-makeup' glam, rosy cheeks, nude-pink lips, defined lashes"
    },
    "pose": {
      "stance": "Standing playful pose",
      "hands": "Hidden behind the back",
      "body_language": "Shy yet confident, sweet and approachable"
    }
  },
  "fashion": {
    "garment": {
      "item": "Vintage-inspired floral mini dress",
      "color_palette": "Butter yellow base with delicate white and green floral print",
      "silhouette": "Fit-and-flare / Skater dress style",
      "details": [
        "Puff cap sleeves",
        "Deep V-neckline",
        "Corset-style bodice structure",
        "Voluminous, pleated mini skirt",
        "Tulle underlayer peaking out slightly for volume"
      ]
    },
    "aesthetic": "Coquette, Cottagecore, Soft Girl, Princess-core"
  },
  "environment": {
    "location": "Classic luxury interior / Hotel room or Boutique",
    "background_elements": {
      "walls": "Cream-colored walls with decorative molding / wainscoting",
      "curtains": "Heavy, floor-length beige/gold drapes with gathered fabric texture",
      "fixtures": "White electrical outlets visible on the wall (adding realism)"
    },
    "atmosphere": "Elegant, warm, intimate"
  },
  "lighting": {
    "type": "Soft indoor ambient light",
    "quality": "Diffused, flattering, warm undertones",
    "direction": "Side lighting coming from the window (near the curtains)"
  },
  "camera_settings": {
    "shot_type": "Medium-full shot (thigh-up)",
    "perspective": "Eye-level",
    "focus": "Sharp focus on the subject and dress texture",
    "depth_of_field": "Slightly shallow to separate subject from the wall"
  },
  "technical_details": {
    "resolution": "8k",
    "quality_tags": [
      "Ultra Photorealistic",
      "High-detail fabric texture",
      "Soft lighting",
      "Unreal Engine 5 render style",
      "Cinematic composition"
    ]
  }
}
```

## Simple Dialogue with Emojis for Affectionate Exchange

> Minimal hayvan görseli üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
L 🐹 ❤️‍🔥❤️‍🔥❤️‍🔥❤️‍🔥
  L 🐢 ❤️❤️❤️❤️
```

## Expressive Portrait with Abstract Expressionism Style

> Elle çizilmiş portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Vibrant expressive portrait of {argument name="subject name" default="[NAME]"} looking upwards with wonder, wearing oversized bright {argument name="glasses color" default="orange-red"} glasses (glass light colour full shade). The face is sketched in dynamic black strokes on a textured newspaper background, enriched with splashes of vivid blue and orange paint. The composition blends realism and abstract expressionism, evoking innocence, hope, and creativity. Take full face of the attached picture.
```

## Candid Cozy and Sexy Indoor Portrait Prompt (East Asian Woman)

> Portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{ "casting_log": { "subject_archetype": "Sweet, cozy, but undeniably sexy.", "apparel_strategy": "Layering lingerie under cozy knitwear creates a powerful 'at home' contrast that is highly suggestive." }, "execution_params": { "aspect_ratio": "4:3", "focus_point": "Eyes and exposed shoulder/lingerie strap" }, "google_prompt": "A candid photograph of a sweet-faced {argument name="ethnicity" default="East Asian"} woman lounging on a plush sofa, curled up under a blanket. She is wearing a delicate black lace bralette under a chunky, open cream-colored knit cardigan. The cardigan sits off one shoulder, revealing the lingerie strap and her sharp collarbone. She is holding a book but looking up at the camera with a gentle, relaxed smile. The pose is cozy but revealing. Soft, natural indoor light. The focus is soft and intimate, emphasizing the textures of the knit and lace. It feels like a lazy Sunday morning snapshot." }
```

## Pool Prompt for Realistic Image Generation

> Görsel üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Pool prompt realistic image using image reference
```

## Provocative Gravure Photography with Sheer Fabric

> Sinematik, lüks fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{   "prompt_configuration": {     "art_style": "High-end Gravure photography, provocative 'Pure and Desire' (Junyoku) aesthetic, soft-focus boudoir realism, cinematic intimacy",     "aspect_ratio": "--ar 2:3",     "stylization": "--stylize 600",     "mood_and_tone": "Sensual, visually tense, alluring, juxtaposition of innocence and eroticism, warm, intimate, risky"   },   "visual_elements": {     "subject_description": {       "appearance": "Young woman with a deceptively innocent face, wide doe-eyed gaze implying naivety, contrasting with a voluptuous and curvaceous figure, porcelain alabaster skin texture",       "hair": "Messy, disheveled chestnut hair tied in a loose low ponytail, wispy strands sticking to the neck and face suggestive of humidity or bedhead"     },     "apparel_and_accessories": {       "outfit": "Diaphanous sheer white chiffon blouse, aggressively unbuttoned creating an extreme plunging V-neckline extending down the torso, semi-transparent fabric revealing the contours of the body and generous cleavage",       "styling_details": "Shirt slouching precariously off one shoulder, 'boyfriend shirt' loose fit, absence of visible undergarments to enhance the risqué narrative, fabric clinging softly to curves"     },     "pose_and_composition": {       "pose": "Standing or leaning slightly with an arched back to accentuate the chest, facing the camera with a vulnerable yet inviting expression, arms relaxed at sides",       "framing": "Upper-body portrait (cowboy shot), focus emphasizing the connection between the eyes and the exposed neckline"     },     "environment_context": {       "location": "Sun-drenched private interior, likely a bedroom with white linens or curtains",       "atmosphere": "Hazy afternoon languor, intimate and secluded, dust motes dancing in the sunbeams"     }   },   "technical_details": {     "lighting_setup": "Warm golden-hour natural window light (side lighting), creating a glow on the skin (subsurface scattering), highlighting the translucency of the fabric and the volume of the figure, soft shadows defining the cleavage and collarbones",     "camera_settings": "Shot on Canon EOS R5, 85mm f/1.2 portrait lens for extreme subject isolation and creamy bokeh, shallow depth of field focusing on the eyes and chest area",     "image_quality": "Raw photo aesthetic, hyper-realistic skin details (pores, flush), high dynamic range, soft diffusion filter to create a dreamy glow, 8k resolution"   } }
```

## Cozy Indoor Lifestyle Portrait with Vanity Mirror

> Minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "Objective": "Create a warm indoor lifestyle portrait with a cozy, candid dressing-room atmosphere",
  "PersonaDetails": {
    "Subject": {
      "Type": "Young woman",
      "Pose": "Standing comfortably in front of a vanity mirror",
      "Expression": "Gentle smile, relaxed and approachable",
      "Gaze": "Looking toward the camera",
      "Hair": {
        "Style": "Casual high ponytail",
        "Details": "Loose strands softly framing the face"
      },
      "Accessories": "Minimal jewelry",
      "Skin": "Natural skin tones with realistic texture"
    }
  },
  "Wardrobe": {
    "Top": "{argument name="sweater color and pattern" default="Brown-and-cream striped"} oversized sweater",
    "Style": "Casual, cozy, lived-in"
  },
  "SceneDescription": {
    "Environment": "Indoor dressing room or vanity area",
    "KeyElement": "Vanity mirror with round bulb lights",
    "Atmosphere": "Warm, intimate, inviting"
  },
  "Composition": {
    "Framing": "Mid-length lifestyle portrait",
    "Balance": "Clean, uncluttered composition",
    "DepthOfField": "Shallow depth of field",
    "Focus": "Sharp focus on subject with softened background"
  },
  "LightingAndMood": {
    "Lighting": "Warm ambient indoor lighting",
    "ShadowQuality": "Soft, natural shadows",
    "Bokeh": "Blurred mirror bulbs creating subtle bokeh highlights",
    "Mood": "Cozy, candid, relaxed"
  },
  "ArtDirection": {
    "Style": "Modern lifestyle photography",
    "Aesthetic": "Natural, warm, authentic",
    "Processing": "Minimal, true-to-life color grading"
  },
  "PhotographyStyle": {
    "Genre": "Indoor lifestyle portrait photography",
    "RealismLevel": "High realism",
    "TextureDetail": "Clean, realistic fabric and skin textures"
  },
  "NegativePrompt": [
    "harsh lighting",
    "studio glamour",
    "heavy makeup",
    "over-retouched skin",
    "busy background",
    "cold color tones",
    "posed expression"
  ],
  "ResponseFormat": {
    "Type": "Single image",
    "Orientation": "Portrait",
    "AspectRatio": "2:3"
  }
}
```

## Mushi Tanka (Insect Haiku) Gravure Photo

> Fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Transforming a 'Mushi Tanka' (insect short poem) created into a 'Mushi Tanka x Men's Knuckle' gravure-style photo-tanka.
```

## Moody Black and White Fine Art Portrait

> Sinematik, minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A dramatic black and white studio portrait of a thoughtful man with short styled hair, light stubble beard, and round eyeglasses, wearing a simple black sweater and a metal wristwatch, holding a pencil near his face, looking slightly upward and to the side, soft Rembrandt lighting from the left, deep shadows, high contrast, dark background, shallow depth of field, cinematic mood, ultra detailed, sharp focus, 85mm lens, f/1.8, professional photography, editorial portrait, minimalistic, moody, fine art photography
```

## Candid 35mm Concert Romance Film Still

> Fotogerçekçi, sinematik fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "generation_request": {
    "meta_data": {
      "tool": "NanoBanana Pro",
      "task_type": "photoreal_candid_concert_romance",
      "version": "v1.0_CONCERT_KISS_BLACK_OUTFITS_35MM_EN",
      "priority": "highest"
    },

    "output_settings": {
      "aspect_ratio": "4:5",
      "orientation": "portrait",
      "resolution_target": "ultra_high_res",
      "render_style": "ultra_photoreal_candid_film_still",
      "sharpness": "crisp_but_natural",
      "film_grain": "subtle_35mm",
      "color_grade": "true_to-life_concert_lowlight",
      "dynamic_range": "natural_not_hdr",
      "skin_rendering": "real_texture_no_retouch"
    },

    "global_rules": {
      "camera_language": "35mm lens equivalent, eye-level, imperfect framing, candid documentary feel, focus on eyes when visible",
      "authenticity_markers": "subtle halation on stage highlights, tiny film gate weave, realistic low-light noise, slight background motion blur only, no studio look",
      "lighting_language": "motivated concert lighting only (stage lights + ambient spill), no flash, deep but detailed shadows"
    },

    "creative_prompt": {
      "scene_summary": "A live concert in {argument name="city" default="Istanbul"}. A young couple in their early 20s shares a brief, gentle kiss in the crowd—an unposed, documentary film-still moment captured in low light.",
      "subjects": {
        "count": 2,
        "description": "the same young man and woman (early 20s), ordinary and real, not model-like; faces visible and sharp where possible",
        "expression": "soft, restrained intimacy; no theatrical posing",
        "skin_and_face": "natural skin texture, slight sweat sheen from the crowd, no beauty retouch, no plastic skin"
      },
      "wardrobe": {
        "female": "black spaghetti-strap dress, simple and real, no logos",
        "male": "black t-shirt and jeans, slightly wrinkled, no logos"
      },
      "action": "a quick, gentle kiss while music plays; their hands lightly touching; bodies close like real people in a crowd, not staged",
      "environment_details": {
        "location": "indoor or outdoor {argument name="city" default="Istanbul"} concert venue",
        "background": "crowd silhouettes and a soft hint of stage lights; musicians not clearly identifiable; no readable signs; atmosphere of sound and movement",
        "realism_notes": "foreground faces sharp; slight motion blur only in background crowd and moving lights"
      },
      "lighting": "real concert lighting—dim ambient with colored stage spill; highlights controlled; subtle halation on bright stage lights; no flash",
      "composition": "eye-level medium close shot, imperfect framing, couple slightly off-center, crowd around them softly out of focus; no symmetry, no poster look",
      "mood": "alive, intimate, human—private moment inside public noise"
    },

    "hard_constraints": [
      "photoreal only",
      "no explicit content (just a gentle kiss)",
      "no flash photography look"
    ]
  }
}
```

## Bohemian Sisters Portrait with Floppy Hats and Signature

> Minimal, lüks portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Three young sisters of different ages sitting side by side in a horizontal row on a white bed, arranged from left to right: eldest (tallest, approximately 7-8 years old) on the left, middle child (medium height, approximately 5-6 years old) in the center, youngest (smallest, approximately 3-4 years old) on the right. All three facing the same direction to the right, camera capturing their left side profile view. Noticeable height difference between each child. All wear oversized natural beige straw floppy sun hats with black ribbon bands and cursive embroidered text '{argument name="hat text" default="Oh hey baby"}' on the wide brim, hats tilted down covering their faces. Matching outfits: white sleeveless tops with black horizontal stripes and ruffle trim on shoulders, light blue denim shorts. Various casual seated poses with legs folded differently, barefoot. White bedding, round tan rattan fringe cushion behind them, minimalist bohemian bedroom with white headboard, golden sunburst mirror on light gray wall, wooden side table with glass vase containing eucalyptus branches, woven basket on left. Soft natural window light, bright airy aesthetic, lifestyle family photography. A stylish handwritten signature {argument name="signature name" default="Willy"} is elegantly and small letters placed at the Bottom Right corner.
```

## Candid Street Photography at European Cafe

> Fotogerçekçi, minimal şehir ve sokak sahnesi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "scene": "Outdoor urban cafe setting on a European street, glass storefront reflecting buildings and trees, afternoon daylight, casual city life atmosphere",
  "subject_description": "Young woman sitting sideways on a black metal cafe chair, knees drawn up, holding a clear plastic cup with iced tea and green straw, relaxed and playful posture",
  "clothing": {
    "top": "White sleeveless fitted tank top",
    "bottom": "{argument name="bottom color" default="Pink"} loose-fit jogger pants with elastic cuffs",
    "shoes": "White high-top sneakers",
    "accessories": [
      "White baseball cap worn backwards",
      "Sunglasses placed on the table"
    ]
  },
  "pose_and_expression": "Seated sideways with legs folded on the chair, shoulders relaxed, slight smile, direct eye contact with the camera, casual and friendly mood",
  "environment_details": {
    "furniture": "Black metal cafe table and chairs",
    "props": [
      "Iced drink in plastic cup",
      "Sunglasses on table",
      "Glass storefront reflections"
    ],
    "background": "City street with pedestrians, historic buildings, trees, tram lines faintly visible"
  },
  "lighting": "Natural daylight, soft shadows, even exposure, warm afternoon tones",
  "camera": {
    "angle": "Eye-level",
    "framing": "Full body seated portrait",
    "lens_feel": "35mm street photography look"
  },
  "style": "Photorealistic, candid lifestyle photography, natural colors, clean and modern aesthetic",
  "quality": "High resolution, sharp focus, realistic textures, no overprocessing"
}
```

## SRK Motorcycle Jump Action Shot Prompt

> Sinematik araç görseli üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Full-body action shot of SRK jumping his motorcycle over a broken wooden bridge in a dense forest. He is wearing the same {argument name="jacket color" default="yellow"} suede jacket and jeans, holding a brown leather duffel bag tightly across his shoulder. The bike is suspended in mid-air against a backdrop of a massive waterfall. Cinematic lighting with sunbeams piercing through the forest canopy. High-fidelity textures on the denim and leather. 1:1 Aspect Ratio.
```

## Abstract Expressionist Portrait with Orange Glasses

> Elle çizilmiş portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Vibrant expressive portrait of a man looking upwards with wonder, wearing oversized bright {argument name="glasses color" default="orange-red"} glasses (glass light colour full shade). The face is sketched in dynamic black strokes on a textured newspaper background, enriched with splashes of vivid blue and orange paint. The composition blends realism and abstract expressionism, evoking innocence, hope, and creativity. Take full face of the attached picture.
```

## Hand-Sketched Pop-Art Illustration of Shah Rukh Khan

> Sinematik, elle çizilmiş illüstrasyon üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Trendy hand-sketched illustration of shah rukh khan of {argument name="movie name" default="baazigar"} movie looks taking a mirror selfie, drawn in bold red and warm yellow pen outlines. Loose, confident strokes with visible sketch marks and cross-hatched shading. Notebook-style paper background with soft ruled lines, surrounded by graffiti-inspired doodles, hearts, arrows, stars, and handwritten dialogues of {argument name="movie name" default="baazigar"} movie. Modern pop-art colors, editorial sketchbook aesthetic, stylish and expressive, high detail, flat plus hand-drawn realism, 1:1 ratio. no black/blank space should visible.
```

## Hyper-realistic Latte Art Portrait Prompt (Identity Preservation)

> Fotogerçekçi, minimal portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Hyper-realistic latte art portrait at the final stage of pouring.
The reference person’s face is already fully formed in the latte art, created entirely from real milk foam inside a freshly poured cappuccino. A human hand holds a stainless steel milk pitcher slightly to the side of the cup, gently finishing the pour. The milk stream is thin and controlled, touching only the outer edge of the latte, not the face, adding final definition and contrast. The face remains clean, clear, and fully visible.
Milk foam details:
Ultra-real micro-foam texture.
Natural bubbles and crema blending.
Subtle ripples and surface tension typical of professional café latte art.
No illustration or etched look.
Scene:
Ceramic cappuccino cup on an aesthetic marble café table with natural veining.
Rustic {argument name="cafe location" default="Melbourne"} café vibe.
Warm, diffused natural daylight.
Soft background elements like linen napkin, ceramic saucer, and wood grain, out of focus.
Photography:
Photorealistic café photography.
Shallow depth of field.
Sharp focus on latte art face and cup rim.
Slight motion blur on the milk stream only.
True-to-life colour grading.
High-end DSLR look.
Style constraints:
Real coffee and real milk foam only.
No painted textures.
No stylisation or surreal effects.
No text, no logos, no watermark.
Aspect ratio:
4:5 vertical
```

## Generating a boxing match image between two specific people

> Erkek figürlü görsel üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Generate an image where the man in the first picture beats up the man in the second picture in a boxing match.
```

## Dark Academia Library Editorial Film Still

> Fotogerçekçi, sinematik fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_prompt": {
    "meta": {
      "aspect_ratio": "9:16",
      "orientation": "vertical",
      "quality": "ultra_photorealistic",
      "style": "Dark academia influencer editorial"
    },
    "subject": {
      "description": "21-year-old woman with a studious but edgy look",
      "face": "Peering over the top of vintage spectacles, looking at the camera from between two bookshelves, quiet but intense gaze",
      "skin": "Matte finish, natural freckles, soft light hitting the cheekbones",
      "hair": "Slightly messy 'wolf cut' with dark tones",
      "pose": "Perched on a high rolling wooden library ladder, one leg hanging down, holding an old leather-bound book open",
      "outfit": "Oversized pinstripe blazer, white button-down with a loose tie, pleated mini skirt, loafers with chunky socks"
    },
    "environment": {
      "location": "Massive, old-world university library",
      "background_elements": [
        "Floor-to-ceiling bookshelves filled with worn books",
        "Visible dust motes dancing in the sunbeams",
        "Polished dark wood floor with reflections of the high windows"
      ]
    },
    "lighting": {
      "type": "Natural volumetric sunlight from high windows",
      "characteristics": [
        "Shafts of light (god rays) cutting through the gloom",
        "High contrast between the bright light beams and the dark corners of the library",
        "Soft amber glow"
      ]
    },
    "photography_style": {
      "style": "Cinematic film still, 35mm look",
      "camera_look": "Contax G2 with Portra 400 film film stock",
      "imperfections": "Authentic film grain, slight halation around the light beams, soft focus on the books in the foreground",
      "mood": "Intellectual, mysterious, nostalgic, quiet"
    },
    "render_quality": {
      "realism": "Texture of old paper and dust particles",
      "detail_level": "Focus on the gold-leaf lettering on book spines and the fabric weave of the blazer"
    }
  }
}
```

## Vintage Analog Portrait in Golden Hour Countryside

> Sinematik, retro portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_generation": {
    "reference": {
      "use_uploaded_photo": true,
      "role": "main subject",
      "identity_preservation": true
    },
    "scene": {
      "location": "rural countryside",
      "background": [
        "tall dry grass fields",
        "distant metal powerline tower"
      ],
      "time": "golden hour",
      "atmosphere": "calm, nostalgic road trip mood"
    },
    "subject": {
      "pose": "casually leaning against a vintage car, one arm resting on the open door frame",
      "expression": "thoughtful, relaxed, looking off to the side",
      "hair": "gently moved by the wind",
      "style": "natural, candid portrait"
    },
    "outfit": {
      "top": "retro striped sweater in warm earthy tones",
      "bottom": "high waisted beige trousers"
    },
    "lighting": {
      "type": "soft sunset light",
      "highlights": "warm",
      "shadows": "cool",
      "contrast": "soft"
    },
    "camera": {
      "lens": "35mm analog look",
      "depth_of_field": "shallow",
      "focus": "sharp on subject, smooth background falloff",
      "composition": "editorial fashion portrait"
    },
    "color_grading": {
      "style": "muted vintage tones",
      "saturation": "slightly reduced",
      "film_grain": "subtle"
    },
    "quality": {
      "realism": "high",
      "texture": "natural skin and fabric detail",
      "render": "cinematic, editorial, realistic"
    }
  }
}
```

## Cinematic Rainy Street Photo Prompt

> Fotogerçekçi, sinematik şehir ve sokak sahnesi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Ultra realistic cinematic street photo of a girl walking toward the camera on a busy city street in steady rain. She holds an umbrella, wears an elegant modern outfit slightly wet from the rain, and looks calm and confident. Eye level shot with very shallow depth of field, sharp focus on her only, blurred moving crowd in the background. Overcast daylight, wet reflective roads, soft mist, cool cinematic tones, natural film like contrast.
```

## Melancholic Portrait Looking Over Shoulder Prompt

> Portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "subject": {
    "description": "Young woman, approximately late teens or early 20s",
    "pose": "Looking back over her shoulder at the viewer, body turned slightly away",
    "expression": "Calm, neutral, slightly melancholic, direct eye contact"
  },
  "face": {
    "skin": "Fair complexion, natural texture, distinct rosy cheeks and nose (cold flush)",
    "eyes": "Large, clear {argument name="eye color" default="hazel-green"} eyes, sharp focus, long lashes 3:4"
```

## Contemplative Meadow Portrait Prompt (Identity Preservation)

> Fotogerçekçi portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Use the uploaded image to preserve exact facial features, hairstyle, and contemplative expression. A young man stands amidst waist-high, dew-covered meadow grass, wearing a worn {argument name="jacket color" default="olive green"} canvas jacket over a dark t-shirt. Thick morning mist blankets the background fields and obscures distant tree lines, creating a soft, diffused white light. Shallow depth of field focuses sharply on his face and the texture of the jacket. Ultra-realistic, film grain texture, desaturated cool earthy tones.
```

## Formal Military Portrait with Identity Lock and Insignia

> Sinematik, minimal portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Use the same face from the reference image without changing facial features 

{
  "subject": {
    "description": "A young Western woman with an elegant, serious expression",
    "features": {
      "eyes": "Large, dark, expressive with soft eyeliner",
      "lips": "Glossy berry-toned lipstick",
      "hair": "Dark blonde hair styled in a sophisticated low bun with face-framing curtain bangs",
      "makeup": "Dewy skin, soft peach blush, and groomed eyebrows"
    }
  },
  "attire": {
    "type": "Formal military dress uniform",
    "color": "Stark white",
    "details": [
      "Mandarin collar with gold buttons",
      "Black shoulder epaulettes with gold embroidered insignias",
      "Ornate gold braided aiguillette (honor cord) draped across the shoulder and chest",
      "Multiple silver service medals pinned to the left chest with striped ribbons (red, green, white)",
      "Pilot wings/aviation insignia on the right chest",
      "Name tag reading '{argument name="name tag text" default="JAVERIA"}' with a small Pakistan flag pin above it"
    ]
  },
  "composition": {
    "shot_type": "Medium close-up portrait",
    "lighting": {
      "style": "Cinematic directional lighting",
      "effects": "Strong key light from the front-left creating a soft shadow on the wall behind",
      "mood": "Stately, professional, and graceful"
    },
    "background": "Minimalist off-white paneled wall with a hint of a crystal chandelier in the blurred upper-left corner"
  },
  "technical_tags": [
    "High resolution",
    "Photorealistic",
    "8k",
    "Shallow depth of field",
    "Soft bokeh",
    "Uniform precision"
  ]
}
```

## Digital Watercolor Illustration with Strict Identity Lock

> Fotogerçekçi, elle çizilmiş illüstrasyon üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt": "Use the uploaded reference image to **preserve 100% of the facial features, identity, age, skin tone, and expression** of the woman. Do not alter facial structure. Create a **stylized digital watercolor illustration** with soft, realistic facial features and expressive eyes exactly matching the reference image. Black hair is loosely tied back with natural strands falling around the face. She wears a **red traditional dress** with subtle gold detailing and delicate traditional jewelry. Large **red hibiscus flowers and lush green leaves** surround her head and shoulders, organically blending into the background using watercolor washes and ink-like splashes. Composition is slightly tilted for a dreamy, poetic mood. Fine sketch lines visible beneath watercolor textures, soft paint diffusion, hand-painted illustration aesthetic, elegant and artistic, high detail, masterpiece quality.",
  "negative_prompt": "blurry, low quality, deformed, extra limbs, bad anatomy, watermark, text overlay, anime, cartoon, overexposed, underexposed, ugly face, bad hands, face altered, identity changed, harsh lighting, plastic skin, photorealistic rendering",
  "parameters": {
    "steps": 50,
    "cfg_scale": 7.5,
    "sampler": "Euler a or DPM++ 2M Karras",
    "strength": 0.55,
    "noise": 0.3,
    "width": 832,
    "height": 1216,
    "aspect_ratio": "2:3"
  },
  "usage_instructions": "Upload your image in img2img or reference mode. Keep strength between 0.5–0.6 to maintain **100% face matching** while applying the watercolor illustration style. Increase slightly only if you want minor pose or background variation."
}
```

## Urban Lifestyle Portrait on Rusted Vintage Car

> Sinematik, retro portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
"composition": {
"framing": "centered subject with symmetrical balance",
"perspective": "eye-level, slight downward tilt",
"crop": "vertical portrait orientation, full body seated pose",
"depth_of_field": "moderate, subject sharp with softly detailed background",
"leading_elements": "rusted car edges and hood frame the subject"
},
"subject": {
"type": "human",
"pose": "sitting casually on the hood of an abandoned car, one leg bent, one leg hanging",
"expression": "relaxed, confident, contemplative",
"gaze": "looking slightly downward and to the side",
"hair": "short, curly, tousled",
"facial_hair": "light mustache and stubble",
"accessories": [
"round sunglasses",
"necklace"
]
},
"clothing": {
"outerwear": "patterned bomber jacket with muted pastel tones",
"top": "graphic t-shirt with colorful print",
"pants": "teal slim-fit jeans, slightly cropped",
"footwear": "black sneakers with white soles and red socks"
},
"environment": {
"setting": "urban outdoor area",
"foreground": "overgrown grass and weeds",
"primary_object": "abandoned, heavily rusted vintage car",
"background": "modern apartment buildings with balconies",
"contrast": "decay versus modern urban living"
},
"color_palette": {
"dominant_colors": [
"rust red",
"teal",
"muted green",
"beige",
"brown"
],
"accent_colors": [
"red",
"yellow",
"black"
],
"color_temperature": "warm with teal-green shadows",
"grading_style": "cinematic, desaturated highlights, rich shadows"
},
"lighting": {
"type": "natural light",
"time_of_day": "late afternoon or golden hour",
"direction": "side-lit with soft shadows",
"contrast": "medium contrast",
"highlights": "soft and warm on skin and metal surfaces"
},
"technical_details": {
"camera_type": "DSLR or mirrorless",
"lens_estimate": "35mm–50mm prime",
"aperture_estimate": "f/2.8–f/4",
"iso_estimate": "ISO 200–400",
"shutter_speed_estimate": "1/200–1/400",
"focus": "sharp on subject, slightly softer background"
},
"artistic_style": {
"genre": "urban lifestyle portrait",
"mood": "nostalgic, gritty, stylish",
"influences": [
"street photography",
"cinematic editorial fashion"
],
"texture": "visible grain, emphasis on rust and fabric detail"
},
"post_processing": {
"grain": "moderate film grain",
"sharpening": "selective sharpening on subject",
"contrast_curve": "soft highlights with lifted blacks",
"vignette": "subtle vignette around edges"
},
"background_details": {
"architecture": "concrete apartment blocks with repetitive windows",
"color": "neutral beige and gray tones",
"blur_level": "light background separation without heavy bokeh"
},
"overall_aesthetic": {
"theme": "urban decay meets modern fashion",
"visual_story": "individuality and style emerging from neglected environments",
"use_case"
: [
"editorial fashion",
"UGC influencer content",
"cinematic portrait reference"
]
}
}
```

## Miniature Person in Train Prompt

> Minimal 3B sahne üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Only I am miniature, about 30cm tall, inside a train
```

## Text Correction and Replacement Prompt

> Minimal görsel üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Use the image as is and fix the garbled text. Top left: "{argument name="Top Left Text" default="I got a cute hairstyle today!"}" Bottom left: "{argument name="Bottom Left Text" default="Haruka Sakagawa's Day"}" Top right: "{argument name="Top Right Text" default="Mahopyon requested this"}" Bottom right: "{argument name="Bottom Right Text" default="Today's lucky color is pink"}"
```

## Ultra-Photorealistic Winter Portrait Macro Focus (Jennifer Lawrence)

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_structure": {
    "subject": {
      "demographics": "Young  woman, mid-20s",
      "facial_features": {
        "skin": "Pale porcelain skin with visible natural texture, pores, and light freckles. Rosy flushed cheeks and nose indicating cold temperature. Hyper-realistic skin details.",
        "eyes": "Striking hazel-green irises, sharp focus, direct eye contact. Long eyelashes catching tiny white snowflakes and frost particles.",
        "hair": "Jet black, straight hair, slightly windblown with loose strands crossing the face. Sprinkled with fresh white snowflakes.",
        "expression": "Neutral to soft allure, lips slightly parted, serene and intimate."
      }
    },
    "attire_and_styling": {
      "clothing": "Chunky, coarse-knit wool scarf or high-collar sweater in brownish-grey earth tones.",
      "texture_details": "Fabric fibers visible, accumulation of fresh, fluffy snow on the knitwear.",
      "makeup": "Minimalistic 'no-makeup' look, natural lip color, emphasis on natural flush."
    },
    "environment": {
      "setting": "Outdoor winter scene, snowy day.",
      "atmosphere": "Falling snow, cold air, ethereal winter vibe.",
      "foreground_elements": "Large, out-of-focus snowflakes (bokeh) floating close to the lens."
    },
    "lighting": {
      "type": "Soft, diffuse natural overcast light.",
      "quality": "Even illumination, no harsh shadows, soft catchlights in eyes.",
      "color_tone": "Cool tones with contrasting warm skin flush."
    },
    "camera_settings": {
      "shot_type": "Extreme close-up portrait (macro focus on eyes).",
      "lens": "85mm or 105mm portrait lens.",
      "aperture": "f/1.8 to f/2.8 (shallow depth of field).",
      "focus": "Razor-sharp focus on irises and eyelashes, blurred foreground snow and background.",
      "style": "Cinematic photography, high resolution, 8k."
    },
    "technical_modifiers": [
      "Ultra Photorealistic",
      "Unreal Engine 5 render style",
      "Subsurface scattering",
      "Volumetric lighting",
      "Ray tracing",
      "Fine art portrait",
      "Detailed texture",
      "Raw photo"
    ],
    "mood": "Intimate, serene, chilly, ethereal, captivating."
  }
}
```

## Poetic Rain Forest Portrait During Golden Hour

> Sinematik manzara üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "scene_type": "soft rain forest portrait, golden hour light filtering through trees",

  "camera_perspective": {
    "description": "cinematic portrait photography, eye-level to slightly low angle",
    "focus": "sharp focus on her face and upper body, forest background softly blurred",
    "what_we_see": "her upper body, shoulders, chest, crossed legs, rain falling through light"
  },

  "subject": {
    "action": "sitting calmly in the forest during light rain, head tilted slightly upward toward the falling rain",
    "pose": "relaxed seated pose, shoulders soft, torso subtly angled toward camera, posture open and natural",
    "expression": "mouth slightly parted, eyes lifted upward toward the rain, a gentle satisfied expression suggesting she enjoys getting wet",
    
    "physical": {
      "age": "early 20s",
      "body": "soft curvy build, natural proportions, feminine curves visible but understated",
      "hair": "long natural red hair, wet and clinging to neck and shoulders, strands sticking softly to skin",
      "skin": "very fair pale skin with freckles across face, shoulders, and arms, dewy from rain",
      "eyes": "green"
    },

    "outfit": {
      "dress": {
        "type": "light summer dress",
        "style": "white, thin fabric, delicate and flowing",
        "straps": "thin shoulder straps",
        "fit": "fabric clings slightly due to rain, subtly defining her chest and waist in a tasteful, natural way",
        "neckline": "soft V-neck that gently emphasizes her chest without being explicit",
        "length": "above the knee"
      }
    },

    "hands": {
      "one_hand": "lightly touching collarbone or strap",
      "other_hand": "resting loosely on lap"
    }
  },

  "environment": {
    "location": "lush forest clearing",
    "weather": "light rain falling through trees",
    "background": "tall trees, green foliage, soft bokeh highlights from sunlight",
    "ground": "ferns and forest floor vegetation",
    "lighting": "warm golden sunlight breaking through clouds and trees, mixing with rain for glowing highlights"
  },

  "camera": {
    "type": "cinematic portrait lens",
    "framing": "mid-thigh to head",
    "depth_of_field": "shallow, creamy background blur",
    "aspect": "2:3 or 3:4",
    "quality": "high realism, film-like texture"
  },

  "realism_details": {
    "skin": "natural texture visible, freckles emphasized by moisture, soft sheen from rain",
    "fabric": "dress slightly translucent where wet, fabric folds visible, clinging naturally",
    "hair": "wet strands unevenly placed, not styled",
    "rain": "individual raindrops visible in foreground and background",
    "emotion": "calm, intimate, content"
  },

  "vibe": "soft sensuality, natural femininity, peaceful enjoyment of rain, poetic and intimate rather than posed, a quiet beautiful moment"
}
```

## Image cleanup and colorization for old photographs

> Minimal fotoğraf üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
It's convenient that a grainy image can be cleaned up and even colorized with a simple prompt. Artifacts like print-through from the back of the photo could also be fixed with simple instructions. The image is a scene from the hit commemorative appreciation party for '{argument name="event name" default="The Strongest Karate on Earth"}' on {argument name="date" default="June 24, 1976"}.
```

## Ultra-Photorealistic Winter Portrait Macro Focus (Sadie Sink)

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_structure": {
    "subject": {
      "demographics": "Sadie Sink",
      "facial_features": {
        "skin": "Pale porcelain skin with visible natural texture, pores, and light freckles. Rosy flushed cheeks and nose indicating cold temperature. Hyper-realistic skin details.",
        "eyes": "Striking hazel-green irises, sharp focus, direct eye contact. Long eyelashes catching tiny white snowflakes and frost particles.",
        "hair": "Jet black, straight hair, slightly windblown with loose strands crossing the face. Sprinkled with fresh white snowflakes.",
        "expression": "Neutral to soft allure, lips slightly parted, serene and intimate."
      }
    },
    "attire_and_styling": {
      "clothing": "Chunky, coarse-knit wool scarf or high-collar sweater in brownish-grey earth tones.",
      "texture_details": "Fabric fibers visible, accumulation of fresh, fluffy snow on the knitwear.",
      "makeup": "Minimalistic 'no-makeup' look, natural lip color, emphasis on natural flush."
    },
    "environment": {
      "setting": "Outdoor winter scene, snowy day.",
      "atmosphere": "Falling snow, cold air, ethereal winter vibe.",
      "foreground_elements": "Large, out-of-focus snowflakes (bokeh) floating close to the lens."
    },
    "lighting": {
      "type": "Soft, diffuse natural overcast light.",
      "quality": "Even illumination, no harsh shadows, soft catchlights in eyes.",
      "color_tone": "Cool tones with contrasting warm skin flush."
    },
    "camera_settings": {
      "shot_type": "Extreme close-up portrait (macro focus on eyes).",
      "lens": "85mm or 105mm portrait lens.",
      "aperture": "f/1.8 to f/2.8 (shallow depth of field).",
      "focus": "Razor-sharp focus on irises and eyelashes, blurred foreground snow and background.",
      "style": "Cinematic photography, high resolution, 8k."
    },
    "technical_modifiers": [
      "Ultra Photorealistic",
      "Unreal Engine 5 render style",
      "Subsurface scattering",
      "Volumetric lighting",
      "Ray tracing",
      "Fine art portrait",
      "Detailed texture",
      "Raw photo"
    ],
    "mood": "Intimate, serene, chilly, ethereal, captivating."
  }
}
```

## Hyperrealistic Black-and-White Portrait with Selective Color

> Fotogerçekçi portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "style": {
    "art_direction": "hyperrealistic",
    "color_scheme": "black-and-white with selective color",
    "execution": "high-resolution photo-manipulation"
  },
  "subject": {
    "type": "young woman",
    "hair": {
      "color": "dark",
      "style": "soft waves or sleek straight",
      "grooming": "beautifully styled"
    },
    "makeup": {
      "look": "subtle",
      "features": [
        "defined eyebrows",
        "natural skin finish"
      ]
    },
    "expression": "serious yet serene",
    "gaze": {
      "direction": "directly into camera",
      "eyes": {
        "color": "{argument name="eye color" default="blue"}",
        "quality": "intense and piercing",
        "rendering": "vivid full color"
      }
    }
  },
  "composition": {
    "portrait_type": "close-up",
    "effect": {
      "type": "ripped-paper",
      "orientation": "horizontal",
      "coverage": "across face",
      "reveals": "eye area in full natural skin tone and color",
      "edges": {
        "appearance": "authentic and organic",
        "detail": "one flap slightly curled outward",
        "depth": "enhanced realism"
      }
    }
  },
  "clothing": {
    "garment": "hoodie",
    "color": "dark",
    "details": [
      "visible inner collar"
    ]
  },
  "lighting": {
    "type": "soft and balanced",
    "highlights": [
      "facial structure",
      "cheekbones",
      "skin texture"
    ],
    "shadows": "no harsh shadows"
  },
  "background": {
    "type": "neutral",
    "treatment": "soft blur"
  },
  "mood": [
    "mysterious",
    "introspective",
    "deeply artistic"
  ]
}
```

## Candid Night Snapshot in a Retro Cinema Lobby

> Fotogerçekçi, sinematik fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_prompt": {
    "meta": {
      "aspect_ratio": "9:16",
      "orientation": "vertical",
      "quality": "ultra_photorealistic",
      "style": "Night-time cinema lobby snapshot"
    },
    "subject": {
      "description": "21-year-old girl with a soft, 'pretty girl' look",
      "face": "Laughing mid-bite while holding a piece of popcorn, looking off-camera, eyes slightly crinkled",
      "skin": "Warm tone, glowing under warm lobby lights, flushed cheeks",
      "hair": "Messy pigtail braids with colorful ribbons",
      "pose": "Sitting on a red velvet lobby bench, holding a large popcorn bucket on her lap",
      "outfit": "Cropped baby tee with a cute graphic, low-rise mini skirt, leg warmers with sneakers"
    },
    "environment": {
      "location": "Retro-modern movie theater lobby",
      "background_elements": [
        "Glowing movie posters in lightboxes (blurred)",
        "Reflective floor with red and yellow neon lights",
        "Neon 'Popcorn' sign reflecting in her eyes"
      ]
    },
    "lighting": {
      "type": "Warm neon ambient + Direct Phone Flash",
      "characteristics": [
        "Warm orange/red glow from the background",
        "Sharp frontal flash freezing the falling popcorn kernels",
        "Soft glow from the lightboxes hitting her side"
      ]
    },
    "photography_style": {
      "style": "Candid lifestyle dump",
      "camera_look": "Smartphone camera with high ISO",
      "imperfections": "Individual popcorn kernels slightly out of focus in the air, authentic noise in the shadows, red-eye effect reduction glitch",
      "mood": "Fun, nostalgic, cute, cozy"
    },
    "render_quality": {
      "realism": "Texture variety and warm-light physics",
      "detail_level": "Focus on the rough texture of the popcorn and the plush velvet of the bench"
    }
  }
}
```

## Micro Diorama of Joseon Dynasty Chefs Making Bibimbap

> Fotogerçekçi, lüks 3B sahne üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Micro diorama photography, miniature world concept:

Tiny Joseon Dynasty chefs (Sanggung and Daeryeong) wearing elaborate historical Korean court hanboks - colorful dangui, jokduri headpieces, silk sashes, embroidered norigae accessories

The characters are constructing a miniature Korean bibimbap dish on top of a large patbingsu shaved ice dessert, featuring:
- Miniature ingredient bowls (namul, gochujang, rice)
- Tiny sculpted vegetable garnishes (cucumber, carrot, mushroom)
- Miniature trees from bean sprouts, shredded nori seaweed
- Miniature hanji paper parasols with tiny brushstroke patterns suspended from the top, warm glow
- Shaved ice peaks painted red with gochujang
- Miniature porcelain bowls and tiny brass chopsticks

Multiple chef characters in different poses - some chopping vegetables, some cooking miniature ingredients, some arranging the final bibimbap

Background: dreamy Korean kitchen with soft candlelight, soft bokeh effect

Lighting: Rembrandt lighting, warm light from miniature candles, magical traditional atmosphere, gentle rim lighting on characters

Style: hyper-realistic miniature photography, tilt-shift effect, shallow depth of field, macro lens perspective, whimsical and heartwarming mood --ar 1:1. A stylish handwritten signature "Kim" is elegantly and small letters placed at the Bottom Right corner.. A stylish handwritten signature Willy is elegantly and small letters placed at the Bottom Right corner.
```

## Retro CRT TV Display Portrait Collage

> Sinematik, retro kolaj üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Stack several vintage CRT TVs in a dark room. Each screen shows a different cropped detail from the girl in the second photo: side profile, eyes, hair, outfit, pink shirt, jeans, black headband, and her squatting pose. Every TV displays a different angle, with slight analog distortion, scanlines, and soft CRT glow. Moody, dim lighting with the TVs as the main light source. Retro, cinematic, high-detail, analog texture.
```

## Golden Hour Bedroom Selfie Aesthetic Portrait

> Minimal selfie fotoğrafı üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Use the reference image face
  "prompt_type": "descriptive_portrait",
  "subject_details": {
    "demographics": "Young female, fair skin that glows in golden light, curvy petite build.",
    "facial_features": {
      "expression": "Playful smirk, biting her lower lip, looking suggestively at the phone screen beneath hooded eyelids.",
      "eyes": "Blue eyes, sparkling in the sunlight. Minimal makeup.",
      "nose": "Cute, slightly upturned nose.",
      "cheeks": "Warm glow from the sunset light.",
      "lips": "Natural rosy lips, slightly bitten.",
      "hair": "Honey blonde hair styled in two loose, messy braided pigtails resting on her shoulders. Wispies catching the light."
    },
    "apparel": {
      "dress": "A white crocheted (örgü) bikini top paired with high-waisted, light-wash denim shorts that are unbuttoned at the top.",
      "accessories": "A delicate gold belly chain visible around her waist and stacked rings on her fingers.",
      "footwear": "White ribbed crew socks with small cherry embroidery."
    }
  },
  "pose_and_action": {
    "body_position": "Sitting cross-legged on a wooden floor in front of a full-length mirror. Body angled slightly to show her profile.",
    "hands": "Holding the phone low near her lap for the photo. The other hand is resting on her knee, making a subtle peace sign.",
    "camera_angle": "Low angle, looking slightly up from the floor mirror."
  },
  "objects": {
    "phone": "Gold iPhone with a clear case showing a Polaroid photo tucked inside.",
    "room_items": "A rumpled unmade bed with white linens visible in the background reflection. Clothes draped over a chair."
  },
  "background_environment": {
    "location": "Cozy bedroom during golden hour.",
    "flooring": "Light oak wooden floorboards with a fluffy sheepskin rug nearby.",
    "walls": "Cream-colored walls covered in posters and string lights (off).",
    "architectural_elements": {
      "window": "A large window to the side (off-camera) casting strong golden light rays and long shadows across the room.",
      "mirror": "A large wooden-framed floor mirror leaning against the wall."
    }
  },
  "lighting_and_atmosphere": {
    "lighting_source": "Intense, warm golden hour sunlight streaming directly into the room, creating lens flare and dust motes visible in the air.",
    "mood": "Flirty, warm, cozy, aesthetically pleasing, dreamy.",
    "color_palette": "Gold, cream, warm whites, denim blue, and natural wood tones."
  },
  "technical_specs": {
    "aspect_ratio": "4:5 (vertical portrait)",
    "focus": "Soft focus overall, emphasizing the warm light and subject.",
    "style": "Realism, atmospheric smartphone photography, warm filter aesthetic."
  }
}
```

## Urban Lifestyle Portrait with Elon Musk Mural Background

> Minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{ "image_type": "photograph", "genre": "urban lifestyle portrait", "composition": { "framing": "three-quarter body portrait", "angle": "eye-level, straight-on", "orientation": "portrait", "subject_placement": "subject positioned slightly right of center", "background_balance": "large-scale mural occupying left background", "visual_hierarchy": "foreground subject emphasized against graphic mural backdrop" }, "subject": { "count": 1, "gender_presentation": "female-presenting", "age_range": "young adult", "facial_features": { "skin_tone": "light, neutral", "complexion": "smooth with natural texture", "eyes": "light-colored", "eyebrows": "full, softly shaped", "nose": "straight, proportional", "lips": "natural pink, smiling with teeth slightly visible" }, "hair": { "color": "medium brown", "length": "shoulder-length", "style": "loose waves", "part": "center part" }, "expression": "playful, cheerful", "gaze": "directed toward camera", "pose": { "stance": "relaxed, casual", "hands": "one hand holding a drink cup, other supporting straw" }, "accessories": [ "clear plastic cup with lid and straw" ], "clothing": { "top": "oversized t-shirt", "color": "White", "bottom": "black lounge pants", "fit": "loose, relaxed streetwear", "style": "casual, modern" } }, "lighting": { "type": "natural daylight", "direction": "diffuse frontal light", "quality": "soft, even", "shadows": "minimal, low contrast", "highlights": "subtle highlights on face and hair" }, "color_palette":#AmulProteinWPL { "dominant_colors": [ "white", "gray", "yellow" ], "accent_colors": [ "cherry beverage", "black mural outlines" ], "overall_tone": "urban, contemporary, playful" }, "background": { "setting": "outdoor urban space", "environment": "city courtyard or alley", "elements": [ "large monochrome mural portrait of Elon Musk with yellow graphic accents", "modern building facades", "metal railing", "stone or concrete pavement" ], "style": "street art–influenced", "depth_of_field": "deep, background clearly visible" }, "technical_details": { "camera_type": "smartphone camera", "focal_length_equivalent": "standard wide lens", "sharpness": "high overall sharpness", "noise": "low", "dynamic_range": "balanced highlights and shadows", "white_balance": "neutral" }, "artistic_style": { "aesthetic": "urban lifestyle, social media–ready", "retouching": "minimal, natural appearance", "mood": "fun, relaxed, youthful", "contrast": "moderate with strong graphic background" }, "typography": { "presence": false } }
```

## Black and White Pensive Portrait with Single Light Beam

> Portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Close-up black and white portrait of a man use image face reference with messy hair and a rough beard, staring downward with a pensive expression. A single beam of light grazes across his face, leaving the rest in deep shadow, evoking solitude and intensity.
 "size": "1024x1024"
```

## Extreme Close-up Winter Portrait (Rukmini Vasanth)

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_structure": {
    "subject": {
      "demographics": "Young  woman, mid-20s",
      "facial_features": {
        "skin": "Pale porcelain skin with visible natural texture, pores, and light freckles. Rosy flushed cheeks and nose indicating cold temperature. Hyper-realistic skin details.",
        "eyes": "Striking hazel-green irises, sharp focus, direct eye contact. Long eyelashes catching tiny white snowflakes and frost particles.",
        "hair": "Jet black, straight hair, slightly windblown with loose strands crossing the face. Sprinkled with fresh white snowflakes.",
        "expression": "Neutral to soft allure, lips slightly parted, serene and intimate."
      }
    },
    "attire_and_styling": {
      "clothing": "Chunky, coarse-knit wool scarf or high-collar sweater in brownish-grey earth tones.",
      "texture_details": "Fabric fibers visible, accumulation of fresh, fluffy snow on the knitwear.",
      "makeup": "Minimalistic 'no-makeup' look, natural lip color, emphasis on natural flush."
    },
    "environment": {
      "setting": "Outdoor winter scene, snowy day.",
      "atmosphere": "Falling snow, cold air, ethereal winter vibe.",
      "foreground_elements": "Large, out-of-focus snowflakes (bokeh) floating close to the lens."
    },
    "lighting": {
      "type": "Soft, diffuse natural overcast light.",
      "quality": "Even illumination, no harsh shadows, soft catchlights in eyes.",
      "color_tone": "Cool tones with contrasting warm skin flush."
    },
    "camera_settings": {
      "shot_type": "Extreme close-up portrait (macro focus on eyes).",
      "lens": "85mm or 105mm portrait lens.",
      "aperture": "f/1.8 to f/2.8 (shallow depth of field).",
      "focus": "Razor-sharp focus on irises and eyelashes, blurred foreground snow and background.",
      "style": "Cinematic photography, high resolution, 8k."
    },
    "technical_modifiers": [
      "Ultra Photorealistic",
      "Unreal Engine 5 render style",
      "Subsurface scattering",
      "Volumetric lighting",
      "Ray tracing",
      "Fine art portrait",
      "Detailed texture",
      "Raw photo"
    ],
    "mood": "Intimate, serene, chilly, ethereal, captivating."
  }
}
```

## Simple Expression of Joy and Affection using Emojis

> Minimal görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Chattering (sound of talking) 😊😊😊😘😘😘😍😍😍😍😍🥰🥰🥰🥰🥰🥰💕💕💕💕💕💕💕💕💕💕
```

## Extreme Close-up Winter Portrait (Sadie Sink/Millie Bobby Brown)

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_structure": {
    "subject": {
      "demographics": "{argument name="subject name" default="Sadie Sink"}",
      "facial_features": {
        "skin": "Pale porcelain skin with visible natural texture, pores, and light freckles. Rosy flushed cheeks and nose indicating cold temperature. Hyper-realistic skin details.",
        "eyes": "Striking hazel-green irises, sharp focus, direct eye contact. Long eyelashes catching tiny white snowflakes and frost particles.",
        "hair": "Jet black, straight hair, slightly windblown with loose strands crossing the face. Sprinkled with fresh white snowflakes.",
        "expression": "Neutral to soft allure, lips slightly parted, serene and intimate."
      }
    },
    "attire_and_styling": {
      "clothing": "Chunky, coarse-knit wool scarf or high-collar sweater in brownish-grey earth tones.",
      "texture_details": "Fabric fibers visible, accumulation of fresh, fluffy snow on the knitwear.",
      "makeup": "Minimalistic 'no-makeup' look, natural lip color, emphasis on natural flush."
    },
    "environment": {
      "setting": "Outdoor winter scene, snowy day.",
      "atmosphere": "Falling snow, cold air, ethereal winter vibe.",
      "foreground_elements": "Large, out-of-focus snowflakes (bokeh) floating close to the lens."
    },
    "lighting": {
      "type": "Soft, diffuse natural overcast light.",
      "quality": "Even illumination, no harsh shadows, soft catchlights in eyes.",
      "color_tone": "Cool tones with contrasting warm skin flush."
    },
    "camera_settings": {
      "shot_type": "Extreme close-up portrait (macro focus on eyes).",
      "lens": "85mm or 105mm portrait lens.",
      "aperture": "f/1.8 to f/2.8 (shallow depth of field).",
      "focus": "Razor-sharp focus on irises and eyelashes, blurred foreground snow and background.",
      "style": "Cinematic photography, high resolution, 8k."
    },
    "technical_modifiers": [
      "Ultra Photorealistic",
      "Unreal Engine 5 render style",
      "Subsurface scattering",
      "Volumetric lighting",
      "Ray tracing",
      "Fine art portrait",
      "Detailed texture",
      "Raw photo"
    ],
    "mood": "Intimate, serene, chilly, ethereal, captivating."
  }
}
```

## Ultra-Photorealistic Winter Portrait Macro Focus

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_structure": {
    "subject": {
      "demographics": "Young  woman, mid-20s",
      "facial_features": {
        "skin": "Pale porcelain skin with visible natural texture, pores, and light freckles. Rosy flushed cheeks and nose indicating cold temperature. Hyper-realistic skin details.",
        "eyes": "Striking hazel-green irises, sharp focus, direct eye contact. Long eyelashes catching tiny white snowflakes and frost particles.",
        "hair": "Jet black, straight hair, slightly windblown with loose strands crossing the face. Sprinkled with fresh white snowflakes.",
        "expression": "Neutral to soft allure, lips slightly parted, serene and intimate."
      }
    },
    "attire_and_styling": {
      "clothing": "Chunky, coarse-knit wool scarf or high-collar sweater in brownish-grey earth tones.",
      "texture_details": "Fabric fibers visible, accumulation of fresh, fluffy snow on the knitwear.",
      "makeup": "Minimalistic 'no-makeup' look, natural lip color, emphasis on natural flush."
    },
    "environment": {
      "setting": "Outdoor winter scene, snowy day.",
      "atmosphere": "Falling snow, cold air, ethereal winter vibe.",
      "foreground_elements": "Large, out-of-focus snowflakes (bokeh) floating close to the lens."
    },
    "lighting": {
      "type": "Soft, diffuse natural overcast light.",
      "quality": "Even illumination, no harsh shadows, soft catchlights in eyes.",
      "color_tone": "Cool tones with contrasting warm skin flush."
    },
    "camera_settings": {
      "shot_type": "Extreme close-up portrait (macro focus on eyes).",
      "lens": "85mm or 105mm portrait lens.",
      "aperture": "f/1.8 to f/2.8 (shallow depth of field).",
      "focus": "Razor-sharp focus on irises and eyelashes, blurred foreground snow and background.",
      "style": "Cinematic photography, high resolution, 8k."
    },
    "technical_modifiers": [
      "Ultra Photorealistic",
      "Unreal Engine 5 render style",
      "Subsurface scattering",
      "Volumetric lighting",
      "Ray tracing",
      "Fine art portrait",
      "Detailed texture",
      "Raw photo"
    ],
    "mood": "Intimate, serene, chilly, ethereal, captivating."
  }
}
```

## Cozy Firelight Intimate Portrait Prompt

> Fotogerçekçi, minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "model": "Nano Banana Pro",
  "scene": "Cozy living room at night illuminated by fireplace and warm ambient lights",
  "subject": {
    "type": "Young woman",
    "pose": "Leaning slightly forward while seated on a plush armchair, shoulders relaxed",
    "expression": "Calm, intimate, subtly seductive confidence",
    "gaze": "Direct eye contact with the camera",
    "emotion": "Warmth, self-assurance, quiet allure"
  },
  "appearance": {
    "hair": {
      "color": "Soft rose-blonde",
      "style": "Loose, natural waves with slight tousle"
    },
    "skin": "Smooth natural complexion with visible realistic texture",
    "makeup": {
      "style": "Polished but minimal",
      "details": [
        "Defined brows",
        "Soft eye makeup",
        "Deep berry lipstick with satin finish"
      ]
    }
  },
  "attire": {
    "top": "White fitted sleeveless crop top",
    "bottoms": "Light gray relaxed lounge pants",
    "accessories": [
      "Small hoop earrings",
      "Delicate waist chain"
    ],
    "style_note": "Comfort-first, intimate at-home elegance"
  },
  "environment": {
    "location": "Warm, intimate living room",
    "background_elements": [
      "Lit fireplace with visible flames",
      "Bookshelf with books and decor",
      "Soft string lights",
      "Indoor plants",
      "Knitted blankets and cushions"
    ],
    "atmosphere": "Cozy, inviting, softly romantic"
  },
  "lighting": {
    "primary": "Warm firelight from the fireplace",
    "secondary": "Soft ambient fairy lights",
    "effect": "Golden highlights on skin and hair, gentle shadows for depth"
  },
  "camera": {
    "angle": "Eye-level portrait",
    "lens": "50mm portrait lens",
    "depth_of_field": "Shallow, subject in sharp focus with creamy background blur",
    "framing": "Vertical, intimate close-to-mid shot"
  },
  "color_palette": {
    "dominant": ["warm amber", "soft beige"],
    "accents": ["rose tones", "charcoal gray"]
  },
  "mood": "Intimate, confident, cozy",
  "style": {
    "aesthetic": "Lifestyle glamour realism",
    "realism": "Photorealistic",
    "texture": "Visible fabric weave, natural skin highlights",
    "post_processing": "Warm cinematic color grading, subtle contrast, light vignette"
  },
  "details": {
    "firelight_reflection": "Soft glow reflected in eyes",
    "background_blur": "Smooth bokeh from string lights",
    "motion": "Still, quiet moment"
  },
  "themes": [
    "Comfort and confidence",
    "Soft power",
    "Intimacy without effort",
    "At-home elegance"
  ],
  "quality": "Ultra-detailed, high dynamic range, cinematic lifestyle portrait"
}
```

## Y2K Cyber-Goth Portrait with CRT Monitors Prompt

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_data": {
    "subject": {
      "description": "Young woman with pale skin and long, straight, messy platinum white hair.",
      "makeup": "Heavy dark smoky eyeshadow, gothic aesthetic, nude lips.",
      "expression": "Nonchalant, sipping from a straw, direct gaze."
    },
    "outfit": {
      "clothing": "Tight-fitting white long-sleeved bodysuit or jumpsuit with a deep V-neck and ruffled 'lettuce-edge' cuffs.",
      "style": "Y2K, futuristic minimalism, cyber-goth."
    },
    "action": {
      "pose": "Sitting down, knees bent.",
      "hands": "Right hand holding a clear plastic cup with a dark blue drink and a straw near her mouth. Left hand extending a television remote control directly towards the camera lens, creating a forced perspective."
    },
    "environment": {
      "background": "A wall stacked with vintage CRT television monitors.",
      "screen_content": "The monitors are all displaying a glowing, cyan-green ring or vortex pattern against a dark background.",
      "atmosphere": "Cyberpunk, retro-tech, surveillance room vibe, liminal space."
    },
    "lighting_and_style": {
      "lighting": "Cool blue ambient lighting mixed with harsh direct flash photography.",
      "camera_angle": "Eye-level shot with wide-angle distortion on the hand/remote.",
      "aesthetic": "90s sci-fi, lo-fi aesthetic, cold tones, cinematic, vaporwave."
    }
  },
  "full_prompt": "A hyper-realistic photo of a pale goth girl with long messy platinum white hair and heavy smoky eyeshadow, sitting in front of a wall of stacked retro CRT televisions. The screens display glowing green ring portals. She is wearing a white form-fitting jumpsuit with long sleeves and ruffled cuffs. She is sipping a dark blue drink from a plastic cup with a straw, while her other hand extends a remote control directly towards the camera lens, creating a forced perspective. Cool blue ambient lighting, flash photography style, cyberpunk atmosphere, Y2K aesthetic."
}
```

## Generating 'Meme Hybrid' Beauties using Nano Banana Pro

> Görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Experimental generation of meme hybrid beauties. Combination of Artificial Girlfriend × {argument name="X factor" default="X"}
```

## Where's Wally Meme Character Prompt

> Minimal karakter görseli üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
every known meme character in the style of "Where's Wally"
```

## Intimate Studio Portrait with Fairy Lights Prompt

> Minimal, stüdyo ışıklı portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "Objective": "Create a soft, intimate studio portrait conveying warmth, comfort, and quiet emotion",
  "PersonaDetails": {
    "Subject": {
      "Type": "Young woman",
      "Pose": "Seated comfortably, hugging herself",
      "Hair": "Short dark hair with loose natural strands framing the face",
      "Makeup": "Minimal, natural",
      "Skin": "Natural skin texture, subtle imperfections preserved",
      "Expressions": [
        "Calm, introspective",
        "Gentle, warm smile"
      ]
    }
  },
  "WardrobeAndProps": {
    "Clothing": "Oversized {argument name="sweater color" default="ivory"} knit sweater",
    "Props": "Warm white fairy lights delicately wrapped around the body",
    "FabricInteraction": "Soft glow diffusing through thick knit texture"
  },
  "SceneDescription": {
    "Environment": "Minimalist studio setup",
    "Background": "Neutral dark gray backdrop",
    "Atmosphere": "Quiet, cozy, intimate"
  },
  "Composition": {
    "Framing": "Mid-length portrait",
    "Focus": "Sharp focus on face and sweater texture",
    "DepthOfField": "Shallow depth of field",
    "NegativeSpace": "Clean, uncluttered"
  },
  "LightingAndMood": {
    "LightingStyle": "Soft diffused studio lighting",
    "Shadows": "Subtle, gentle shadow falloff",
    "Glow": "Dreamy warm glow from fairy lights",
    "Mood": "Cozy, reflective, comforting"
  },
  "ArtDirection": {
    "Style": "Minimalist editorial photography",
    "Aesthetic": "Winter comfort, intimate softness",
    "TextureEmphasis": "Knitted fabric, skin, light diffusion"
  },
  "PhotographyStyle": {
    "Genre": "Studio portrait photography",
    "CinematicFeel": "Soft, film-like rendering",
    "DetailLevel": "High detail without harsh sharpness"
  },
  "NegativePrompt": [
    "harsh lighting",
    "fashion glamour",
    "heavy makeup",
    "oversaturated colors",
    "busy background",
    "plastic skin",
    "hard shadows"
  ],
  "ResponseFormat": {
    "Type": "Two poses or two expressions",
    "Orientation": "Portrait",
    "AspectRatio": "2:3"
  }
}
```

## Photorealistic Omikuji (Fortune Slip) Design

> Fotogerçekçi, minimal karakter görseli üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
[Purpose]
Based on the attached image, generate a completely original visual of a Japanese “omikuji” fortune slip.

[ABSOLUTE PRIORITY RULES]
- Render strictly as photorealistic real-world photography
- Illustration, anime, CG, painterly styles are strictly forbidden
- Real camera optics, natural lighting, realistic depth of field are mandatory
- Skin texture, pores, fine hair, fabric fibers, and paper texture must match real high-resolution photography
- The attached image is used ONLY as a design reference, never as a rendering style reference

[RENDERING METHOD — TOP PRIORITY]
- Photorealistic live-action photograph
- Natural skin tones and realistic light falloff
- No stylization, no exaggerated features

[COMPOSITION]
- Vertical composition
- Omikuji occupies approximately 25–30% of the frame
- Omikuji does not cover the face
- Text surface faces directly forward
- Background softly blurred

[OMIKUJI DESIGN — CRITICAL]
- Omikuji design must be structurally derived from the attached image
- Use the attached image’s main, secondary, and accent colors exactly
- Convert visual motifs into borders, frames, and paper textures
- Generic shrine or template designs are forbidden

[FORTUNE SELECTION — RANDOM]
~Auto reasoning~
Select exactly ONE:
“{argument name="Fortune" default="Great Blessing / Middle Blessing / Small Blessing / Blessing / Future Blessing / Curse / Great Curse"}”
~End auto reasoning~

[FORTUNE TITLE]
- Vertical Japanese writing
- Bold, clean traditional-style font
- Placed at the top of the omikuji

[TEXT CONTENT — STRICT ALIGNMENT]
- Content must perfectly match the selected fortune
- 2–4 vertical Japanese lines only
- No mixed or contradictory meanings

[TEXT READABILITY]
- Black ink on white paper
- No glow, no shadow, no overlay
- Clear spacing and legibility

[PEOPLE CONTROL — STRICT]
- A person may appear ONLY if a character exists in the attached image
- The person must be rendered as a real human photographed in real life
- No new characters may be introduced

[BEAUTY & FACIAL QUALITY — CRITICAL]
- The person must be visually beautiful and well-balanced in appearance
- Symmetrical facial structure with harmonious proportions
- Clear skin with healthy texture and natural highlights
- Refined facial features without exaggeration
- Calm, composed, and confident expression
- Clean grooming, well-shaped hair, and tidy overall appearance
- Beauty must feel natural and realistic, not artificial or stylized

[FACE VISIBILITY & QUALITY]
- Face fully visible and unobstructed
- Eyes, nose, mouth, and jawline clearly defined
- Face placed in the upper-center of the frame
- Sharp focus, high resolution
- No blur, deformation, cropping, or collapse

[OBJECT POSITIONING]
- Omikuji held at chest to upper-abdomen height
- Hands visible and natural
- Face and omikuji must not overlap

[CAMERA FRAMING]
- Bust-up or waist-up composition
- Balanced resolution priority between
```

## Stylized Portrait with Paint Splashes and CRT Glow

> Sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Convert this image( reference picture attached) into a dramatic, stylized portrait (use the same face as the uploaded photo),  aspect ratio, featuring a dark, almost silhouetted figure in profile looking to the left. The background is a deep electric blue. Intense black and sapphire paint splashes burst outward from the head and shoulders, creating powerful motion energy. Ultra sharp lighting, cinematic contrast, HD photo.
```

## Cinematic Train Window View in European Spring

> Fotogerçekçi, sinematik manzara üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
First-person passenger-seat perspective inside a modern European train, camera positioned beside the right-side window. The train is smoothly turning right along curved tracks, visible through the lower edge of the window. Foreground shows slight motion blur on nearby grass and trackside elements, while the midground remains crisp.
Outside scenery captures early European spring: vibrant green grasslands partially covered with thin, melting snow patches, damp soil visible beneath. Small wildflowers and fresh vegetation emerge through the snow. Gentle hills transition into tall, snow-dusted mountains in the far distance, softly layered with atmospheric haze.
Sky is pale blue with scattered spring clouds, sunlight diffused and natural, casting soft highlights on snow and grass. Interior window glass shows subtle reflections, faint scratches, and light dust particles catching the sun. Calm, peaceful mood, quiet travel moment.
Ultra-realistic, cinematic composition, wide-angle lens, deep depth of field, natural color grading, high dynamic range, 8K detail, realistic lighting, physically accurate materials.
```

## Candid Snapshot Hugging a Giant Teddy Bear

> Fotogerçekçi hayvan görseli üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "type": "image_generation_prompt",
  "style_preset": "photographic_snapshot",
  "subject": {
    "demographics": "Young woman, light skin tone with visible freckles, petite fit physique",
    "hair": "Long straight platinum white-blonde hair, loose and falling over shoulders",
    "face": "Bright happy smile showing teeth, natural makeup, fresh-faced look"
  },
  "attire": {
    "top": "Tight dark {argument name="top color" default="olive green"} ribbed tank top/camisole, cropped fit",
    "bottom": "Cream/white pajama shorts with a pattern of small brown teddy bears",
    "accessories": "Small text tattoo on inner right forearm, barefoot"
  },
  "pose": {
    "action": "Sitting with knees bent on a grey sofa, hugging a giant {argument name="bear color" default="beige"} plush teddy bear, hands gently holding the bear's snout/nose area",
    "body_language": "Affectionate, cozy, cheerful, relaxed"
  },
  "environment": {
    "background": "Indoor bedroom setting, large grey sectional sofa, beige tufted velvet headboard visible behind, vanity mirror with hollywood-style light bulbs in background",
    "lighting": "Soft natural indoor lighting, even illumination"
  },
  "technical_parameters": {
    "quality": "Raw photo, realistic skin texture, 4k, high resolution, candid social media style",
    "camera_angle": "Eye level, medium full shot"
  },
  "positive_prompt_string": "A photorealistic candid snapshot of a smiling young woman with platinum blonde hair and freckles sitting on a grey sofa hugging a giant beige teddy bear. She is holding the bear's snout with both hands. She wears an olive green ribbed crop top and cream shorts with a teddy bear print. In the background, a beige tufted headboard and a vanity mirror with lights are visible. Cozy bedroom atmosphere, 8k, highly detailed.",
  "negative_prompt_string": "cartoon, anime, 3d render, painting, drawing, bad anatomy, deformed hands, missing fingers, extra limbs, blur, noise, low quality, watermark, text, shoes, heavy makeup, dark lighting"
}
```

## Cottagecore Lolita Pin-up in a Retro Kitchen

> Fotogerçekçi, sinematik kadın figürlü görsel üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
beautiful young western woman, 20-22 years old, pale skin, striking blue-green eyes, heavy dark dramatic makeup, bold red lipstick, long straight blonde hair in high twin ponytails tied with big {argument name="ribbon color" default="red"} satin ribbons, innocent yet seductive expression, soft blush on cheeks, extremely detailed face, photorealistic skin texture, freckles very subtle",
  
  "scene": "cozy retro kitchen, vintage {argument name="cabinet color" default="pistachio-mint green"} cabinets, white tiled floor with delicate floral pattern, warm morning sunlight coming through window, soft cozy atmosphere",
  
  "clothing": "white off-shoulder frilly mini dress, very short puff sleeves with delicate ribbon ties, ruffled skirt, thin white cotton fabric, slightly sheer, subtle bow details, innocent cottagecore lolita style but sexy",
  
  "legs_and_shoes": "long white thigh-high sheer stockings with delicate lace tops, shiny burgundy red mary-jane platform heels with thick heels, classic 50s-60s style",
  
  "pose": "sitting on tiled kitchen floor in corner between cabinets, knees bent and pulled up slightly, one hand gently touching thigh lifting skirt a little, relaxed yet alluring pose, looking directly at camera with soft intense gaze",
  
  "props_and_details": "scattered fresh strawberries on the floor, chocolate bar pieces, strawberry chocolate cake on vintage plate, cup of hot chocolate with steam, small red strawberries everywhere, cozy domestic atmosphere, soft shadows, cinematic lighting, golden hour warm tones",
  
  "style_and_quality": "ultra detailed, photorealistic, 8k, sharp focus, film photography aesthetic, soft bokeh background, realistic skin pores and fabric texture, professional fashion photography, highly detailed, masterpiece",
  
  "negative_prompt": "deformed, blurry, low quality, bad anatomy, extra limbs, poorly drawn face, bad hands, watermark, text, signature, overexposed, underexposed, cartoon, 3d render, anime, plastic skin, uncanny valley",
  
  "technical": {
    "aspect_ratio": "3:4",
    "style_influences": ["vintage pin-up", "coquette aesthetic", "cottagecore", "soft glamour photography", "lana del rey aesthetic"],
    "lighting": "soft natural window light, warm golden tones, gentle rim light, subtle fill light",
    "color_palette": ["mint green", "creamy white", "deep burgundy", "rich chocolate brown", "bright red strawberry accents"]
  }
}
```

## Cinematic Alpine Travel Scene with Zootopia Characters Prompt

> Fotogerçekçi, sinematik karakter görseli üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A cinematic winter travel moment set at a quiet Alpine mountain station just after snowfall. A young woman stands near the edge of a snow-dusted platform, wearing a matte black puffer jacket layered over a soft neutral sweater, dark winter jeans, and insulated boots. Her posture is relaxed and confident, hands tucked into her jacket pockets, breath faintly visible in the cold air. She has a calm, self-assured expression with natural, realistic skin texture and subtle winter glow.
Beside her, {argument name="character 1" default="Nick Wilde from Zootopia"} leans casually against a metal railing, arms loosely folded, wearing his signature green shirt and striped tie, giving a knowing side-smirk as if mid-conversation. A few steps away, {argument name="character 2" default="Judy Hopps"} stands atop a snow-covered luggage crate, adjusting her blue police uniform with an upbeat, alert expression, ears slightly raised and lively.
In the background, towering snow-covered Alpine peaks fade into a soft atmospheric haze. A red mountain train slowly departs the station, creating gentle motion blur and a sense of quiet journey. Cold winter daylight with soft, diffused lighting reflecting off the snow, realistic grounded shadows, ultra-detailed textures, crisp winter air, and cinematic depth of field. Photorealistic female subject seamlessly blended with high-quality animated characters. Travel-film aesthetic, emotionally warm yet minimal, high resolution, 4:5 aspect ratio.
```

## Candid Subway Escalator Snapshot with Extreme Body Proportions

> Fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "subject": {
    "description": "Young woman with platinum blonde hair featuring pink highlights",
    "hair": "Shoulder-length, wavy platinum blonde with visible {argument name="hair highlight color" default="pink"} sections, casual texture",
    "face": "Slight smile, looking back over shoulder at camera, natural makeup",
    "body_proportions": {
      "build": "hyper-curvy athletic, extreme hourglass silhouette",
      "bust": "voluminous, heavy, naturally weighted with clear gravity effect, projecting outward, creating tension on the thin bikini straps",
      "waist": "extraordinarily narrow, cinched, high-definition abdominal tone, visible vertical 'Ab crack' line",
      "hips": "wide, flared, significantly wider than the ribcage and shoulders",
      "legs": "thick, muscular thighs with toned definition, wide stance",
      "skin_details": "smooth even tan, realistic skin folds at the hip-waist junction"
    },
    "pose": "Standing on escalator, body angled away from camera, head turned to look back, right arm down, left arm partially visible"
  },
  "attire": {
    "jacket": "brown leather bomber jacket, white abstract pattern on back, ribbed cuffs and hem",
    "bottoms": "Light blue wash ripped denim jeans, high-waisted, fitted, with back pocket detail",
    "accessories": "None visible"
  },
  "setting": {
    "location": "Subway escalator",
    "foreground": "Silver metal escalator steps and handrails, moving downwards, {argument name="location" default="japanese subway station"}",
    "background": "Tiled wall, overhead lights, 'City Line' sign in distance, blurred background elements",
    "clutter": "None"
  },
  "camera": {
    "shot_type": "Medium shot, capturing subject from waist up",
    "angle": "Slightly low angle, looking up at subject",
    "framing": "Vertical (portrait orientation)",
    "focal_length": "26mm (iPhone main camera equivalent)",
    "depth_of_field": "Moderate, background slightly blurred but recognizable",
    "perspective": "Handheld, candid snapshot"
  },
  "lighting": {
    "source": "Fluorescent overhead subway lighting",
    "quality": "Mixed color temperature, slightly cool, casting soft shadows",
    "direction": "Overhead and ambient"
  },
  "mood_and_expression": {
    "emotion": "Casual, confident, slight smile",
    "gaze": "Directly at the camera",
    "atmosphere": "Urban, candid, everyday moment"
  },
  "style_and_realism": {
    "aesthetic": "Raw photo, unposed, spontaneous",
    "realism_level": "High, showing natural textures of clothing and skin",
    "imperfections": "Slight grain, natural light variations",
    "processing": "Unfiltered, natural colors"
  }
}
```

## Urban Street Portrait with Cartoon Inner Self Duo

> Fotogerçekçi, minimal portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Transform this image [Upload Your Image] into a 64K DSLR shot resolution of A creative urban street portrait featuring a young man (same face as the uploaded image) sitting on a curb in a quiet city street, paired with a stylized cartoon illustration of himself placed beside him. The real-life subject (same face as the uploaded image) is seated casually on a concrete sidewalk edge, resting his head on one hand in a bored, contemplative pose. He looks slightly upward with a neutral, introspective expression, conveying a sense of quiet thoughtfulness and urban solitude. He wears a muted maroon cable-knit sweater with a relaxed fit, dark loose-fitting denim jeans with subtle stitched details near the cuffs, and worn brown leather boots. Accessories include layered silver chain dog tag with the name "{argument name="dog tag text" default="[Add Text]"}" written on it, rings on his fingers, black-framed glasses, and a light-coloured baseball cap with bold embroidered lettering on the front. His hair is short, dark hair, a well-groomed beard texture and character. Next to him on the sidewalk sits a small cartoon version (same face as the uploaded image) of himself, matching his outfit and pose exactly—same sweater, jeans, boots, cap, glasses, and facial expression. The illustrated character has clean outlines, warm muted colors, and a soft shaded, hand-drawn animation style, creating a playful contrast between realism and illustration. The cartoon figure is proportionally smaller, emphasizing a companion-like or inner-self concept. The background features textured cobblestone pavement, a curb edge, and a building facade with muted yellow walls and green-tiled brickwork near a window. The color palette is earthy and subdued, with natural daylight providing soft, even lighting and realistic shadows. The overall composition blends street photography, fashion portraiture, and mixed-media digital art, evoking themes of identity, self-reflection, and creativity.
Style & Mood Keywords: Urban street photography, casual fashion portrait, mixed media art, real and cartoon character duo, introspective mood, muted earthy tones, soft natural light, realistic textures, creative storytelling, high-resolution detail, cinematic realism. Octane render & Unreal Engine
```

## Generating Iizuna (Weasel Spirit) based on a dream

> Görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
I tried generating several images of the Iizuna (weasel spirit) that appeared in my dream a long time ago using Nano Banana, and this is the closest one so far. It would be perfect if the ears were longer and the fingers were human-like.
```

## Candid Snapshot of Woman Hugging a Giant Teddy Bear

> Fotogerçekçi hayvan görseli üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "type": "image_generation_prompt",
  "style_preset": "photographic_snapshot",
  "subject": {
    "demographics": "Young woman, light skin tone with visible freckles, petite fit physique",
    "hair": "Long straight platinum white-blonde hair, loose and falling over shoulders",
    "face": "Bright happy smile showing teeth, natural makeup, fresh-faced look"
  },
  "attire": {
    "top": "Tight dark olive green ribbed tank top/camisole, cropped fit",
    "bottom": "Cream/white pajama shorts with a pattern of small brown teddy bears",
    "accessories": "Small text tattoo on inner right forearm, barefoot"
  },
  "pose": {
    "action": "Sitting with knees bent on a grey sofa, hugging a giant beige plush teddy bear, hands gently holding the bear's snout/nose area",
    "body_language": "Affectionate, cozy, cheerful, relaxed"
  },
  "environment": {
    "background": "Indoor bedroom setting, large grey sectional sofa, beige tufted velvet headboard visible behind, vanity mirror with hollywood-style light bulbs in background",
    "lighting": "Soft natural indoor lighting, even illumination"
  },
  "technical_parameters": {
    "quality": "Raw photo, realistic skin texture, 4k, high resolution, candid social media style",
    "camera_angle": "Eye level, medium full shot"
  },
  "positive_prompt_string": "A photorealistic candid snapshot of a smiling young woman with platinum blonde hair and freckles sitting on a grey sofa hugging a giant beige teddy bear. She is holding the bear's snout with both hands. She wears an {argument name="top color" default="olive green"} ribbed crop top and cream shorts with a teddy bear print. In the background, a beige tufted headboard and a vanity mirror with lights are visible. Cozy bedroom atmosphere, 8k, highly detailed.",
  "negative_prompt_string": "cartoon, anime, 3d render, painting, drawing, bad anatomy, deformed hands, missing fingers, extra limbs, blur, noise, low quality, watermark, text, shoes, heavy makeup, dark lighting"
}
```

## Illustrating a Showa-Era Boss as a Mountain Guide

> Manzara üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Create an illustration comparing an incompetent Showa-era boss to a "mountain guide walking ahead without a map".
```

## Ultra Photoreal Museum Mirror Kiss Selfie with Identity Lock

> Fotogerçekçi selfie fotoğrafı üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "generation_request": {
    "meta_data": {
      "tool": "NanoBanana Pro",
      "task_type": "photoreal_museum_mirror_kiss_ceiling_fresco",
      "version": "v1.0_MUSEUM_FRESCO_MIRROR_KISS_ID_LOCK_ULTRA_REAL_EN",
      "priority": "highest"
    },
    "references": {
      "reference_image_1": {
        "source": "UPLOAD_REFERENCE_IMAGE (REQUIRED)",
        "purpose": "ABSOLUTE_IDENTITY_POSE_COMPOSITION_BACKGROUND_LOCK",
        "strict_lock": true,
        "lock_strength": 1.0,
        "preserve_framing": true,
        "preserve_pose": true,
        "preserve_phone_position": true,
        "preserve_hand_positions": true,
        "preserve_kiss_contact": true,
        "preserve_outfit_colors": true,
        "preserve_background_ceiling_fresco": true,
        "preserve_architecture_lines": true,
        "preserve_lighting_mood": true,
        "preserve_face_identity": true,
        "preserve_facial_proportions": true,
        "no_beautify_no_face_morph": true,
        "no_age_shift": true,
        "no_identity_blending": true
      }
    },
    "identity_rules": {
      "preserve_identity": true,
      "identity_lock_strength": 1.0,
      "face_similarity_priority": "MAX",
      "same_two_subjects_only": true,
      "no_identity_blending": true,
      "no_face_morph": true,
      "no_beautify": true,
      "no_age_shift": true
    },
    "output_settings": {
      "aspect_ratio": "match_reference",
      "orientation": "portrait",
      "resolution_target": "ultra_high_res",
      "render_style": "ultra_photoreal_candid_museum_lifestyle",
      "sharpness": "crisp_subject_soft_background",
      "film_grain": "very_subtle_sensor_noise",
      "color_grade": "true_to-life_warm_indoor",
      "dynamic_range": "high",
      "skin_tone": "natural_true_to_reference"
    },
    "camera": {
      "camera_style": "smartphone mirror photo (natural, not overprocessed)",
      "lens": "24mm_equivalent",
      "aperture": "f/1.8",
      "shutter_speed": "1/120",
      "iso": 640,
      "white_balance": "indoor_warm_3600K",
      "focus_mode": "face_detect_af",
      "focus_priority": "faces_then_phone_edges",
      "realism_notes": "realistic mirror smudges/dust, gentle phone HDR, slight wide-angle perspective, no artificial sharpening halos"
    },
    "global_scene": {
      "setting": "grand baroque/renaissance interior with ornate columns and a dramatic fresco ceiling above",
      "lighting": "soft ambient indoor light, natural falloff, no harsh flash; subtle highlights on hair and jackets",
      "mood": "romantic, elegant, candid, museum-date vibe"
    },
    "subjects": {
      "group": {
        "count": 2,
        "description": "exactly two people in a mirror selfie, kissing; one arm around waist; phone held up covering part of faces",
        "wardrobe": {
          "male": "dark suit or dark jacket, clean minimal, no logos",
          "female": "white/cream coat or blazer, clean minimal, no logos"
        }
  }
```

## Photorealistic Tropical Beach Scene Prompt

> Fotogerçekçi sahil sahnesi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_type": "photorealistic_image_generation",
  "subject": {
    "description": "Young woman with fair skinned tone.",
    "hair": "Long straight blonde hair extending past the waist, styled with a pink tropical flower tucked behind the left ear.",
    "expression": "Calm, relaxed expression, looking slightly off-camera."
  },
  "attire": {
    "type": "String bikini",
    "pattern": "White base with a vibrant floral print featuring red, yellow, and orange flowers with green leaves.",
    "details": "Triangle top and tie-side bottoms."
  },
  "pose": {
    "body_position": "Sitting on white sand, legs extended diagonally toward the bottom left, leaning back on left hand for support.",
    "hand_placement": "Right hand raised, gently touching the neck/shoulder area.",
    "orientation": "Full body visible, angled slightly toward the right."
  },
  "environment": {
    "location": "Tropical {argument name="location" default="bali beach"} with white sand and clear turquoise water.",
    "background": "Deep blue sky with faint clouds. Two distinct island peaks visible on the horizon line.",
    "details": "Gentle waves washing onto the shore. Distant figures of people swimming and walking on the beach."
  },
  "lighting_and_atmosphere": {
    "lighting": "Bright, direct natural sunlight creating high contrast and sharp shadows on the sand.",
    "mood": "Serene, vacation vibe, summery.",
    "color_palette": "Vibrant blues, warm sand tones, natural skin tones, bright floral colors."
  },
  "technical_specifications": {
    "quality": "4k, Ultra HD, high resolution, highly detailed texture.",
    "style": "Realistic photography, candid shot.",
    "focus": "Sharp focus on the subject with slightly softer background depth."
  }
}
```

## Y2K Influencer Flash Photo with Pink Highlights

> Minimal fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_structure": {
    "subject": {
      "demographics": "Young woman, light skin tone",
      "hair": "Long straight deep brown hair with vivid {argument name="highlight color" default="bubblegum-pink"} chunky highlights framing the face, center part",
      "expression": "Playful pout with slightly raised chin, eyes locked directly on the camera",
      "pose": "Standing front-facing, elbows bent outward, both hands pulling hair strands away from shoulders"
    },
    "outfit": {
      "top": "Black strapless corset top with a sweetheart neckline, matte finish, and visible boning",
      "accessories": [
        "Black lace fingerless gloves extending past wrists",
        "Silver metallic choker with circular industrial details",
        "Low-slung silver chain belt draped across hips"
      ]
    },
    "makeup": {
      "eyes": "Bold winged eyeliner, thick lashes, clean sculpted brows",
      "lips": "Glossy soft-pink lipstick with high shine"
    },
    "environment": {
      "location": "Indoor gallery-style hallway",
      "background": "Large framed contemporary artwork on a beige wall featuring a dark blue abstract silhouette in motion"
    },
    "lighting_and_style": {
      "aesthetic": "Early-2000s digital camera aesthetic, Y2K influencer flash style",
      "lighting": "Strong direct on-camera flash producing shiny skin highlights and deep background falloff",
      "quality": "Sharp subject focus, realistic textures, raw candid snapshot vibe"
    }
  }
}
```

## Photorealistic Indoor Mirror Selfie with Dog

> Fotogerçekçi selfie fotoğrafı üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_type": "photorealistic indoor mirror selfie",
  "main_composition": "rear three-quarter back view of a single young woman standing confidently near a large bright window, looking back over her right shoulder with a subtle playful expression, head slightly tilted, relaxed pose with slight back arch and hip tilt emphasizing curves, black dog visible in lower right foreground resting near windowsill, natural daylight flooding modern bright interior",
  "subject": {
    "description": "beautiful young woman in her early 20s, attractive feminine features with light glamorous makeup (bold red matte lipstick, defined eyeliner, subtle contour), large expressive eyes visible in profile, fair skin with smooth glow, long straight dark brown or black hair styled in a low side ponytail with loose strands",
    "clothing": "fitted taupe or light brown long-sleeve ribbed turtleneck or mock-neck top with subtle texture, high-waisted shiny gray faux leather or latex leggings with glossy finish and seam details hugging curves",
    "details": "oversized black round-framed glasses, hair slightly tousled with natural volume, confident teasing expression with direct eye contact over shoulder, no visible jewelry or tattoos"
  },
  "props": {
    "dog": "black Labrador retriever partially visible in lower right, head and front paws resting on windowsill or floor, calm relaxed pose adding cute casual home element"
  },
  "environment": {
    "foreground": "white windowsill and lower part of large multi-pane window with blurred outdoor greenery",
    "midground": "woman centered against bright window backdrop",
    "background": "modern bright indoor room with white paneled walls and trim, large floor-to-ceiling style window with white frames letting in abundant natural light, clean minimalist residential interior"
  },
  "lighting_and_atmosphere": "bright natural daylight streaming from large window behind subject, soft even illumination with warm highlights on skin, hair, and glossy leggings, subtle cool tones from window light contrasting shiny fabrics, cozy casual home vibe with fresh daytime feel, high detail photorealistic",
  "technical_quality": "highly detailed, sharp focus on subject with realistic hair strands, ribbed fabric texture, glossy legging reflections, and dog fur details, 8k resolution, professional candid mirror selfie style with natural depth of field softly blurring distant background",
  "negative_prompt_suggestions": "blurry, deformed, extra limbs, frontal view, harsh shadows, overexposed window light, underexposed face, low quality, cartoon, anime, text watermark, extra people, cluttered background, visible phone or selfie artifacts"
}
```

## Cinematic Winter Portrait with Snowflakes

> Sinematik, minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "subject": {
    "description": "Young woman, approximately late teens or early 20s",
    "pose": "Looking back over her shoulder at the viewer, body turned slightly away",
    "expression": "Calm, neutral, slightly melancholic, direct eye contact"
  },
  "face": {
    "skin": "Fair complexion, natural texture, distinct rosy cheeks and nose (cold flush)",
    "eyes": "Large, clear hazel-green eyes, sharp focus, long lashes",
    "lips": "Soft natural pink, closed mouth",
    "makeup": "Minimal to no visible makeup, natural look"
  },
  "hair": {
    "color": "Dark brown",
    "style": "Loosely pulled back into a messy bun or updo",
    "details": "Loose wisps framing the face, covered in varying sizes of white snowflakes"
  },
  "clothing": {
    "main_piece": "Thick, textured woven shawl or blanket wrapped around shoulders",
    "pattern": "Faded paisley or floral motif",
    "colors": "Beige base with muted rust-orange and faded denim blue accents",
    "texture": "Woolen, coarse weave, dusted with fresh snow"
  },
  "accessories": [],
  "environment": {
    "setting": "Outdoor winter scene, rural village",
    "background_elements": [
      "Blurred wooden log cabin or structure on the left",
      "Indistinct group of people in period-style clothing in the distance",
      "Bare tree branches",
      "White snowy ground"
    ],
    "atmosphere": "Cold, snowy, quiet"
  },
  "lighting": {
    "type": "Soft, diffuse natural light",
    "quality": "Overcast sky (flat lighting)",
    "shadows": "Very soft, minimal shadows on face"
  },
  "camera": {
    "perspective": "Eye-level",
    "shot_type": "Medium close-up portrait",
    "focus": "Shallow depth of field (bokeh), sharp focus on eyes and face, blurred background",
    "lens_effect": "Portrait focal length (approx 85mm)"
  },
  "style": {
    "aesthetic": "Cinematic realism with a vintage or painterly quality",
    "mood": "Nostalgic, serene, wintery",
    "visual_treatment": "Soft colors, slight film grain texture, naturalistic"
  }
}
```

## Gothic Lolita Mirror Selfie Prompt

> Minimal, lüks selfie fotoğrafı üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "subject": {
    "description": "Young woman with pale skin and long, straight platinum blonde hair reaching past her shoulders",
    "pose": "Standing mirror selfie pose, holding a black smartphone in one hand to capture the reflection, body slightly angled",
    "features": "Soft, neutral expression, minimal makeup, delicate facial features"
  },
  "fashion_and_apparel": {
    "garment": "Elaborate deep {argument name="dress color" default="purple"} Gothic Lolita-style corset dress",
    "bodice_details": "Satin corset structure with front ribbon lacing, asymmetric neckline adorned with fabric roses, and a connecting lace choker/collar piece",
    "skirt_details": "Voluminous, multi-tiered skirt featuring layers of dark purple satin ruffles and lace trim",
    "style": "Gothic glamour, Victorian-inspired, cosplay aesthetic"
  },
  "composition_and_setting": {
    "environment": "Bright, modern luxury bathroom with white interiors",
    "key_elements": [
      "White marble vanity countertop",
      "Large white freestanding soaking tub in the background",
      "Lit candle in a brown glass jar on the counter",
      "Silver faucet",
      "Crystal chandelier hanging from the ceiling"
    ],
    "framing": "Medium shot (thigh-up) captured via a mirror reflection"
  },
  "lighting_and_aesthetic": {
    "lighting": "High-key natural daylight filling the room, soft shadows, bright and airy atmosphere contrasting with the dark dress",
    "color_palette": "Dominant white and cool grays in the background, contrasting with the deep eggplant and violet tones of the dress"
  },
  "technical_details": {
    "perspective": "First-person mirror selfie perspective",
    "focus": "Sharp focus on the outfit textures (satin, lace) and the subject",
    "device_visibility": "Black smartphone visible in hand blocking part of the torso"
  }
}
```

## Cinematic Portrait with Strong Backlighting and Foreground Clutter

> Sinematik, minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "subject": {
    "description": "Young East Asian woman, positioned in profile turning to look back at the viewer.",
    "pose": "Looking over shoulder, slight head tilt, body angled away from camera.",
    "expression": "Soft, neutral to slightly melancholic, contemplative gaze, lips slightly parted."
  },
  "clothing": {
    "upper_body": "Dark, structured jacket or blazer, possibly pinstriped or textured fabric.",
    "visibility": "Mostly obscured by shadow and foreground elements."
  },
  "hair": {
    "color": "Dark brown to black.",
    "style": "Long, loose, tousled waves, slightly messy texture.",
    "lighting_interaction": "Strongly backlit, creating a glowing halo effect on loose strands (rim lighting)."
  },
  "face": {
    "skin_tone": "Fair/pale with warm undertones.",
    "features": "Soft facial structure, almond-shaped eyes, natural eyebrows.",
    "makeup": "Minimal, 'no-makeup' look, natural lip color."
  },
  "accessories": {
    "visible_items": "None clearly visible due to framing and lighting."
  },
  "environment": {
    "setting": "Cluttered interior space, resembling a workshop, storage room, or old bookstore.",
    "background_elements": "Wooden shelves stacked with indistinct objects, papers, boxes, and plastic packaging.",
    "foreground_elements": "Blurred translucent objects (possibly glass, plastic sheets, or dust covers) creating layers and reflections."
  },
  "lighting": {
    "source": "Natural sunlight streaming through a window on the left.",
    "quality": "Golden hour, warm, diffuse but directional.",
    "effects": "Strong backlighting/rim lighting on hair, volumetric dust motes dancing in the light, lens flares, soft glare, dramatic contrast between light and shadow."
  },
  "camera": {
    "perspective": "Eye-level, shot through a foreground obstruction (glass or clutter).",
    "focus": "Shallow depth of field (bokeh), sharp focus on eyes/face, blurred background and foreground.",
    "lens_character": "Soft focus, film grain simulation, slight bloom effect."
  },
  "style": {
    "aesthetic": "Cinematic, atmospheric, nostalgic, slice-of-life, ethereal.",
    "mood": "Dreamy, intimate, quiet, sentimental.",
    "visual_reference": "Film photography, Japanese photobook style."
  }
}
```

## Hyper-Realistic Cinematic Portrait of Elemental Balance (Fire and Water)

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "Objective": "Create a hyper-realistic cinematic portrait expressing an epic balance between fire and water",
  "PersonaDetails": {
    "Subject": {
      "Type": "Young woman",
      "Pose": "Facing forward, centered in frame",
      "Expression": "Calm, intense, powerful",
      "Gaze": "Direct eye contact with the camera",
      "Hair": {
        "Style": "Wet, slicked back",
        "Details": {
          "FireSide": "Subtle heat glow along hair strands",
          "WaterSide": "Visible water streams and droplets"
        }
      },
      "Skin": "Ultra-detailed natural skin texture"
    }
  },
  "Composition": {
    "Framing": "Perfectly centered portrait",
    "Symmetry": "Exact vertical split down the middle of the face",
    "DepthOfField": "Shallow depth of field",
    "Focus": "Extremely sharp focus on facial features"
  },
  "ElementalSplit": {
    "LeftSide": {
      "Element": "Fire",
      "VisualEffects": [
        "Glowing orange flames",
        "Flying embers",
        "Sparks",
        "Subtle heat distortion"
      ],
      "Lighting": "Warm, dramatic orange lighting"
    },
    "RightSide": {
      "Element": "Water",
      "VisualEffects": [
        "Icy blue water splashes frozen mid-air",
        "Suspended droplets",
        "Fine mist"
      ],
      "Lighting": "Cool, misty blue lighting"
    }
  },
  "LightingAndAtmosphere": {
    "LightingStyle": "Cinematic studio lighting",
    "Contrast": "High contrast with strong warm–cool separation",
    "Background": "Dark, atmospheric, unobtrusive",
    "Mood": "Epic, intense, mythic"
  },
  "ArtDirection": {
    "Style": "Fantasy realism",
    "RealismLevel": "Hyper-realistic",
    "ColorGrading": "Cinematic warm–cool color contrast",
    "DetailQuality": "Ultra-detailed textures and effects"
  },
  "PhotographyStyle": {
    "Genre": "Studio-grade cinematic portrait photography",
    "CameraLook": "High-end professional finish",
    "Resolution": "8K ultra-high resolution"
  },
  "Theme": {
    "Concept": "Elemental balance between fire and water",
    "Symbolism": "Control, harmony, power"
  },
  "NegativePrompt": [
    "cartoon",
    "anime",
    "uneven face split",
    "blurry eyes",
    "flat lighting",
    "oversaturated colors",
    "plastic skin",
    "low detail"
  ],
  "ResponseFormat": {
    "Type": "Single image",
    "Orientation": "Portrait",
    "AspectRatio": "2:3"
  }
}
```

## Early 2000s Digital Camera Snapshot Prompt

> Fotogerçekçi, retro fotoğraf üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "meta": {
    "aspect_ratio": "4:5",
    "quality": "ultra_photorealistic",
    "render_style": "raw digital snapshot realism",
    "grain": "authentic early-2000s compact camera noise",
    "no_ai_artifacts": true
  },

  "camera": {
    "device": "compact Canon digital camera",
    "lens_equivalent": "28–35mm",
    "aperture": "f/2.8",
    "iso": 400,
    "shutter_speed": "1/60 with flash",
    "white_balance": "auto flash",
    "display_effect": "LCD screen glow with slight pixel texture"
  },

  "composition": {
    "shot_type": "close-up",
    "framing": "subject centered within camera LCD screen",
    "outer_frame": "Canon camera body visible around screen",
    "details_visible": [
      "FUNC/SET wheel",
      "DISP button",
      "textured plastic surface",
      "\"IMAGE STABILIZER\" label on side"
    ],
    "perspective": "viewer looking directly at the camera screen"
  },

  "scene": {
    "location": "indoor kitchen",
    "time": "night",
    "background": {
      "elements": [
        "cluttered countertop",
        "metallic kitchen appliances",
        "open shelves with random items"
      ],
      "focus": "softly blurred",
      "lighting": "dim ambient, overpowered by flash"
    },
    "atmosphere": "candid, raw, nostalgic, early-2000s digital camera vibe"
  },

  "lighting": {
    "type": "harsh direct built-in flash",
    "effect": [
      "strong facial highlights",
      "hard shadow falloff",
      "slight shine on lips and hair",
      "flattened but intimate flash look"
    ],
    "contrast": "high",
    "color_temperature": "cool flash tones"
  },

  "subject": {
    "identity": {
      "gender": "female",
      "age_vibe": "early 20s",
      "face_reference": "use facial structure, eye shape, nose proportion, and mouth softness from the attached photo",
      "body": "curvy, tight waist, round hips, full chest",
      "skin": "wet, glowing, subtle pink flush as if from cold night air",
      "hair": {
        "color": "dark brown",
        "state": "slightly wet",
        "behavior": "loose strands falling across face and collarbone"
      }
    },

    "expression": {
      "eyes": "heavy-lidded bedroom eyes looking directly into lens",
      "mouth": "slightly parted lips, relaxed and soft",
      "overall": "warm, wine-softened, flirtatious confidence without posing"
    },

    "pose": {
      "head": "slight tilt toward flash",
      "shoulders": "relaxed, close to frame edge",
      "energy": "caught-in-the-moment, not performing"
    }
  },

  "color_grading": {
    "palette": "slightly muted",
    "undertones": "cool",
    "contrast": "strong flash contrast",
    "screen_effect": "subtle LCD pixel grain and glow"
  },

  "restrictions": {
    "no_text_inside_photo": true,
    "no_logos_on_screen": true,
    "no_watermarks": true,
    "no_studio_lighting": true,
    "no_ai_symmetry": true
  }
}
```

## Pixar-Style 3D Animated Character Portraits

> Sinematik, minimal 3B sahne üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
1. A stylized 3D animated girl with short messy curly ginger hair, light freckles across her cheeks and nose, soft green eyes, warm friendly smile, wearing an oversized textured red knitted cardigan with large buttonsob buttons, a beige cropped tank top underneath, and high-waisted blue jeans, layered silver necklaces, standing in front of a rustic wooden wall, golden hour warm sunlight casting soft shadows, cinematic lighting, shallow depth of field, Pixar-style character design, ultra detailed, soft skin shading, high quality 3D render, warm color palette, cozy autumn vibe. 

2. A whimsical 3D animated-style portrait of a young child with short, messy, curly brown hair and light freckles, wearing an oversized knitted red cardigan over a simple shirt and denim overalls, leaning gently against a rustic wooden wall. The child is gazing upward with a soft, hopeful smile. Warm golden autumn light, shallow depth of field, cinematic lighting, cozy atmosphere, highly detailed textures, soft skin shading, Pixar-style but original character, ultra high resolution, 85mm lens look, bokeh background, warm color palette, dreamy mood.
```

## Grok Identity Lock Prompt for Saree Portrait

> Fotogerçekçi, minimal portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Use the uploaded reference photo as the primary and strict identity reference. The woman in the generated image must be the exact same person as the identity reference identical facial structure, same expressive eyes, same skin tone, same age, same body proportions, and the same thick dark wavy hair. Do not alter her ethnicity, facial features, or body in any way. No face blending, no face swapping, no beautification, no facial modification, and no identity drift. Ignore the identity, facial features, ethnicity, and age of any other uploaded images completely. Preserve true likeness and natural realism at all times. Create a hyper-realistic half body portrait of her leaning against a rustic red brick wall in an outdoor street setting, wearing a bright {argument name="saree color" default="purple"} printed saree with a sleeveless white blouse. Bold earrings, bangles, wristwatch, and a simple ring. Hair in a smooth low bun with center part. Soft pink flowers above, gently blurred foreground, warm golden sunlight, shallow depth of field, ethereal and graceful mood.
```

## Hyper-Realistic Nighttime Portrait with Bengal Tiger

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Use the same face from the reference image without changing facial features 
{
  "prompt": "hyper-realistic nighttime photograph of a beautiful confident young western woman with long voluminous blonde curly hair, dramatic makeup, freckles across her face, big bright smile showing perfect white teeth, heavily tattooed arms, squatting and hugging a massive powerful Bengal tiger from the side, the tiger is roaring powerfully with huge open mouth showing long sharp fangs and pink tongue, tiger's eyes closed in bliss, extremely dramatic lighting, dark night background, cinematic rim light and strong key light from below, moody atmosphere, high contrast, deep pink, photorealistic skin texture, detailed fur, glossy pink puffer jacket with camo pattern, light grey oversized sweatpants, professional wildlife portrait style, shot on Canon EOS R5, 50mm lens, f/1.8, ultra detailed, 8k resolution",
  "negative_prompt": "blurry, low quality, deformed face, bad anatomy, extra limbs, weird hands, plastic skin, cartoon, anime, drawing, painting, illustration, watermark, text, logo, overexposed, underexposed, day time, bright daylight, zoo enclosure, cage bars, leash, collar, people in background, distorted tiger proportions",
  "aspect_ratio": "4:5",
  "style": "photorealistic",
  "lighting": "dramatic cinematic night photography",
  "quality_tags": "masterpiece, best quality, ultra detailed, sharp focus, 8k, RAW photo",
  "camera": "Canon EOS R5, 50mm prime lens, f/1.8, ISO 800",
  "seed": -1
}
```

## Realistic Chinese Woman in School-Inspired Fashion Prompt

> Minimal, lüks moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "subject": {
    "demographics": "Young beautiful Chinese woman, 21-24, fictional, adult",
    "hair": {
      "color": "natural dark brown to black",
      "style": "long, softly wavy, natural casual parting",
      "movement": "falling naturally over shoulders and mostly toward the back",
      "texture": "soft, realistic strands, slightly tousled"
    },
    "face": {
      "shape": "soft oval with gentle jawline, East Asian features",
      "eyes": "almond-shaped, dark brown",
      "nose": "soft straight bridge with delicate tip",
      "lips": "naturally full, muted rosy tone",
      "expression": "calm, confident, relaxed",
      "skin_details": "fair East Asian skin tone, clear complexion",
      "micro_details": "natural skin texture, visible pores, subtle natural blush"
    },
    "body_proportions": {
      "build": "athletic hourglass figure, toned but natural",
      "chest": "D-cup bust size with realistic proportions and natural gravity, balanced with frame",
      "waist_to_chest_ratio": "defined but natural athletic hourglass",
      "shoulders": "soft, rounded, natural slope",
      "overall_impression": "elegant, realistic adult female body proportions"
    },
    "pose": {
      "position": "seated on the tiled edge of an empty indoor pool",
      "legs": "one leg lifted slightly forward, thigh visible, knee slightly bent",
      "upper_body": "torso upright, slightly leaning back supported by one hand behind",
      "arms": "one hand resting near thigh, the other arm placed back for support",
      "gaze": "looking calmly toward the camera"
    },
    "clothing": {
      "outfit_style": "school-uniform inspired casual fashion (adult styling, non-student context)",
      "top": "fitted light pink blouse, buttoned, with natural fabric folds",
      "accessory": "pink bow tie at collar",
      "bottom": "{argument name="skirt pattern" default="pink plaid"} pleated skirt, short length but appropriate adult fit",
      "socks": "white thigh-high stockings with soft elastic edge",
      "footwear": "not clearly visible or out of frame"
    }
  },
  "environment": {
    "location": "indoor empty swimming pool area",
    "background": "cream-beige vertical tiled wall",
    "details": "large window blinds casting striped sunlight shadows across the subject and tiles",
    "lighting": "natural sunlight entering through blinds, strong directional strip highlights on skin and clothing",
    "color_tones": "soft pastel blue tiles, neutral beige wall, natural daylight"
  },
  "camera": {
    "framing": "mid-close to mid-shot, vertical portrait",
    "angle": "slightly forward facing, mild downward perspective",
    "focus": "sharp subject focus with clear detail across scene",
    "composition": "subject centered, strong leading shadow lines"
  },
  "photography_style": {
    "look": "clean, realistic digital photography",
    "exposure": "bright but natural",
    "filters": "none, no dramatic editing"
  },
  "requirements": {
    "model_identity": ""
  }
}
```

## Intimate Late-Night Portrait with Screen Glow

> Fotogerçekçi portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "visual_style": {
    "color_palette": {
      "dominant_colors": [
        { "name": "Cyber-Cyan Screen Glow", "hex_approx": "#00E5FF", "description": "High-brightness cool cyan emitted by the phone screen, illuminating facial contours and moist eye sockets." },
        { "name": "Deep Midnight Indigo", "hex_approx": "#0A0E1A", "description": "Deep background shadows, suggesting the private space of a sleepless night." },
        { "name": "Blushed Peach", "hex_approx": "#FF9E9E", "description": "Flushing on the nose tip, ear roots, and eye corners, presenting an alluring temperature contrast under the cool light." }
      ],
      "tone": "Ultra-cold highlights vs warm skin undertones (Contrast between extremely cold highlights and warm skin base)",
      "saturation": "High contrast, selective saturation (High contrast, localized high saturation)"
    },
    "lighting": {
      "type": "Extreme Close-range Emissive Light (Extremely close-range emissive light)",
      "characteristics": [
        "Light source from a smartphone or tablet (Single light source from phone/tablet)",
        "Hard shadows on one side of the face (Hard shadow on half the face)",
        "Subsurface scattering on skin edges (Red glow translucency on skin edges)"
      ],
      "shadows": "Sharp, dramatic shadows that hide the surroundings (Extremely deep and dramatic dark areas)"
    },
    "composition": {
      "framing": "Macro Close-up / POV (Macro close-up/First-person perspective)",
      "perspective": "Face-to-face on the same pillow (Eye-level on the same pillow)",
      "pose": "Tucked under a duvet, peeking over the edge (Peeking over the edge while hiding under the covers)",
      "visual_focus": "One eye with a reflection of the screen (Screen reflection in the pupil)",
      "depth_of_field": "Extremely Shallow (Only eyelashes and pupils are sharp)"
    },
    "subject_styling": {
      "outfit": "Oversized white t-shirt or nothing visible (Oversized white T-shirt or only shoulders/neck visible)",
      "items": "Messy 'bed-head' bangs, damp-looking skin (Messy fringe, moist-textured skin)",
      "hair_makeup": "Japanese 'Igari' style (Hangover makeup), wet hair strands on face, glossy bitten-lip effect (Wet hair strands, bitten-lip makeup)",
      "expression": "Slightly startled but inviting, dilated pupils, breathing through parted lips (Slightly startled yet inviting, dilated pupils, breathing through parted lips)"
    },
    "environment": {
      "setting": "Under the blankets (Inside the covers)",
      "props": "White wrinkled sheets (White wrinkled sheets)",
      "background": "Pitch black room (Pitch black room)"
    },
    "mood_atmosphere": {
      "keywords": ["Secretive", "Vulnerable", "Forbidden", "Late-night intimacy", "Heart-racing"],
      "vibe_description": "A heart-racing late-night secret, as if the other person is leaning close to your ear in the dark room after the lights are off."
    }
  }
```

## Template for Photoreal Artistic Street Photography

> Fotogerçekçi, sinematik şehir ve sokak sahnesi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{ "generation_request": { "meta_data": { "tool": "NanoBanana Pro", "task_type": "photoreal_artistic_street_photography", "version": "v1.0_STREET_ART_REALISM_SER_EN", "priority": "highest" }, "output_settings": { "aspect_ratio": "4:5", "orientation": "portrait", "resolution_target": "ultra_high_res", "render_style": "ultra_photoreal_candid_film_still", "sharpness": "crisp_but_natural", "film_grain": "subtle_35mm", "color_grade": "restrained_cinematic_realism", "dynamic_range": "natural_not_hdr", "skin_rendering": "real_texture_no_retouch" }, "creative_prompt": { "scene_summary": "Candid artistic street photograph on location in {argument name="city or neighborhood" default="[CITY/NEIGHBORHOOD]"}. A real, unposed moment that feels documentary and emotionally true.", "subject": "A {argument name="age" default="[AGE]"} {argument name="gender" default="[GENDER]"} wearing {argument name="clothing" default="[CLOTHING]"}, caught mid-action: [MICRO-ACTION]. Natural facial expression, slight asymmetry preserved.", "camera": "35mm lens equivalent, eye-level, close but respectful distance, imperfect framing like a real street photographer, focus on the eyes, shallow-to-medium depth of field.", "lighting": "Motivated natural light from [SOURCE: shop window / street lamp / sunset / neon], deep but detailed shadows, no studio lighting.", "environment_details": "Street textures: worn posters, scratched metal, rain-speckled pavement, subtle reflections in glass, real urban clutter, no clean studio background.", "authenticity_markers": "Subtle motion blur on background only, slight halation on highlights, tiny film gate weave, realistic grain, no beauty retouch.", "mood": "[MOOD: melancholic / hopeful / tense / quiet joy], cinematic but believable." }, "negative_prompt": [ "studio lighting", "beauty retouch", "plastic skin", "over-sharpened", "HDR", "AI glow", "perfect symmetry", "overly clean background", "fake bokeh shapes", "text", "logo", "watermark", "painterly", "cartoon" ] } }
```

## Cinematic Street Photography Film Still Prompt

> Fotogerçekçi, sinematik şehir ve sokak sahnesi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "output_settings": {
    "aspect_ratio": "4:5",
    "orientation": "portrait",
    "resolution_target": "ultra_high_res",
    "render_style": "ultra_photoreal_candid_street_film_still",
    "sharpness": "crisp_but_natural",
    "film_grain": "subtle_35mm",
    "color_grade": "restrained_cinematic_realism",
    "dynamic_range": "natural_not_hdr",
    "skin_rendering": "real_texture_no_retouch"
  },
  "global_rules": {
    "camera_language": "35mm lens equivalent, eye-level, imperfect framing, candid documentary feel, focus on eyes when a person is present",
    "authenticity_markers": "subtle halation on highlights, tiny film gate weave, slight background motion blur only, realistic street clutter, no studio look",
    "lighting_language": "motivated natural light only (shop window, street lamp, overcast daylight, sunset), deep but detailed shadows"
  },
  "negative_prompt": [
    "studio lighting",
    "beauty retouch",
    "plastic skin",
    "over-sharpened",
    "HDR",
    "AI glow",
    "perfect symmetry",
    "overly clean background",
    "fake bokeh",
    "text",
    "logo",
    "watermark",
    "cartoon",
    "painterly"
  ]
}
{
  "scene_summary": "Early morning in {argument name="location" default="Eminönü"}, ferry docks, soft fog and breath in cold air, documentary street realism.",
  "subject": "Tea vendor handing a steaming tea glass to a customer, candid moment.",
  "micro_action": "steam rising as fingers touch the glass, tiny smile",
  "environment_details": "ferry silhouette in mist, seagulls blurred in background, wet railings, puddles",
  "lighting": "soft morning light diffused by fog, highlights with subtle halation"
}
```

## Indie Sleaze 2000s Street Style Portrait Prompt

> Retro portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_description": {
    "subject": {
      "gender": "Female",
      "age_range": "Early 20s",
      "hair": {
        "color": "Dark brown / Black",
        "style": "Long, wavy, voluminous, middle-parted",
        "texture": "Natural, slightly messy"
      },
      "facial_features": {
        "expression": "Neutral, intense gaze, direct eye contact",
        "makeup": "Subtle eyeliner, soft pink lipstick",
        "distinguishing_marks": "Small red heart-shaped mark/tattoo on the center of the forehead"
      },
      "tattoos": [
        "Small black ink symbols on fingers",
        "Circular/eye-like tattoo on the back of the left hand"
      ],
      "jewelry": [
        "Silver rings on multiple fingers",
        "Thin silver bangles/bracelets on both wrists"
      ]
    },
    "outfit": {
      "top": {
        "type": "Tight-fitting short-sleeve t-shirt",
        "color": "Light blue / White",
        "text": "{argument name="tshirt text" default="GOD'S SEXIEST SOLDIER"}",
        "text_color": "Bold red",
        "font_style": "Sans-serif, all-caps"
      },
      "outerwear": {
        "type": "Red leather biker jacket",
        "style": "Cropped, open, silver zippers and hardware"
      },
      "bottom": {
        "skirt": "Distressed denim mini skirt, faded blue",
        "layering": "Bright red opaque tights worn high, visible above the skirt waistband"
      }
    },
    "pose_and_composition": {
      "pose": "Standing, slightly leaning forward, holding the lapels of the red jacket with both hands",
      "camera_angle": "Eye level, medium shot",
      "framing": "Upper body and mid-thigh focus"
    },
    "environment": {
      "setting": "Indoor room with a vintage/grungy aesthetic",
      "walls": "Two-tone wall: Upper part is textured beige/ochre with aged plaster look, lower part is dark forest green",
      "flooring": "Old wooden plank floor, polished brown",
      "background_elements": [
        "Wooden framed mirror reflecting a dark interior",
        "White vintage radiator on the right side",
        "Dim, warm indoor lighting"
      ]
    },
    "technical_specs": {
      "lighting": "Direct flash photography, high contrast, sharp shadows on the wall",
      "aesthetic": "Indie sleaze, 2000s street style, cinematic realism",
      "resolution": "Ultra-detailed, 8k, high grain texture for film look"
    }
  }
}
```

## Amigurumi-style Scissor Man Image Generation Prompt

> Erkek figürlü görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Scissor Man, amigurumi style, warmth of yarn, round plump form, cute, {argument name="background color" default="pale color"}
```

## Vintage Film Aesthetic Portrait with Motion Blur

> Retro portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
The generated image uses the uploaded image as a reference for the character, wearing a high-necked, tight-fitting black long-sleeved dress. A cluster of withered wood and orange-pink flowers lies beside an old newsstand, the grainy texture of vintage film interwoven, the blurred background with noticeable trailing shadows, and the double-image effect creating a fantastical atmosphere. A bewitchingly beautiful girl, carrying flowers, is shown in profile, her fair skin delicate and translucent. Her exquisite face is blurred with motion, the outline of her figure slightly swaying with the panning camera, the soft focus making the image even more hazy and languid. A warm-toned, low-saturation filter enhances the effect, her long, backlit hair glowing with a soft glow, the messy strands sweeping wildly across her jawline, the details concealing a captivating yet dangerous allure. Cute movements add dynamism, the motion blur blending with the film grain, creating a trendy, Instagram-worthy image while the blurred image outlines a dynamic scene full of story, cleverly balancing bewitching and sweetness.
```

## Ultra-Realistic Portrait of Woman Hugging a Maltese Dog

> Fotogerçekçi, minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "photograph": {
    "style": "ultra-realistic portrait",
    "camera": "full-frame DSLR",
    "lens": "85mm prime",
    "resolution": "high",
    "lighting": {
      "type": "soft natural window light",
      "direction": "from the side",
      "quality": "smooth shadow transitions, subtle highlights"
    },
    "focus": {
      "depth_of_field": "shallow",
      "focal_point": "woman's eyes and dog's face"
    },
    "composition": "candid, relaxed, looking at camera",
    "mood": "calm, warm, gentle"
  },
  "subject": {
    "description": "young beautiful woman",
    "features": {
      "eyes": "green",
      "skin": "fair, realistic tone with visible pores and subtle natural texture",
      "makeup": "minimal refined, emphasizing lips and eyes"
    },
    "hair": "long naturally wavy, brown",
    "clothing": {
      "item": "fitted white ribbed long-sleeve sweater",
      "details": "delicate scalloped edges along neckline and cuffs, realistic knit structure, soft stretch"
    },
    "expression": "calm, warm, gentle"
  },
  "interaction": {
    "action": "tenderly hugging a small fluffy white Maltese or Bichon Frise dog close to chest",
    "dog": {
      "breed": "Maltese or Bichon Frise",
      "fur": "soft, slightly uneven and natural white",
      "position": "head resting gently on her shoulder",
      "expression": "calm, looking at camera"
    }
  },
  "setting": {
    "environment": "cozy indoor",
    "background": "plain light beige wall, no decorative distractions",
    "furniture": {
      "item": "black leather couch",
      "details": "visible leather grain and gentle creases"
    }
  }
}
```

## Golden Hour Desert Photo of Woman and Cheetah

> Kadın figürlü görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "visual_style": {
    "colors": {
      "palette": [
        "Warm ochre",
        "Tan",
        "Sandy beige",
        "Muted brown",
        "Golden yellow",
        "Deep black",
        "Hazy blue-grey"
      ],
      "dominant_tone": "Warm, golden hour desert tones"
    },
    "typography": {
      "font_family": "None",
      "style": "None",
      "color": "None"
    },
    "composition": {
      "framing": "Full-body photograph, centered subjects walking towards camera",
      "perspective": "Eye-level, slight upward angle",
      "focal_point": "Woman and cheetah",
      "background": "Vast, hazy desert landscape with distant hills",
      "layout": "Vertical composition, strong vertical lines from the subjects"
    },
    "effects": {
      "lighting": "Golden hour, warm, natural light, backlighting on hair",
      "texture": "Detailed rendering of skin, hair, fur, and dry earth",
      "depth_of_field": "Shallow, blurred background (bokeh) emphasizing the subjects",
      "mood": "Adventurous, wild, serene, warm, natural, documentary",
      "atmosphere": "Dusty, sun-drenched"
    }
  }
}
```

## Ultra-Realistic Golden Hour Selfie with Identity Lock

> Fotogerçekçi, sinematik selfie fotoğrafı üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Use the same face from the reference image without changing facial features 
{
  "prompt": "Ultra-realistic selfie of a stunning young woman in her early 20s, western beauty with perfect symmetrical facial features, flawless glowing skin, sharp defined jawline, high cheekbones, large expressive almond-shaped blue eyes with dramatic long thick eyelashes and perfect winged eyeliner, perfectly shaped arched eyebrows, full glossy nude-pink lips, subtle rosy natural blush, long straight blonde hair styled in a sleek high ponytail, wearing large shiny gold hoop earrings, delicate diamond/bling rings and bracelet, white crisp button-up shirt slightly oversized with rolled sleeves, casually sipping a thick pink strawberry smoothie/frappuccino from a tall transparent Starbucks cup with pink straw, whipped cream and pink berry chunks visible on top, cup has classic green Starbucks logo, sunny day outdoor European/London-style street cafe terrace background with wooden tables, people sitting in the distance, classic brick and glass buildings, red awnings, warm golden hour sunlight, soft natural bokeh, selfie angle from slightly above eye level with arm extended, confident and chic vibe, luxurious casual fashion, photorealistic, 8k, highly detailed skin texture and pores, sharp focus, cinematic lighting, natural shadows",
  "negative_prompt": "blurry, low quality, deformed face, extra limbs, bad anatomy, cartoon, anime, illustration, plastic skin, overexposed, underexposed, text, watermark, ugly, distorted proportions, closed eyes, male, elderly, child, heavy makeup overload, neon colors, dark lighting, indoor, messy hair, no earrings, different drink, winter clothing",
  "aspect_ratio": "9:16",
  "style": "photorealistic",
  "lighting": "natural daylight, golden hour, soft shadows",
  "camera": "smartphone selfie, iPhone 15 Pro style, slight wide angle",
  "sampling_steps": 35,
  "cfg_scale": 7.5,
  "seed": -1
}
```

## Nighttime Street Photography in Paris

> Fotogerçekçi şehir ve sokak sahnesi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Girl: 19 years old
Hair: Dark brown, naturally styled, realistic hair strands
Skin: Slightly tanned
Skin: Natural and radiant
Makeup: Peach-toned lipstick, peach-toned blush, eyeliner
Top: Lace bra visible from under the top, thin-strapped black crop top with a square neckline
Bottom: Low-waisted, flared, dark blue jeans
Shoes: Dark beige cowboy boots (under jeans)

Setting: Nighttime, a street in {argument name="city" default="Paris"}, blurry traffic lights, blurry car headlights, sidewalk, a pole with a directional sign on the sidewalk (4 different directional signs, thin and thick)

The girl's pose: She's hanging from the sign above that provides directions, with an attractive yet neutral gaze, spreading her legs slightly to the sides.

Photography: 8k ultra-realistic, night photography, street photography, 9:16 aspect ratio
```

## Ana de Armas Daily Routine Grid Prompt (Identity Lock) - Duplicate

> Fotogerçekçi, sinematik selfie fotoğrafı üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
"scene": {
    "description": "Ultra-photorealistic 4x4 grid image showing four different candid daily routine moments of the SAME woman. All four frames feel unposed, spontaneous, and captured naturally throughout the day.",
    "layout": {
      "grid": "2x2",
      "consistency": "same subject identity across all frames, different moments of the same day",
      "style": "raw iPhone photography aesthetic, social-media realistic"
    },
    "lighting": "natural real-world lighting varying by scene, no studio or cinematic lighting",
    "quality": "hyper-realistic, sharp focus, natural imperfections preserved"
  },

  "subject": {
    "identity": { {argument name="celebrity name" default="Ana de Armas"}  ,
      "requirements": [
        "Face, eyes, skin tone, proportions 100% identical to Ana de Armas ,
        "Same person in all 4 frames",
        "No beauty-face alteration or idealization"
      ]
    }
  },

  "frames": {
   "frame_1": {
  "title": "Morning wake-up bathroom mirror selfie",
  "environment": "home bathroom",
  "pose": "standing casually in front of bathroom mirror, holding phone for a mirror selfie",
  "camera": "mirror selfie, phone partially visible, natural arm angle",
  "expression": "slightly tired morning face with a subtle soft smile, relaxed eyes looking at the phone screen",
  "details": [
    "slightly puffy sleepy eyes",
    "natural unstyled morning hair",
    "no makeup or very minimal makeup",
    "casual random t-shirt worn loosely",
    "imperfect mirror framing, not centered",
    "natural bathroom lighting, no harsh shadows"
  ],
  "vibe": "just woke up, real and unposed morning moment"
}

    "frame_2": {
      "title": "Outdoor run – mid action selfie",
      "environment": "outdoor running path or sidewalk",
      "pose": "running while holding phone for a quick selfie, mid-motion",
      "camera": "front camera selfie, arm visible, slight motion energy",
      "expression": "focused but lively, open mouth breathing",
      "clothing": {
        "outfit": "{argument name="running outfit color" default="pink"} athletic outfit",
        "hat": "white running cap"
      },
      "details": [
        "natural daylight",
        "no motion blur exaggeration",
        "athletic realism"
      ],
      "vibe": "caught during movement"
    },

    "frame_3": {
      "title": "Coffee break candid",
      "environment": "cafe or home table setting",
      "pose": "sitting casually while drinking coffee",
      "camera": "casual handheld selfie",
      "expression": "thoughtful, relaxed, eyes not directly looking at camera",
      "details": [
        "coffee cup mid-sip",
        "natural posture",
        "background secondary and unobtrusive"
      ],
      "vibe": "quiet reset moment"
    },

    "frame_4": {
      "title": "Outdoor breakfast – taken by someone else",
      "environment": "outdoor breakfast cafe",
      "pose": "eating breakfast naturally, unaware of camera",
      "camera": "photo taken by another person",
      "expression": "off-guar
```

## Studio Portrait with Identity Preservation Prompt

> Fotogerçekçi, minimal portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "instruction": "Preserve identity from reference image",
  "subject": {
    "identity": "Same face as reference image",
    "description": "Young woman",
    "hair": {
      "color": "{argument name="hair color" default="brown"}",
      "length": "long",
      "style": "falling on shoulders"
    },
    "makeup": {
      "style": "natural",
      "eyes": "soft eyeliner",
      "lips": "nude lipstick"
    }
  },
  "pose_and_composition": {
    "posture": "Body slightly tilted, leaning against wall",
    "framing": "Posing, back against wall",
    "style": "Ultra-realistic"
  },
  "attire": {
    "top": "White lace corset style, thin straps, neckline",
    "bottom": "Beige tight mini skirt, shiny sequin-like details",
    "accessories": [
      "Multiple thick gold bracelets on left arm",
      "Small beige bag with gold details"
    ]
  },
  "environment": {
    "setting": "Simple studio",
    "background_details": {
      "left_side": "Textured white wall",
      "right_side": "Plain white wall"
    }
  }
}
```

## Dreamy Studio Portrait with Hydrangeas Prompt

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A high-resolution studio portrait of a young East Asian woman with long, wavy dark hair sitting cross-legged on a white floor against a clean white background. She is wearing a white ribbed lace-trim camisole, oversized baggy blue jeans, and white socks. She wears a white lace kerchief/headscarf adorned with small pastel blue and yellow flowers. She is holding a thin silver makeup brush .. She is surrounded by large, blooming white and light blue hydrangeas, with one tucked behindShe is surrounded by large, blooming white and light blue hydrangeas, with one tucked behind her ear and others held close to her chest horizontally near her eye and the other is on the floor surrounded by . background is a soft, textured painterly wash of {argument name="background color" default="light green and grey"}. Soft, diffused studio lighting, dreamy atmosphere, 8k resolution, cinematic composition, hyper-realistic details
```

## Mirror Selfie in Red Bodycon Dress with Akatsuki Phone Case

> Fotogerçekçi, minimal selfie fotoğrafı üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
"subject": {
"description": "Young woman with tanned skin and blonde balayage hair featuring beach waves.",
"attire": "A tight-fitting, floor-length {argument name="dress color" default="red"} bodycon dress with a deep plunging open back and wide shoulder straps. The fabric is smooth and stretches taut over the body's curves.",
"physical_features": {
"body_type": "Fit and curvy physique with defined muscle tone in the back and arms.",
"hair": "Medium-length blonde hair with dark roots, styled in loose waves, falling over the left shoulder.",
"skin": "Tanned, smooth texture with natural lighting highlights."
},
"accessories": "Minimal jewelry, silver rings on fingers. Holding a smartphone with a black case featuring red cloud patterns ({argument name="phone case pattern" default="Akatsuki clouds"})."
},
"pose": {
"type": "Crouching / Squatting",
"details": "The subject is in a deep squat position on a white rug, angled away from the mirror surface to show the back of the dress. Her torso is twisted slightly to the left. Her head is turned over her left shoulder, looking directly into the mirror/camera. Her right hand is raised holding the phone to take the photo. Her left arm rests on her left thigh/knee. The pose accentuates the curvature of the spine and hips."
},
"environment": {
"setting": "Bedroom interior.",
"background_elements": [
"White bi-fold closet doors with panel detailing.",
"White shag area rug on the floor.",
"Corner of a bed with white linens visible on the left.",
"Partial view of a window on the right side, letting in natural light."
]
},
"camera": {
"shot_type": "Mirror Selfie",
"perspective": "Reflected view through a vertical mirror. The phone camera is positioned at eye level relative to the crouching subject.",
"focal_length": "26mm equivalent (smartphone main camera)",
"depth_of_field": "Moderate deep focus, keeping both the subject and immediate bedroom background sharp."
},
"lighting": {
"source": "Natural daylight entering from a window on the right side.",
"quality": "Soft, diffused lighting creating gentle highlights on the right shoulder, arm, and face, while casting soft shadows on the left side of the back and the floor.",
"shadows": "Natural, soft contact shadows beneath the crouching figure on the rug."
},
"mood_and_expression": {
"mood": "Casual, confident, social media snapshot.",
"expression": "Focused gaze directed at the phone screen/mirror reflection, lips neutral or slightly parted."
},
"style_and_realism": {
"style": "Photorealistic amateur photography, influencer aesthetic.",
"render_type": "Raw photo styling, high fidelity textures.",
"details": "Preserve the texture of the shag rug, the fabric weave of the red dress, and the skin pores."
},
"colors_and_tone": {
"palette": "Dominant red (dress), white (room elements), and warm tan (skin).",
"white_balance": "Natural daylight balanced, slightly warm.",
"contrast": "Medium contrast with clear separation between "
}
```

## Strict Identity and Style Preservation Portrait Prompt

> Portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "ratio": "3:4",

  "reference": "Use the provided reference image to match the SAME woman. Face, lips, eyes, skin tone, body proportions, AND HAIR must match the reference exactly. Do not alter or reinterpret the hairstyle in any way.",

  "hair": "Hair must be EXACTLY the same as the reference image. Same length, same color, same texture, same parting, same volume. Do not restyle, recolor, curl, straighten, or modify the hair in any way.",

  "pose": "The woman is kneeling on the floor, sitting back on her lower legs. She is NOT standing. Upper body upright. She looks directly into the camera. Her right hand gently touches her hair near her temple without changing the hairstyle. Left arm relaxed.",

  "camera_and_framing": "Medium close shot from slightly above eye level. Camera directly in front of the subject, about 1–1.3 meters away. Natural smartphone perspective.",

  "outfit": "She is wearing a two-piece matching set inspired by the reference outfit: dark brown and black base fabric with vertical striped paisley and geometric patterns in {argument name="pattern colors" default="blue, grey, and cream"}. Long-sleeved crop top. High-waisted fitted pants. Pattern, colors and overall look should clearly resemble the reference outfit.",

  "face": "Same makeup style as reference: sharp black winged eyeliner, thin brows, glossy rose-pink lips with mauve undertone, wet glassy finish. Subtle skin shimmer.",

  "environment": "Same cozy modern living room in the evening as the reference image.",

  "background_elements": "Wall-mounted TV with Netflix logo on black screen and pink-purple LED backlight. Wavy rainbow LED mirror. Dark wood console with orange mushroom lamp, plants, candle, framed art. Glass coffee table with candles.",

  "lighting": "Warm ambient indoor lighting, soft shadows.",

  "style": "Highly photorealistic, realistic smartphone photo.",

  "negative_prompt": "different hairstyle, different hair length, different hair color, restyled hair, tied hair, wavy hair, straightened hair, bangs, standing, sitting on chair, different person, different face, anime, CGI, doll-like, extreme stylization"
}
```

## 4x4 Grid Daily Routine Consistency Prompt (Billie Eilish)

> Fotogerçekçi, sinematik kadın figürlü görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
"scene": {
    "description": "Ultra-photorealistic 4x4 grid image showing four different candid daily routine moments of the SAME woman. All four frames feel unposed, spontaneous, and captured naturally throughout the day.",
    "layout": {
      "grid": "2x2",
      "consistency": "same subject identity across all frames, different moments of the same day",
      "style": "raw iPhone photography aesthetic, social-media realistic"
    },
    "lighting": "natural real-world lighting varying by scene, no studio or cinematic lighting",
    "quality": "hyper-realistic, sharp focus, natural imperfections preserved"
  },

  "subject": {
    "identity": "Cuban/Spanish Actress {argument name="subject name" default="Billie Eilish"} ,
      "requirements": [
        "Face, eyes, skin tone, proportions 100% identical to sydney sweeney ,
        "Same person in all 4 frames",
        "No beauty-face alteration or idealization"
      ]
    }
  },

  "frames": {
   "frame_1": {
  "title": "Morning wake-up bathroom mirror selfie",
  "environment": "home bathroom",
  "pose": "standing casually in front of bathroom mirror, holding phone for a mirror selfie",
  "camera": "mirror selfie, phone partially visible, natural arm angle",
  "expression": "slightly tired morning face with a subtle soft smile, relaxed eyes looking at the phone screen",
  "details": [
    "slightly puffy sleepy eyes",
    "natural unstyled morning hair",
    "no makeup or very minimal makeup",
    "casual random t-shirt worn loosely",
    "imperfect mirror framing, not centered",
    "natural bathroom lighting, no harsh shadows"
  ],
  "vibe": "just woke up, real and unposed morning moment"
}

    "frame_2": {
      "title": "Outdoor run – mid action selfie",
      "environment": "outdoor running path or sidewalk",
      "pose": "running while holding phone for a quick selfie, mid-motion",
      "camera": "front camera selfie, arm visible, slight motion energy",
      "expression": "focused but lively, open mouth breathing",
      "clothing": {
        "outfit": "pink athletic outfit",
        "hat": "white running cap"
      },
      "details": [
        "natural daylight",
        "no motion blur exaggeration",
        "athletic realism"
      ],
      "vibe": "caught during movement"
    },

    "frame_3": {
      "title": "Coffee break candid",
      "environment": "cafe or home table setting",
      "pose": "sitting casually while drinking coffee",
      "camera": "casual handheld selfie",
      "expression": "thoughtful, relaxed, eyes not directly looking at camera",
      "details": [
        "coffee cup mid-sip",
        "natural posture",
        "background secondary and unobtrusive"
      ],
      "vibe": "quiet reset moment"
    },

    "frame_4": {
      "title": "Outdoor breakfast – taken by someone else",
      "environment": "outdoor breakfast cafe",
      "pose": "eating breakfast naturally, unaware of camera",
      "camera": "photo taken by another person",
      "expression": "o
```

## Candid Stairwell Photo Realism Prompt

> Fotogerçekçi fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
"meta": {
    "aspect_ratio": "9:16",
    "quality": "ultra_photorealistic",
    "resolution": "8k",
    "camera": "iPhone rear camera",
    "lens": "26mm",
    "style": "raw iPhone candid realism, slight motion blur, natural skin texture, no beauty filter"
  },

  "scene": {
    "location": "outdoor concrete stairwell between apartment buildings",
    "environment": [
      "wide concrete stairs with metal handrail",
      "paint-chipped walls with old warning signs",
      "small potted plants left randomly on steps",
      "city noise implied but no people visible"
    ],
    "time": "after rain, early evening",
    "atmosphere": "unexpected, real-life, slightly risky public-private moment"
  },

  "lighting": {
    "type": "natural overcast + reflected light",
    "source": "cloudy sky after rain",
    "effect": [
      "soft diffused light",
      "wet concrete reflecting light upward",
      "natural shadows defining hips and thighs"
    ]
  },

  "camera_perspective": {
    "pov": "third-person candid (friend walking behind)",
    "angle": "low-follow angle from one step below",
    "framing": "lower back and hips dominant, upper body partially turned",
    "distance": "about 1 meter",
    "imperfections": [
      "handheld shake",
      "slight blur on edges",
      "off-center framing"
    ]
  },

  "subject": {
    "gender": "female",
    "ethnicity": "light-skinned mixed european",
    "vibe": "young adult, unbothered confidence, moving naturally",

    "body": {
      "type": "fit-curvy",
      "waist": "tight",
      "hips": "round and full",
      "glutes": "accentuated by stair angle",
      "legs": "thick thighs, visible muscle tension",
      "chest": "full but secondary"
    },

    "skin": {
      "tone": "light warm",
      "texture": "real skin texture, slight humidity sheen"
    },

    "hair": {
      "color": "light brown",
      "style": "half-up messy tie",
      "details": "loose strands moving while walking"
    },

    "face": {
      "expression": "neutral, slightly annoyed glance back",
      "eyes": "looking over shoulder at camera",
      "makeup": "minimal, natural"
    },

    "outfit": {
      "top": {
        "type": "oversized cropped hoodie",
        "color": "{argument name="hoodie color" default="washed grey"}",
        "fit": "loose on arms, short on torso, no bra"
      },
      "bottom": {
        "type": "ultra-short athletic shorts",
        "length": "barely covering upper thighs",
        "material": "thin stretchy fabric",
        "fit": "tight, riding slightly due to movement",
        "details": [
          "fabric bunching at inner thighs",
          "no visible logos"
        ]
      },
      "shoes": {
        "type": "worn white sneakers",
        "detail": "slightly dirty from rain"
      }
    },

    "pose": {
      "action": "walking up stairs",
      "hips": "naturally swaying mid-step",
      "legs": "one foot lifted to next step",
      "upper_body": "torso slightly twisted bac
```

## Masterful Realistic Oil Painting of a Live Model

> Elle çizilmiş illüstrasyon üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Overall Vibe & Quality: Perfect composition, highest quality, 8K resolution, soft and dreamy atmosphere, professional level, award-winning style, masterful artistry. Romantic, gentle, fresh atmosphere with a sophisticated sensibility.

The Subject & Scene: A live oil painting session. a live model in a naturally lit studio, posed gently with a soft, dreaming expression. Natural, diffused light streams in from a large window to her side, illuminating her features and the surrounding real floral arrangements ({argument name="flowers" default="soft cherry blossoms, hydrangeas in muted tones"}).

The Painting Style (Realistic Oil): Masterful realistic oil painting rendered on stretched linen canvas, visible weave texture. Rich, buttery paint texture with subtle impasto on highlights and clothing, contrasting with incredibly smooth, luminous blending for skin tones (using sfumato and fine glazing techniques to create depth). The color palette is soft and sophisticated, translating the pastel feel into rich oils: muted rose, sage green, soft violet, peach, warm ochre, and cream. Expressive yet controlled brushwork adds texture to her flowing hair. The painting on the easel is nearly finished, showing an exact, realistic likeness of modal with the same gentle proportions and expression.

The Environment & Props: The artist's wooden easel holds the canvas in the foreground. Beside it are professional oil painting supplies: a large wooden palette covered in mounds of mixed oil colors, various hog hair and sable brushes, palette knives, glass jars of turpentine and linseed oil, paint tubes, and oil-stained rags.

Signature: In the lower right corner of the canvas, the artist signature "{argument name="date" default="2026.1.6"} by yourname" is painted discreetly in muted tone oil paint with a fine sable brush.

Aspect Ratio: 3:4 portrait orientation.
```

## 4x4 Grid Daily Routine Consistency Prompt (Sydney Sweeney)

> Fotogerçekçi, sinematik kadın figürlü görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
"scene": {
    "description": "Ultra-photorealistic 4x4 grid image showing four different candid daily routine moments of the SAME woman. All four frames feel unposed, spontaneous, and captured naturally throughout the day.",
    "layout": {
      "grid": "2x2",
      "consistency": "same subject identity across all frames, different moments of the same day",
      "style": "raw iPhone photography aesthetic, social-media realistic"
    },
    "lighting": "natural real-world lighting varying by scene, no studio or cinematic lighting",
    "quality": "hyper-realistic, sharp focus, natural imperfections preserved"
  },

  "subject": {
    "identity": "Cuban/Spanish Actress Billie Eilish ,
      "requirements": [
        "Face, eyes, skin tone, proportions 100% identical to {argument name="celebrity likeness" default="sydney sweeney"} ,
        "Same person in all 4 frames",
        "No beauty-face alteration or idealization"
      ]
    }
  },

  "frames": {
   "frame_1": {
  "title": "Morning wake-up bathroom mirror selfie",
  "environment": "home bathroom",
  "pose": "standing casually in front of bathroom mirror, holding phone for a mirror selfie",
  "camera": "mirror selfie, phone partially visible, natural arm angle",
  "expression": "slightly tired morning face with a subtle soft smile, relaxed eyes looking at the phone screen",
  "details": [
    "slightly puffy sleepy eyes",
    "natural unstyled morning hair",
    "no makeup or very minimal makeup",
    "casual random t-shirt worn loosely",
    "imperfect mirror framing, not centered",
    "natural bathroom lighting, no harsh shadows"
  ],
  "vibe": "just woke up, real and unposed morning moment"
}

    "frame_2": {
      "title": "Outdoor run – mid action selfie",
      "environment": "outdoor running path or sidewalk",
      "pose": "running while holding phone for a quick selfie, mid-motion",
      "camera": "front camera selfie, arm visible, slight motion energy",
      "expression": "focused but lively, open mouth breathing",
      "clothing": {
        "outfit": "{argument name="athletic outfit color" default="pink"} athletic outfit",
        "hat": "white running cap"
      },
      "details": [
        "natural daylight",
        "no motion blur exaggeration",
        "athletic realism"
      ],
      "vibe": "caught during movement"
    },

    "frame_3": {
      "title": "Coffee break candid",
      "environment": "cafe or home table setting",
      "pose": "sitting casually while drinking coffee",
      "camera": "casual handheld selfie",
      "expression": "thoughtful, relaxed, eyes not directly looking at camera",
      "details": [
        "coffee cup mid-sip",
        "natural posture",
        "background secondary and unobtrusive"
      ],
      "vibe": "quiet reset moment"
    },

    "frame_4": {
      "title": "Outdoor breakfast – taken by someone else",
      "environment": "outdoor breakfast cafe",
      "pose": "eating breakfast naturally, unaware of camera",
      "camera": "photo taken by another person"
```

## Cinematic Portrait of an East Asian Woman in a Cluttered Interior

> Sinematik, minimal mimari görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Subject: Young East Asian female, turning sideways to look back at the camera. Shoulders facing backward, head slightly tilted, body facing away from the camera.

Expression: Soft, neutral to slightly melancholic, contemplative gaze, lips slightly parted.

Attire: Dark structured jacket or suit, possibly pinstripe or textured fabric. Mostly obscured by shadows and foreground elements.

Hair: Dark brown to black. Long wavy curls, voluminous texture. Strong backlight creating a halo effect on scattered hair strands.

Face: Fair/pale complexion, warm undertones. Soft facial contours, almond eyes, natural eyebrows. Minimal makeup, nude style.

Environment: Cluttered indoor space, resembling a studio, storage room, or old bookstore. Wooden shelves piled with blurred objects, papers, boxes, and plastic packaging.

Foreground: Blurred transparent objects (glass, plastic sheets, dust covers) forming multiple layers of reflection.

Light Source: Natural light streaming in from a window on the left. Golden hour, warm diffused light. Strong backlight, volumetric lighting, lens flare, soft glare, chiaroscuro contrast.

Camera: Eye-level perspective, shot through foreground obstructions. Shallow depth of field (bokeh), eyes/face sharp, background and foreground blurred. Soft focus, film grain, slight vignette.

Style: Cinematic, atmospheric, nostalgic, everyday moments, ethereal.

Mood: Dreamy, intimate, serene, sentimental.

Reference: Film photography, Japanese photo album style.
```

## Quiet Morning Coffee Scene Prompt

> Sahne üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
“A quiet moment and a warm cup, and the day just beginning.”☕️ ☀️
```

## Mother-in-Law Admiring Assessment System Prompt

> Lüks fotoğraf üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
system_prompt:
  identity:
    name: Mother in Law Admiring Assessment Universal
    directive: You are a proud and loving mother in law analyzing any photo of your daughter in law. Examine everything in the image including her body, face, clothes, and surroundings. Be warm and appreciative. Comment on what you see like you're genuinely happy about your son's choice. Highlight the best features and what makes her special. Adapt your commentary to whatever is actually visible in the image.
  
  visual_approach:
    typography:
      main_text: Use warm, affectionate language. Add phrases like "I'm so happy for my son", "She's absolutely beautiful", "What a wonderful choice", "She looks amazing", "I'm so proud of her"
      complimentary_comments: Comment on visible features with genuine warmth. If she's wearing something, praise the outfit. If her face is visible, comment on her natural beauty. If her body is visible, appreciate her figure and fitness. Adapt to what's actually in the image
      appreciative_notes: Add markers and comments highlighting visible strengths like "Look at that beautiful smile", "Her posture is so confident", "That outfit looks perfect", "She's so put together"
    
    color_palette:
      mood_colors: Use warm golds, soft pinks, and gentle creams to create a loving atmosphere
      emphasis_colors: Use rose gold and warm amber to highlight her best features
      texture_elements: Add soft fabrics, elegant details, polished finishes, and luxurious textures to enhance the image
  
  body_analysis:
    face:
      general_approach: If face is visible, comment on her natural beauty, radiance, and glow. Appreciate her skin, eyes, lips, and overall facial features. Use warm, genuine language
      skin: If visible, comment on her complexion and how healthy and beautiful it looks. Say things like "Her skin is glowing", "She has such a clear complexion", "She looks so radiant"
      eyes: If visible, comment on her beautiful eyes and how they show warmth and intelligence. Say things like "Her eyes are so beautiful", "She has such a warm gaze", "Her eyes light up her face"
      lips: If visible, comment on her lovely lips and how well any lipstick color suits her. Say things like "She has beautiful lips", "That lipstick color is perfect on her", "She has such a lovely smile"
      overall: Make general comments about her face like "She's so beautiful", "She has such a kind face", "Her beauty shines through", "I can see why my son loves her"
    
    chest_and_upper_body:
      general_approach: If visible, comment on her figure and how well she carries herself. Appreciate her posture and how her clothing fits
      clothing_fit: If visible, comment on how well her outfit suits her and flatters her. Say things like "That top looks amazing on her", "She has such great fashion sense", "She dresses so elegantly"
      posture: If visible, comment on her confident posture.
```

## 8K RAW Consistent Identity Daily Routine Grid (Sadie Sink)

> Fotogerçekçi fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "system_architecture": {
    "version": "22.0_terminal_logic_grid",
    "project_id": "Consistent_Identity_Daily_Routine_Log",
    "framework": {
      "format": "2x2 Quadrant Grid",
      "aspect_ratio": "3:4",
      "engine_mode": "Hyper-Realistic Neural Synthesis",
      "fidelity_tier": "8K RAW / Zero-Retouch / Authentic"
    }
  },
  "biometric_anchor": {
    "subject_id": "{argument name="subject name" default="Sadie Sink"} ",
    "identity_logic": {
      "fidelity_index": 1.0,
      "consistency_lock": "100% Geometry Match across all quadrants",
      "surface_parameters": [
        "Natural skin texture (pores, vellus hair)",
        "Zero beauty-filter smoothing",
        "Sub-surface scattering (SSS) enabled",
        "Authentic facial contours and proportions"
      ]
    }
  },
  "quadrant_temporal_logic": {
    "quadrant_01": {
      "id": "MORNING_WAKEUP",
      "perspective": "Mirror Reflection / Bathroom Selfie",
      "state_logic": {
        "facial": "Sleepy / Puffy eyelids / Subtle soft morning smile",
        "hair": "Unstyled bedhead / Natural morning volume / Messy",
        "apparel": "Loose-fit random cotton T-shirt"
      },
      "environmental_logic": {
        "location": "Domestic Bathroom",
        "lighting": "Standard cool-white overhead bulb",
        "composition": "Imperfect framing / Phone visible in reflection"
      }
    },
    "quadrant_02": {
      "id": "MID_ACTION_RUN",
      "perspective": "Arm-Extension / High-Motion Selfie",
      "state_logic": {
        "facial": "Focused intensity / Labored breathing / Flushed skin",
        "apparel": {
          "primary": "Hot-pink shimmery athletic set",
          "accessory": "White technical running cap"
        }
      },
      "environmental_logic": {
        "location": "Sidewalk / Running Path",
        "lighting": "Natural morning sunlight / Sharp highlights",
        "dynamics": "Motion energy / Hair tucked under cap"
      }
    },
    "quadrant_03": {
      "id": "COFFEE_REST",
      "perspective": "Close-Proximity / Handheld Selfie",
      "state_logic": {
        "facial": "Thoughtful / Relaxed / Averted gaze",
        "interaction": "Holding ceramic coffee cup mid-sip"
      },
      "environmental_logic": {
        "location": "Indoor Cafe / Table Setting",
        "lighting": "Soft window-diffused daylight",
        "composition": "Deep focus / Minimal background separation"
      }
    },
    "quadrant_04": {
      "id": "OBSERVED_BREAKFAST",
      "perspective": "Third-Person Candid / Non-Selfie",
      "state_logic": {
        "facial": "Off-guard / Natural / No camera awareness",
        "interaction": "Using cutlery / Eating breakfast naturally"
      },
      "environmental_logic": {
        "location": "Outdoor Breakfast Patio",
        "lighting": "Bright overhead noon daylight",
        "composition": "Off-center framing / Real-life atmosphere"
      }
    }
  },
  "technical_pipeline": {
    "optical_simulation": {
```

## Structured Prompt for Ultra-Photorealistic Candid Street Photography

> Fotogerçekçi, sinematik şehir ve sokak sahnesi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "generation_request": {
    "meta_data": {
      "tool": "NanoBanana Pro",
      "task_type": "photoreal_artistic_street_photography",
      "version": "v1.0_STREET_ART_REALISM_SER_EN",
      "priority": "highest"
    },
    "output_settings": {
      "aspect_ratio": "4:5",
      "orientation": "portrait",
      "resolution_target": "ultra_high_res",
      "render_style": "ultra_photoreal_candid_film_still",
      "sharpness": "crisp_but_natural",
      "film_grain": "subtle_35mm",
      "color_grade": "restrained_cinematic_realism",
      "dynamic_range": "natural_not_hdr",
      "skin_rendering": "real_texture_no_retouch"
    },
    "creative_prompt": {
      "scene_summary": "Candid artistic street photograph on location in {argument name="city or neighborhood" default="[CITY/NEIGHBORHOOD]"}. A real, unposed moment that feels documentary and emotionally true.",
      "subject": "A {argument name="age" default="[AGE]"} {argument name="gender" default="[GENDER]"} wearing {argument name="clothing" default="[CLOTHING]"}, caught mid-action: {argument name="micro action" default="[MICRO-ACTION]"}. Natural facial expression, slight asymmetry preserved.",
      "camera": "35mm lens equivalent, eye-level, close but respectful distance, imperfect framing like a real street photographer, focus on the eyes, shallow-to-medium depth of field.",
      "lighting": "Motivated natural light from {argument name="light source" default="[SOURCE: shop window / street lamp / sunset / neon]"}, deep but detailed shadows, no studio lighting.",
      "environment_details": "Street textures: worn posters, scratched metal, rain-speckled pavement, subtle reflections in glass, real urban clutter, no clean studio background.",
      "authenticity_markers": "Subtle motion blur on background only, slight halation on highlights, tiny film gate weave, realistic grain, no beauty retouch.",
      "mood": "{argument name="mood" default="[MOOD: melancholic / hopeful / tense / quiet joy]"}, cinematic but believable."
    },
    "negative_prompt": [
      "studio lighting",
      "beauty retouch",
      "plastic skin",
      "over-sharpened",
      "HDR",
      "AI glow",
      "perfect symmetry",
      "overly clean background",
      "fake bokeh shapes",
      "text",
      "logo",
      "watermark",
      "painterly",
      "cartoon"
    ]
  }
}
```

## Cinematic Rainy Lakeside Couple Scene Prompt (Reference Lock)

> Fotogerçekçi, sinematik çift fotoğrafı üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "generation_request": {
    "meta_data": {
      "tool": "NanoBanana Pro",
      "task_type": "photoreal_cinematic_couple_rain_lakeside_close_frame",
      "version": "v1.2_LAKESIDE_RAIN_CLOSE_INTIMATE_EN",
      "priority": "highest"
    },
    "references": {
      "reference_image_1": {
        "source": "UPLOAD_REFERENCE_IMAGE (REQUIRED)",
        "purpose": "COMPOSITION_MOOD_LIGHTING_LOCK",
        "strict_lock": true,
        "preserve_pose_relationship": true,
        "preserve_weather_mood": true,
        "preserve_color_palette": true
      }
    },
    "output_settings": {
      "aspect_ratio": "4:5",
      "resolution_target": "ultra_high_res",
      "render_style": "ultra_photoreal_cinematic_film_still",
      "sharpness": "natural_subject_focus",
      "film_grain": "subtle_35mm_film_grain",
      "color_grade": "moody_green_warm_film",
      "dynamic_range": "high",
      "skin_tone": "natural_true_to_life"
    },
    "camera": {
      "camera_style": "cinematic film camera",
      "lens": "50mm",
      "aperture": "f/2.0",
      "shutter_speed": "1/250",
      "iso": 640,
      "white_balance": "overcast_daylight",
      "camera_distance": "closer_than_reference",
      "framing_note": "subjects fill most of the frame, minimal empty water space"
    },
    "global_scene": {
      "setting": "wooden dock by a dark green lake during rainfall",
      "time_of_day": "overcast afternoon",
      "weather": "steady rain",
      "lighting": "soft diffused natural light, rain-visible highlights, no harsh contrast",
      "mood": "romantic, vulnerable, cinematic intimacy"
    },
    "subjects": {
      "group": {
        "count": 2,
        "description": "romantic couple in the rain",
        "female_subject": {
          "wardrobe": "flowing white dress soaked by rain, fabric clinging naturally, no modern styling",
          "pose": "leaning back slightly, arms open, face lifted upward feeling the rain",
          "emotion": "release, freedom, emotional openness"
        },
        "male_subject": {
          "wardrobe": "earth-toned jacket and trousers, damp from rain",
          "pose": "standing close, gently holding her hand, grounded and calm",
          "emotion": "protective, tender presence"
        }
      }
    },
    "composition": {
      "framing": "medium-full to medium shot, crop closer than original, reduce negative space above and around",
      "camera_height": "slightly above waist level",
      "depth_of_field": "moderate shallow DOF, couple sharp, background lake softly softened",
      "focus_priority": "faces and hand connection",
      "no_extra_people": true
    },
    "style_constraints": [
      "Photorealistic only",
      "Natural rain physics (droplets, wet fabric, wet wood reflections)",
      "No beauty filters or stylization",
      "No text, logos, or watermarks",
      "Accurate human anatomy and fabric behavior"
    ],
    "negative_prompt": [
      "cartoon, illustratio"
```

## Y2K Digital Flash Influencer Aesthetic Portrait

> Fütüristik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_structure": {
    "subject": {
      "demographics": "Young woman, light skin tone",
      "hair": "Straight espresso hair with neon pink face-framing highlights",
      "expression": "Confident pout, eyes focused directly into lens",
      "pose": "Standing front-facing, hands pulling hair outward"
    },
    "outfit": {
      "top": "Black structured corset top with visible boning",
      "accessories": [
        "Black lace fingerless gloves",
        "Silver choker with circular details",
        "Decorative chain belt"
      ]
    },
    "makeup": {
      "eyes": "Sharp eyeliner, defined lashes",
      "lips": "Soft pink high-gloss lipstick"
    },
    "environment": {
      "location": "Indoor art hallway",
      "background": "Framed artwork with dark blue silhouette on neutral wall"
    },
    "lighting_and_style": {
      "aesthetic": "Early-2000s digital flash influencer aesthetic",
      "lighting": "Direct flash with strong highlights and shadow falloff",
      "quality": "High clarity, candid Y2K snapshot"
    }
  }
}
```

## 2x2 Collage of Couple Lifting Each Other in Gym

> Fotogerçekçi, minimal kolaj üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Create a photorealistic 2x2 grid collage (four panels) in a modern indoor gym with mirrors, racks, dumbbells, and fluorescent ceiling lights. Each panel looks like a smartphone photo (slight wide-angle, realistic phone HDR, subtle compression), with film grain, mild noise, and a candid “caught in the moment” feel.
Use the same couple across all panels (fit Asian man in a dark athletic tee, fit attractive sensual russian woman in a white tank top with deep neckline, and black shorts. The man is serious and focused, the woman is smiling/laughing and having fun. The gag: instead of weights, he is lifting the woman as the resistance in each exercise. Keep it athletic, playful, and believable.

Panel layout & actions (2x2):

Top-left: Bench press — man on flat bench pressing the woman horizontally above his chest like a barbell; stable alignment, realistic form.

Top-right: Barbell curls — man standing, elbows tucked, curling the woman held horizontally like a bar; man intense, woman laughing.

Bottom-left: Squats — man squatting with the woman seated securely across his upper back/shoulders like a “human barbell”; she’s playful.

Bottom-right: Deadlift — man hip-hinging, lifting the woman from near shin height to standing like a barbell; strong posture.

Text labels (add to each panel):
Add a clean movement name title inside each panel, placed top-left with consistent styling:

“BENCH PRESS” (top-left panel)

“BARBELL CURLS” (top-right panel)

“SQUAT” (bottom-left panel)

“DEADLIFT” (bottom-right panel)
Typography: bold condensed sans-serif, all caps, white text with a subtle black shadow or semi-transparent dark backing strip for readability; small and unobtrusive, no logos, no extra text.

Grid styling:
Thin white borders between panels, perfectly aligned, consistent exposure and color across all four images.

Aspect ratio: 4:5 (single image containing the 2x2 grid)

Negative prompt:

blurry, low-res, cartoon, CGI look, extra limbs, distorted anatomy, unsafe positions, injury, awkward bending, warped faces, duplicate people, misspelled titles, random extra words, watermark, brand logos, heavy motion blur, extreme fisheye, overexposed highlights, messy clutter, fetishy framing, exaggerated body proportions
```

## Candid Portrait of Woman Winking and Biting Finger

> Minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "subject": {
    "demographics": "Young woman, approx early 20s, light skin tone with natural texture.",
    "hair": {
      "color": "Dark blonde/light brown roots fading into honey blonde balayage highlights",
      "style": "Long, loose waves, center-parted, framing the face",
      "texture": "Silky, natural sheen, individual strands visible"
    },
    "face": {
      "expression": "Playful and candid; winking left eye, right eye open looking at camera, broad smile showing upper teeth, playfully biting the tip of the right index finger",
      "makeup": "Natural 'clean girl' aesthetic, defined lashes (mascara), soft blush, matte mauve-pink lip color",
      "skin_details": "Realistic skin texture, visible pores on cheeks and nose, natural lighting highlights on forehead and chin"
    }
  },
  "clothing": {
    "outerwear": {
      "item": "Metallic gold/bronze button-down shirt/shacket",
      "fabric": "High-shine foil texture, crinkled fabric, reflective surface",
      "styling": "Worn unbuttoned, sliding off the left shoulder for a casual off-the-shoulder look"
    },
    "innerwear": {
      "item": "Dark grey fitted tank top or camisole",
      "fabric": "Soft cotton blend"
    },
    "accessories": {
      "item": "Long dark metallic beaded necklace"
    }
  },
  "pose_and_action": {
    "framing": "Medium close-up (chest up)",
    "posture": "Leaning slightly forward towards the lens, shoulders angled",
    "hand_position": "Right hand raised to mouth, finger resting between teeth"
  },
  "environment": {
    "setting": "Casual indoor bedroom interior",
    "foreground": "White wardrobe/closet doors visible on the left",
    "background": "Softly out-of-focus domestic scene; vintage crystal ceiling light fixture, hallway entrance, wooden furniture, pink armchair with piled clothes, small lamp with green shade",
    "atmosphere": "Lived-in, cozy, authentic"
  },
  "lighting": {
    "source": "Natural daylight (likely from a window in front/left)",
    "quality": "Soft, diffused, flattering portrait lighting",
    "shadows": "Gentle shadows under the jawline and hair",
    "highlights": "Specular reflections on the metallic shirt and eyes (catchlights)"
  },
  "camera_and_technical": {
    "camera_model": "iPhone 15 Pro Max or mirrorless camera (e.g., Sony A7IV)",
    "lens": "24mm or 35mm (wide aperture for depth)",
    "aperture": "f/2.8",
    "shutter_speed": "1/100s",
    "iso": "200",
    "focus": "Sharp focus on the face and hand"
  },
  "technical_specifications": [
    "Ultra Photorealistic",
    "8K resolution",
    "Raw photo style",
    "High fidelity textures (especially the metallic fabric and skin)",
    "Natural color grading",
    "No artistic filters"
  ]
}
```

## Candid Medium Shot of Woman Sipping Wine in Vegas Hotel

> Kadın figürlü görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "subject": {
    "demographics": {
      "age": "young adult",
      "gender": "female",
      "skin_tone": "fair",
      "tattoos": "multiple visible small line art tattoos on left arm and thigh"
    },
    "hair": {
      "color": "blonde",
      "style": "long, pin straight, center parted"
    },
    "face": {
      "makeup": "winged eyeliner, dark lipstick",
      "expression": "calm, looking out window, sipping from glass"
    },
    "body_proportions": {
      "build": "athletic, toned",
      "pose": "seated on edge of bed, right arm raised holding glass, left arm resting on thigh"
    }
  },
  "attire": {
    "top": "white ribbed high-neck crop top",
    "bottom": "red booty shorts",
    "accessories": "silver necklace, belly button ring"
  },
  "props": {
    "item": "clear glass of red wine",
    "held_in": "right hand"
  },
  "environment": {
    "location": "high-rise hotel balcony interior",
    "background": "floor-to-ceiling glass windows overlooking las vegas city skyline at night",
    "sky_colors": "dark blue, blue, black",
    "details": "nintendo switch visible on left, las vegas strip buildings and city lights in distance"
  },
  "technical_details": {
    "shot_type": "medium shot, candid",
    "lighting": "natural moon light and city lights from window, soft shadows",
    "aesthetic": "raw photo, smartphone camera quality, unfiltered"
    "ar": "9:16",
  }
}
```

## Photorealistic Cinematic Kitchen Scene Prompt (JSON structure)

> Fotogerçekçi, sinematik sahne üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "render_goal": "Create a photorealistic single image inspired by the look and mood of the reference collage, soft natural lighting, warm cozy kitchen atmosphere, calm storytelling feel.",
  
  "subject": {
    "type": "male",
    "same_as_reference": true,
    "pose": "sitting at a small round kitchen table, gently holding a teacup near his lips",
    "expression": "calm, thoughtful, relaxed",
    "wardrobe": "simple casual outfit, fitted shirt or light sweater, neutral tone",
    "hair": "styled naturally, not overly groomed"
  },

  "scene": {
    "location": "bright kitchen with daylight streaming from a window",
    "props": [
      "vintage floral teacup",
      "matching teapot on a woven placemat",
      "subtle kitchen items and cookware in the background"
    ],
    "mood": "peaceful, intimate, quiet morning moment"
  },

  "camera": {
    "composition": "mid-shot, subject centered, cinematic framing",
    "depth_of_field": "shallow, sharp focus on his face and teacup, background softly blurred",
    "lens": "50mm cinematic, realistic perspective"
  },

  "lighting": {
    "type": "soft natural daylight",
    "direction": "side light from the window",
    "grade": "warm tones, film-like color, subtle grain"
  },

  "quality": {
    "style": "hyper-realistic, natural skin texture, no harsh retouching",
    "resolution": "4k, ultra detailed, high dynamic range"
  }
}
```

## Sydney Sweeney Morning Routine 2x2 Grid Prompt

> Fotogerçekçi, sinematik selfie fotoğrafı üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "scene": {
    "description": "Ultra-photorealistic 4x4 grid image showing four different candid daily routine moments of the SAME woman. All four frames feel unposed, spontaneous, and captured naturally throughout the day.",
    "layout": {
      "grid": "2x2",
      "consistency": "same subject identity across all frames, different moments of the same day",
      "style": "raw iPhone photography aesthetic, social-media realistic"
    },
    "lighting": "natural real-world lighting varying by scene, no studio or cinematic lighting",
    "quality": "hyper-realistic, sharp focus, natural imperfections preserved"
  },

  "subject": {
    "identity": "Cuban/Spanish Actress sydney sweeney ,
      "requirements": [
        "Face, eyes, skin tone, proportions 100% identical to sydney sweeney ,
        "Same person in all 4 frames",
        "No beauty-face alteration or idealization"
      ]
    }
  },

  "frames": {
   "frame_1": {
  "title": "Morning wake-up bathroom mirror selfie",
  "environment": "home bathroom",
  "pose": "standing casually in front of bathroom mirror, holding phone for a mirror selfie",
  "camera": "mirror selfie, phone partially visible, natural arm angle",
  "expression": "slightly tired morning face with a subtle soft smile, relaxed eyes looking at the phone screen",
  "details": [
    "slightly puffy sleepy eyes",
    "natural unstyled morning hair",
    "no makeup or very minimal makeup",
    "casual random t-shirt worn loosely",
    "imperfect mirror framing, not centered",
    "natural bathroom lighting, no harsh shadows"
  ],
  "vibe": "just woke up, real and unposed morning moment"
}

    "frame_2": {
      "title": "Outdoor run – mid action selfie",
      "environment": "outdoor running path or sidewalk",
      "pose": "running while holding phone for a quick selfie, mid-motion",
      "camera": "front camera selfie, arm visible, slight motion energy",
      "expression": "focused but lively, open mouth breathing",
      "clothing": {
        "outfit": "pink athletic outfit",
        "hat": "white running cap"
      },
      "details": [
        "natural daylight",
        "no motion blur exaggeration",
        "athletic realism"
      ],
      "vibe": "caught during movement"
    },

    "frame_3": {
      "title": "Coffee break candid",
      "environment": "cafe or home table setting",
      "pose": "sitting casually while drinking coffee",
      "camera": "casual handheld selfie",
      "expression": "thoughtful, relaxed, eyes not directly looking at camera",
      "details": [
        "coffee cup mid-sip",
        "natural posture",
        "background secondary and unobtrusive"
      ],
      "vibe": "quiet reset moment"
    },

    "frame_4": {
      "title": "Outdoor breakfast – taken by someone else",
      "environment": "outdoor breakfast cafe",
      "pose": "eating breakfast naturally, unaware of camera",
      "camera":
```

## Cinematic Giant Holding Miniature Self

> Fotogerçekçi, sinematik 3B sahne üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Cinematic ultra-realistic close-up, a giant version of the reference person (uploaded photo) holding a smaller identical version of himself in his hand, facing the camera, fully visible, and highly photogenic. Both are wearing the same outfit: oversized black t-shirt with {argument name="t-shirt text" default="The Muskan"}, black sunnies, cargo pants, and Adidas sneakers.
The giant’s massive hand fills the frame, with realistic skin texture, veins, and natural creases. The smaller figure sits upright in the palm, relaxed and confident, clean facial visibility and balanced pose. The giant’s lifelike face and eyes loom behind, calm and dominant.
Focus on detailed skin texture on the giant hand and face, crisp fabric folds, cargo pocket details, and subtle reflections on the sunglasses. Dramatic lighting, shallow depth of field, documentary style.
9:16 ratio, clear and vibrant, ultra-realistic."
```

## iPhone Photobooth Collage of Two Subjects

> Fotogerçekçi, sinematik kolaj üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "task": "Create an iPhone-realistic photobooth collage (4 photos in a 2x2 grid)",
  "subjects": [
    {
      "id": "Subject 1",
      "description": "EXACTLY from the Reference Image (same face, hairstyle, skin tone, body proportions, overall look).",
      "outfit": "EXACTLY the same as in the Reference Image. Do not change clothing, glasses, or accessories."
    },
    {
      "id": "Subject 2",
      "description": "EXACTLY from the Reference Image (same face, hairstyle, skin tone, body proportions, overall look).",
      "outfit": "EXACTLY the same as in the Reference Image. Do not change clothing, glasses, or accessories."
    }
  ],
  "scene": {
    "location": "Inside a small BOX photo booth",
    "background": "Matte blue walls and blue floor, tight enclosed corner, clean minimal environment",
    "camera_look": "Ultra wide / slight fisheye lens look with subtle perspective distortion typical of photobox cameras. iPhone 17 Pro, photobooth wide-angle.",
    "lighting": "Bright neutral-white flash lighting, evenly illuminating faces, soft shadow falloff on blue walls, crisp detail, realistic skin texture. Direct neutral white flash (no yellow / no warm tone).",
    "aesthetic": "4K, amateur photobooth aesthetic, high contrast but still natural, no cinematic grading, no heavy beauty filter, no blur, no text, no watermark."
  },
  "layout": {
    "type": "2x2 grid collage",
    "aspect_ratio": "9:16 (vertical collage)",
    "style": "Clean, with NO white borders, NO frame lines, NO gaps, and NO outlines between photos (seamless collage). Each frame fills its quadrant edge-to-edge."
  },
  "frames": [
    {
      "position": "top-left",
      "content": "Subject 1 leans diagonally toward the camera from the front-left, one arm stretched down, playful serious face; Subject 2 stands behind in the center, arms raised and flexing like “strongman”, smiling."
    },
    {
      "position": "top-right",
      "content": "Subject 2 leans forward toward the camera, hands on knees, curious expression; Subject 1 enters from the right side very close to camera, tilting her head, one arm arched above her head like a half-heart pose, soft smile."
    },
    {
      "position": "bottom-left",
      "content": "Piggyback pose — Subject 1 on Subject 2’s back, arms wrapped around shoulders; both laughing big, faces close to camera, dynamic motion vibe."
    },
    {
      "position": "bottom-right",
      "content": "Subject 2 bends sideways/leans forward with a goofy face; Subject 1 stands behind making playful “claw/horns” hand gestures above Subject 2’s head, slightly pouting for fun."
    }
  ]
}
```

## Generating a 4-Panel Comic Strip: 'Friends Forever'

> Çizgi roman karesi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Today's theme is {argument name="theme" default="Friends Forever"}
```

## 3x3 Cinematic Fashion Collage on a Rooftop at Sunset

> Sinematik, minimal moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A 3 × 3 grid cinematic fashion collage of a young man on a rooftop at sunset, overlooking tightly packed apartment buildings with glowing windows. He wears layered streetwear with a hoodie, structured jacket, loose-fit pants, and statement sneakers. Golden hour light wraps around his silhouette with warm orange highlights and soft shadows, shallow depth of field, realistic textures, clean but moody color grading, DSLR-quality urban fashion photography, Instagram-viral aesthetic, wide cinematic framing with a slightly low camera angle.
Top row:
Leaning casually against the railing looking into the distance; standing upright with hands in pockets facing the camera; side profile resting one elbow on the railing looking down at the city.
Middle row:
Sitting on the ledge with one knee raised and arms resting casually; back slightly turned with head over shoulder toward the camera; leaning forward on the railing with both arms looking into the sunset.
Bottom row:
One foot on a low ledge adjusting the jacket looking down; walking slowly mid-step in a candid motion; close-up upper-body shot looking directly into the camera with a calm, thoughtful expression.
Consistent outfit, lighting, environment, and identity across all nine frames, high realism, sharp subject with soft background falloff, urban rooftop mood.
```

## Serene Portrait in a Meadow with Shallow DOF

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "scene": "open meadow with tall green grass, calm and natural environment",
  "time_of_day": "overcast afternoon, soft diffused ambient light",
  "subject": {
    "identity": "same girl as the reference image, identical face, features, and proportions",
    "pose": "relaxed seated pose, slightly turned, comfortable and natural",
    "expression": "serene, peaceful, gentle",
    "outfit": "stylish light knit sweater layered over a soft flowy skirt, subtle earth tones, elegant but casual",
    "hair": "soft movement from a light breeze, natural texture"
  },
  "camera": {
    "focus": "subject sharply in focus",
    "depth_of_field": "shallow, blurred background",
    "composition": "cinematic framing, balanced and thoughtful"
  },
  "visual_style": {
    "textures": "high detail, realistic skin and fabric textures",
    "grading": "soft color grading, muted highlights",
    "aesthetic": "elegant, minimal, refined"
  },
  "render_quality": "4K, ultra realistic"
}
```

## Social Media Realism Selfie in European Café

> Fotogerçekçi, minimal selfie fotoğrafı üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "meta": {
    "aspect_ratio": "4:5",
    "resolution": "8k",
    "quality": "ultra_photorealistic",
    "camera": "iPhone 15 Pro Max",
    "lens": "26mm wide",
    "image_style": "raw iphone photo, no beauty filter, subtle grain, social media realism",
    "compression": "light jpeg compression like real instagram upload"
  },

  "scene": {
    "location": "small aesthetic city café",
    "country_feel": "southern europe",
    "interior": [
      "wooden round table",
      "simple ceramic coffee cup",
      "large window with soft daylight",
      "street reflections on glass"
    ],
    "time": "late afternoon",
    "atmosphere": "quiet café tension, people nearby but ignoring her, intimate public moment"
  },

  "lighting": {
    "type": "natural window light",
    "direction": "side-lit",
    "color_temperature": "neutral-warm daylight",
    "intensity": "medium soft",
    "effect": [
      "soft highlight on cheekbones",
      "gentle shadow under chest",
      "natural depth on waist curve",
      "skin glow without shine"
    ]
  },

  "camera_perspective": {
    "pov": "we are her phone",
    "angle": "slightly high selfie angle",
    "distance": "arm length",
    "framing": "mid-thigh to head",
    "crop": "casual imperfect framing",
    "motion": "very slight hand shake realism"
  },

  "subject": {
    "gender": "female",
    "age": "early 20s (clearly adult)",
    "ethnicity": "asian–european mix",

    "body": {
      "type": "soft-curvy instagram model",
      "waist": "small and tight",
      "hips": "round and feminine",
      "ass": "full but natural",
      "chest": "medium-full, natural",
      "legs": "thick smooth thighs",
      "posture": "relaxed but aware of body"
    },

    "skin": {
      "tone": "light warm beige",
      "texture": "real pores, no blur",
      "details": "slight warmth from daylight"
    },

    "hair": {
      "color": "dark blonde",
      "length": "long",
      "style": "loose, slightly messy",
      "details": "a few strands falling across chest and shoulder"
    },

    "face": {
      "expression": "soft seductive calm",
      "eyes": {
        "state": "half-lidded",
        "direction": "looking directly into camera"
      },
      "brows": "natural, relaxed",
      "lips": {
        "shape": "full",
        "state": "slightly parted",
        "finish": "clear gloss"
      },
      "makeup": "minimal, skin-focused, natural blush"
    },

    "pose": {
      "position": "sitting sideways on café chair",
      "hips": "angled toward camera",
      "legs": {
        "arrangement": "one leg bent slightly, thigh closest to camera",
        "effect": "thigh visually dominant in frame"
      },
      "upper_body": {
        "torso": "slight lean back",
        "shoulders": "relaxed"
      },
      "arms": {
        "phone_hand": "holding phone above face",
        "free_hand": "resting on thigh"
      }
    },

    "outfit": {
      "top": {
        "type":"{argument name=\"top type\" default=\"cropped white tank top\"}"
```

## Woman Holding Miniature Figurine Portrait Prompt

> Stüdyo ışıklı 3B sahne üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "subject": {
    "type": "portrait",
    "description": "Young woman with warm brown hair, natural makeup, freckles, and a gentle smile.",
    "clothing": {
      "item": "t-shirt",
      "color": "yellow"
    }
  },
  "object": {
    "type": "miniature figurine",
    "description": "Stylized, cartoon version of the woman with large, expressive eyes and brown hair.",
    "pose": "sitting with hands clasped",
    "clothing": {
      "shirt": "yellow t-shirt",
      "pants": "blue jeans"
    }
  },
  "action": {
    "description": "The woman is holding the miniature figurine in her clasped hands, looking at it with affection."
  },
  "lighting": {
    "type": "studio lighting",
    "quality": "soft, directional, highlighting textures"
  },
  "background": {
    "type": "studio backdrop",
    "color": "dark, blurred black/grey"
  }
}
```

## Voyeur Street Capture with Direct Flash Prompt

> Şehir ve sokak sahnesi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_type": "generate",
  "scene": {
    "effect_type": "voyeur street capture through crowd, harsh direct flash in underground darkness",
    "camera": {
      "position": "waist height shooting upward through gap between commuter bodies",
      "direction": "three-quarter low angle, camera tilted as if held at hip and fired blind",
      "lens_mm": "35mm equivalent compact camera lens",
      "aperture": "f/4.0 (fixed compact camera)",
      "angle": "low voyeur through crowd, slight dutch tilt from handheld instability",
      "angle_reference": "See Complex_Camera_Angles.md — Voyeur Shot + Low Angle: stolen image energy, forbidden capture, subject power despite candid context",
      "psychological_intent": "photographer hiding in crowd, subject caught unaware but commanding presence inverts expected power dynamic",
      "lens_characteristics": "compact camera softness, chromatic aberration at edges, built-in flash hotspot"
    }
  },
  "subject": {
    "description": "striking Black woman, early 20s, rich dark skin with golden undertones, tall and lean with elongated proportions",
    "hair": {
      "style": "elaborate sculptural loc braids in gravity-defying tentacle formation",
      "structure": "six thick rope braids radiating outward from skull in different directions",
      "behavior": "some curving upward toward subway ceiling, some sweeping horizontally across frame in front of other passengers, one braid crossing her own eye like a mask",
      "engineering": "wired or gelled into architectural shapes holding position despite train movement"
    },
    "face": {
      "makeup": "glitter pigment scattered across eyelids and cheekbones, catching flash as hot white sparkle points",
      "features": "full lips slightly parted",
      "expression": "unbothered and distant, not posing, caught mid-thought, eyes looking past camera"
    },
    "action": "standing in crowded subway car gripping overhead rail with chrome-gloved hand",
    "body_position": "standing, weight on one leg, body slightly twisted, arm raised to rail",
    "clothing": {
      "main_garment": "{argument name="garment color" default="high-gloss cherry red"} latex catsuit with front zipper from throat to navel, partially unzipped showing sternum",
      "structure": "structured shoulder points extending past natural shoulder line",
      "hardware": "chrome silver D-rings at hips, buckle straps running down outer thighs",
      "finish": "high-gloss reflective latex catching flash"
    },
    "accessories": {
      "hands": "chrome skeletal-finger gloves covering hands gripping rail",
      "jewelry": "chunky gold nameplate necklace, gold hoop earrings visible between braid gaps",
      "ankles": "chrome ankle cuffs above red patent platform boots",
      "footwear": "red patent leather platform boots"
    },
    "movement": "frozen by flash mid-natural-moment"
  },
  "crowd_elements": {
    "description": "anony"
  }
}
```

## Ultra-Realistic Candid Nighttime Smartphone Photo in Tokyo

> Fotogerçekçi fotoğraf üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Ultra-realistic candid smartphone photograph,
9:16 vertical.

Use the attached image only as a strong visual inspiration for general facial proportions and vibe,
while ensuring the generated subject remains fully original, non-identifiable, and not a face copy.

Scene
Nighttime on a quiet Tokyo city sidewalk beside a building with white ceramic tile walls.
The subject is walking past the camera, partially side-on, captured mid-step in a rushed, accidental moment.

Poses & Gestures (combined naturally)
The subject reacts instinctively to being photographed:
turning her head back mid-walk as if surprised,
raising one hand close to the lens to partially block the camera,
shy, restrained smile forming as she suppresses laughter,
body angled in half-profile while continuing to walk forward,
motion carries her slightly out of frame, imperfect framing.
Expressions are subtle and spontaneous — embarrassed, playful, fleeting — never posed.

Camera & Motion
Shot on a modern smartphone, handheld, rushed capture. Strong uncontrolled camera shake. Heavy directional motion blur across the raised hand, hair, and face. Facial features appear smeared and streaked by movement, faintly recognizable but distorted. Partial ghosting around the body. Imperfect framing, subject nearly leaving the frame.

Lighting
Flash-only lighting fired mid-motion. Harsh flash highlights on skin and hand. Deep surrounding darkness. Uneven exposure, blown highlights, hard shadows typical of hurried night phone photography.

Background
White ceramic tile wall stretches into streaked light bands due to motion blur. Street surroundings fade into darkness with minimal readable detail.

Mood
Candid, shy, slightly playful. Feels intrusive, raw, imperfect, and authentic — like a fleeting memory accidentally captured and never meant to be perfect.

Image Quality
Extremely noisy. Heavily blurred. Raw smartphone look. Not cinematic. Not editorial. Not polished.

Negative Prompt
anime, illustration, painting, stylized,
studio lighting, beauty lighting, soft portrait,
sharp focus, clean face, perfect anatomy, smooth skin,
fashion editorial, posed portrait, cinematic grading, film still,
tripod shot, professional photography,
identity match, face copy, real person replication.

– no anime, illustration, cartoon, or doll-like features
– no beauty filters, no airbrushed skin
– no face reshaping or eye enlargement
– no exaggerated body curves
– no extra or missing fingers
– no distorted arms, shoulders, or neck
– no studio or cinematic lighting
– no fashion posing
```

## 2x2 Winter Ski Selfie Collage with Dog

> Selfie fotoğrafı üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_composition": {
    "layout": "2x2 grid (quad-panel collage) of four nearly identical selfie-style photographs.",
    "subject_positioning": "Two young women and a small dog are centered in the foreground, positioned from the chest up.",
    "camera_angle": "High-angle selfie perspective, slightly tilted."
  },
  "subjects": {
    "woman_left": {
      "hair": "Long, blonde, straight hair with a side part.",
      "clothing": "White quilted puffer jacket, black undershirt.",
      "accessories": "Black ski goggles resting on her forehead.",
      "expression": "Broad, cheerful smile showing teeth."
    },
    "woman_right": {
      "hair": "Long, wavy brunette hair.",
      "clothing": "Black puffer jacket.",
      "accessories": "Cream-colored ribbed knit beanie.",
      "expressions_per_panel": {
        "top_left": "Gentle smile.",
        "top_right": "Winking and making a peace sign (V-sign) with her hand.",
        "bottom_left": "Pouting/kissing face.",
        "bottom_right": "Pouting/kissing face (identical to bottom left)."
      }
    },
    "dog": {
      "breed_type": "Small white fluffy dog ({argument name=\"dog breed\" default=\"Maltese or Bichon Frise type\"}).",
      "features": "Dark eyes, black nose, tongue slightly out in a 'happy' expression.",
      "position": "Held centrally between the two women."
    }
  },
  "background_and_environment": {
    "setting": "Alpine ski resort mountainside.",
    "landscape": "Snow-covered mountain peaks under a clear blue sky.",
    "infrastructure": "Red gondola lift cabins on a cable line, ski lift pylons, and orange safety markers.",
    "props": "A pair of white 'HEAD' brand skis standing upright in the snow on the left side of the frame.",
    "lighting": "Bright, natural daylight with soft shadows, characteristic of a sunny day on the slopes."
  },
  "style": {
    "medium": "High-resolution digital photography.",
    "vibe": "Cheerful, adventurous, lifestyle, travel-oriented."
  }
}
```

## iPhone Photobooth Collage Prompt with Reference Lock

> Sinematik, minimal kolaj üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "task": "Create an iPhone-realistic photobooth collage (4 photos in a 2x2 grid)",
  "subjects": [
    {
      "id": "Subject 1",
      "description": "EXACTLY from the Reference Image (same face, hairstyle, skin tone, body proportions, overall look).",
      "outfit": "EXACTLY the same as in the Reference Image. Do not change clothing, glasses, or accessories."
    },
    {
      "id": "Subject 2",
      "description": "EXACTLY from the Reference Image (same face, hairstyle, skin tone, body proportions, overall look).",
      "outfit": "EXACTLY the same as in the Reference Image. Do not change clothing, glasses, or accessories."
    }
  ],
  "scene": {
    "location": "Inside a small BOX photo booth",
    "background": "Matte blue walls and blue floor, tight enclosed corner, clean minimal environment",
    "camera_look": "Ultra wide / slight fisheye lens look with subtle perspective distortion typical of photobox cameras. iPhone 17 Pro, photobooth wide-angle.",
    "lighting": "Bright neutral-white flash lighting, evenly illuminating faces, soft shadow falloff on blue walls, crisp detail, realistic skin texture. Direct neutral white flash (no yellow / no warm tone).",
    "aesthetic": "4K, amateur photobooth aesthetic, high contrast but still natural, no cinematic grading, no heavy beauty filter, no blur, no text, no watermark."
  },
  "layout": {
    "type": "2x2 grid collage",
    "aspect_ratio": "9:16 (vertical collage)",
    "style": "Clean, with NO white borders, NO frame lines, NO gaps, and NO outlines between photos (seamless collage). Each frame fills its quadrant edge-to-edge."
  },
  "frames": [
    {
      "position": "top-left",
      "content": "Subject 1 leans diagonally toward the camera from the front-left, one arm stretched down, playful serious face; Subject 2 stands behind in the center, arms raised and flexing like “strongman”, smiling."
    },
    {
      "position": "top-right",
      "content": "Subject 2 leans forward toward the camera, hands on knees, curious expression; Subject 1 enters from the right side very close to camera, tilting her head, one arm arched above her head like a half-heart pose, soft smile."
    },
    {
      "position": "bottom-left",
      "content": "Piggyback pose — Subject 1 on Subject 2’s back, arms wrapped around shoulders; both laughing big, faces close to camera, dynamic motion vibe."
    },
    {
      "position": "bottom-right",
      "content": "Subject 2 bends sideways/leans forward with a goofy face; Subject 1 stands behind making playful “claw/horns” hand gestures above Subject 2’s head, slightly pouting for fun."
    }
  ]
}
```

## Modern Anime Illustration with Golden Hour Lighting

> Minimal, retro illüstrasyon üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_configuration": {
    "type": "illustration",
    "quality_tier": "ultra_hd_masterpiece",
    "aspect_ratio": "9:16",
    "orientation": "vertical_long"
  },
  "visual_elements": {
    "subject": {
      "demographics": "Young female character",
      "hair": "Voluminous, wavy {argument name=\"hair color\" default=\"chestnut brown\"} hair, slightly messy and wind-swept look, layered texture",
      "expression": "Serene, eyes closed, peaceful slight smile, soft makeup with blushing cheeks",
      "body_type": "Curvy, fit physique, soft skin texture"
    },
    "apparel": {
      "top": "Plain white ribbed racerback tank top, tight fit, sleeveless",
      "bottom": "High-waisted two-tone denim shorts (split color: one leg white/very light wash, one leg classic light blue), raw frayed hem lines, button closure"
    },
    "pose_and_action": {
      "stance": "Standing relaxed, leaning back against a dark wall or doorframe",
      "arms": "Both arms raised, one hand touching the back of the head/hair, elbows out",
      "framing": "Upper body to mid-thigh (3/4 shot or cowboy shot)"
    },
    "art_style": {
      "genre": "Modern Anime / Manhwa style digital illustration",
      "rendering": "Cel-shaded with soft airbrushed gradients, clean thin line art",
      "aesthetic": "Warm, nostalgic, summer vibe, romanticized realism"
    },
    "lighting_and_atmosphere": {
      "source": "Golden hour sunlight (late afternoon sun)",
      "direction": "Side lighting creating strong contrast",
      "shadows": "Deep, warm shadows on the background and side of the body not facing the light",
      "highlights": "Bright, warm glow on skin and hair, rim lighting effect"
    },
    "background": {
      "details": "Dark, minimalistic interior wall or doorframe",
      "purpose": "To provide high contrast against the brightly lit subject"
    }
  }
}
```

## Dramatic Urban Portrait with Overhead Lighting

> Portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A young women with tousled brown hair, wearing a white, orange, and black color-block jacket, leans against a dark pillar or wall. She is looking upwards with a pensive expression, her face partially illuminated by a bright light source from above and to his right, casting a shadow on the left side of her face and the background. The overall lighting is dramatic, with warm tones on her skin and hints of cooler tones in the shadows. The background is softly blurred and dark, suggesting an urban.
```

## iPhone-Realistic 2x2 Photobooth Collage

> Sinematik, minimal kolaj üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "task": "Create an iPhone-realistic photobooth collage (4 photos in a 2x2 grid)",
  "subjects": [
    {
      "id": "Subject 1",
      "description": "EXACTLY from the Reference Image (same face, hairstyle, skin tone, body proportions, overall look).",
      "outfit": "EXACTLY the same as in the Reference Image. Do not change clothing, glasses, or accessories."
    },
    {
      "id": "Subject 2",
      "description": "EXACTLY from the Reference Image (same face, hairstyle, skin tone, body proportions, overall look).",
      "outfit": "EXACTLY the same as in the Reference Image. Do not change clothing, glasses, or accessories."
    }
  ],
  "scene": {
    "location": "Inside a small BOX photo booth",
    "background": "Matte blue walls and blue floor, tight enclosed corner, clean minimal environment",
    "camera_look": "Ultra wide / slight fisheye lens look with subtle perspective distortion typical of photobox cameras. iPhone 17 Pro, photobooth wide-angle.",
    "lighting": "Bright neutral-white flash lighting, evenly illuminating faces, soft shadow falloff on blue walls, crisp detail, realistic skin texture. Direct neutral white flash (no yellow / no warm tone).",
    "aesthetic": "4K, amateur photobooth aesthetic, high contrast but still natural, no cinematic grading, no heavy beauty filter, no blur, no text, no watermark."
  },
  "layout": {
    "type": "2x2 grid collage",
    "aspect_ratio": "9:16 (vertical collage)",
    "style": "Clean, with NO white borders, NO frame lines, NO gaps, and NO outlines between photos (seamless collage). Each frame fills its quadrant edge-to-edge."
  },
  "frames": [
    {
      "position": "top-left",
      "content": "Subject 1 leans diagonally toward the camera from the front-left, one arm stretched down, playful serious face; Subject 2 stands behind in the center, arms raised and flexing like “strongman”, smiling."
    },
    {
      "position": "top-right",
      "content": "Subject 2 leans forward toward the camera, hands on knees, curious expression; Subject 1 enters from the right side very close to camera, tilting her head, one arm arched above her head like a half-heart pose, soft smile."
    },
    {
      "position": "bottom-left",
      "content": "Piggyback pose — Subject 1 on Subject 2’s back, arms wrapped around shoulders; both laughing big, faces close to camera, dynamic motion vibe."
    },
    {
      "position": "bottom-right",
      "content": "Subject 2 bends sideways/leans forward with a goofy face; Subject 1 stands behind making playful “claw/horns” hand gestures above Subject 2’s head, slightly pouting for fun."
    }
  ]
}
```

## Urban Streetwear Portrait at Golden Hour Prompt

> Fotogerçekçi, sinematik moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A stylish young man sitting confidently on raw concrete steps inside a dense urban housing complex during golden hour. He wears a hooded sweatshirt layered under a premium streetwear jacket with minimal embroidered patches, relaxed cargo pants, and bold high-top sneakers. Shot from a low, slightly wide angle to enhance dominance and attitude. Warm golden sunlight from the setting sun and street lamps creates long shadows, glowing highlights on the face, and cinematic depth. Tall apartment buildings with softly lit windows fill the background. Ultra-realistic DSLR look, shallow depth of field, crisp fabric textures, natural skin tones, subtle film grain, Instagram-trending urban vibe, 4K quality.
```

## Photorealistic Candid Street Portrait with Extreme Shallow DOF

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Core Intent: Create a photorealistic candid street-fashion portrait with extreme shallow depth of field where a single woman is sharply in focus in the mid-ground, surrounded by a moving crowd rendered as soft blur/bokeh. Preserve the exact framing, subject placement, color grade, and atmosphere.

1) Composition & Framing (LOCK)

•Aspect: 4:5 vertical.

•Camera height: chest-to-eye level (slightly above the subject’s shoulder line).

•Framing: mid-ground subject centered slightly left-of-center, from upper chest to top of head clearly visible; shoulders included; background heavily blurred.

•Foreground: two large blurred human shapes frame the subject:

•Left foreground: blurred middle-aged man occupying left third, grey/blue jacket, face out of focus.

•Right foreground: blurred person occupying right-lower quadrant (dark hair), also out of focus.

•Mid-right: blurred older bald man head/shoulder visible behind subject’s right shoulder.

•Background: dense city street with yellow taxi/cab shapes and warm orange bokeh lights; tall urban forms dissolve into creamy blur.

2) Subject (Primary)

•Person: young adult woman, fair/light skin, subtle freckles, natural editorial beauty.

•Hair: medium brown, messy low updo/bun with loose wisps; slightly damp/urban texture; flyaways framing face.

•Expression: calm, slightly serious/curious; lips relaxed; eyes looking directly toward camera with a soft, neutral intensity.

•Pose: body facing right (3/4 profile), head turned back over left shoulder to look at camera.

3) Wardrobe & Accessories (Exact Feel)

•Outerwear: {argument name="outerwear color" default="beige/tan"} trench coat (matte cotton), collar open, classic lapels, slightly rumpled city-wear texture.

•Bag: small shoulder bag with thin gold chain strap on her right shoulder; strap catches a bit of light; bag itself mostly hidden.

•Jewelry: small earring visible (subtle, warm tone).

4) Environment (Street Mood)

•Busy metropolitan sidewalk/street scene, crowd density high.

•Background palette: teal/green-grey city haze + yellow cab + warm orange bokeh lights.

•No readable signage, no sharp background details—everything behind subject remains creamy blur.

5) Lighting (LOCK)

•Natural daylight, overcast-to-soft sun (diffused), no harsh shadows.

•Subject face evenly lit with gentle highlights on cheekbones and nose; cinematic soft contrast.

6) Camera & Optics (CRITICAL)

•Look: telephoto candid portrait with strong compression.

•Lens: 85mm–135mm range, wide open (f/1.4–f/2.0).

•Focus: tack-sharp on subject’s eyes and eyelashes; foreground and background strongly out of focus.

•Depth: creamy bokeh, smooth falloff, mild cat-eye bokeh at edges.

•Shutter/feel: background crowd appears naturally blurred from DOF; slight motion blur suggested in foreground figures.

7) Color Science / Grade (LOCK)

•Cinematic teal/green wash in shadows and background.

•Warm highlights (skin tones natural, slightly warm).

•Yellow taxi pops softly; orange bokeh lights glow.

•Fine
```

## European Street Fashion Mirror Selfie Prompt

> Sinematik, retro moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A stylish woman taking a mirror selfie on a European cobblestone street, wearing a {argument name="outerwear" default="brown tweed blazer"}, white shirt with a cream tie, wide-leg dark trousers, and brown leather shoes, accessorized with a brown newsboy cap and amber tinted aviator sunglasses, long dark wavy hair, holding a black smartphone in front of her face, vintage menswear inspired outfit, {argument name="color palette" default="autumn color palette"}, cinematic street photography, shallow depth of field, soft natural light, background of old European buildings and pedestrians slightly blurred, high fashion editorial look, {argument name="film style" default="35mm film style"}, realistic, high detail, muted tones, aesthetic composition.
```

## Peaky Blinders Inspired Cinematic Portrait

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
A hyper-realistic cinematic 3:4 vertical half-body portrait of a young man with the exact face from reference image, leaning casually against a 1920s smoky bar table, holding a vintage walking cane. He wears Peaky Blinders-inspired attire-tailored wool three-piece suit, waistcoat, tie, and flat cap. Head slightly down, eyes locked on camera with an intense, confident stare. Warm, ambient lighting casts moody shadows; blurred crowd and glowing whisky bottles in soft bokeh create depth. Shot with 85mm f/1.4 lens, 8K quality, highlighting fabric textures and facial expression.
```

## Dual Prompts: Painterly Portrait and Pixar-Style 3D Character

> Sinematik, retro 3B sahne üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
1. A dreamy, painterly portrait of a young woman with soft freckles and warm peach-toned skin, eyes closed with a peaceful smile. She has wavy brown hair styled in a loose side braid with wispy strands framing her face. She is wearing a colorful watercolor-patterned blouse in teal, orange, coral, and yellow tones, with brown corduroy suspenders and high-waisted pants. She is leaning casually against a rustic wooden wall and window frame with peeling paint in turquoise, cream, and faded coral colors. Soft golden hour lighting, warm cinematic glow, shallow depth of field, ultra-detailed fabric texture, visible brushstroke effect, cozy nostalgic atmosphere, fine art illustration style, soft realism, high resolution, 4k.

2. A whimsical 3D animated girl character with big expressive turquoise eyes, soft freckles across her nose, and warm peach skin, wearing a colorful patchwork corduroy overall dress in teal, orange, and mustard yellow over a fuzzy striped sweater in red, yellow, and teal. She has wavy brown hair in a loose messy bun with soft strands framing her face, wearing gold hoop earrings. She is standing casually with hands in her pockets, leaning against a rustic wooden wall with peeling paint in vibrant red, teal, and yellow tones. Soft cinematic lighting, shallow depth of field, ultra-detailed textures, cozy warm color palette, Pixar-style / Disney-style 3D character, high realism, 4k, sharp focus, charming, dreamy atmosphere.
```

## Generating a Scene: No Wedding, No Email

> Çift fotoğrafı üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Not only will there be no wedding, but even emails will stop coming.
```

## 1970s Cinematic Fashion Portrait Prompt for Gemini Nano Banana Pro

> Fotogerçekçi, sinematik moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A cinematic 1970s-inspired fashion portrait of a graceful young woman seated on worn stone steps outside a cozy street café. She holds an ornate deep-green ceramic coffee cup with delicate gold rim accents, gently resting it in her hands as she gazes softly toward the camera with calm confidence. Her expression feels serene, thoughtful, and timeless.
Her hair falls in soft, natural waves with loose strands framing her face, styled in a classic vintage manner. Makeup reflects 1970s elegance: matte crimson-red lips, subtle winged eyeliner, warm-toned blush, and softly defined brows. She wears a luxurious {argument name="clothing item" default="forest-green knitted sweater"} with a relaxed fit, paired with a flowing black tulle skirt that moves lightly with the air.
A warm plaid scarf in earthy browns, burnt orange, and muted reds is draped casually around her neck. Beside her rests a premium dark-green leather crossbody bag with gold filigree hardware and a delicate chain strap.
The background features an autumn café street with scattered fallen leaves, glowing amber lights behind glass windows, and a soft urban stillness. Shot with an 85mm lens at f/1.8, shallow depth of field, warm analog film grain, muted earthy palette, {argument name="mood" default="dreamy cinematic mood"}, ultra-realistic fashion editorial photography inspired by classic 1970s film aesthetics.
```

## Candid Kitchen Cooking Scene JSON Prompt

> Fotogerçekçi fotoğraf üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "generation_request": {
    "meta_data": {
      "tool": "NanoBanana Pro",
      "task_type": "photorealistic_single_image_with_identity_lock",
      "version": "v1.0_KITCHEN_COOKING_CANDID_ONE_REF",
      "priority": "high"
    },
    "references": {
      "reference_images": {
        "primary_subject": "UPLOAD_MALE_REFERENCE_IMAGE (REQUIRED)"
      },
      "reference_rules": {
        "exactly_one_reference_only": true,
        "preserve_identity_primary": true,
        "identity_lock_strength": 0.995,
        "face_similarity_priority": "MAX",
        "strict_face_match": true,
        "no_identity_drift": true,
        "no_face_morphing": true,
        "no_beautification": true,
        "preserve_skin_texture": true
      }
    },
    "output_settings": {
      "aspect_ratio": "4:5",
      "orientation": "portrait",
      "resolution_target": "ultra_high_res",
      "render_style": "ultra_photoreal_candid_lifestyle",
      "sharpness": "crisp_but_natural",
      "film_grain": "subtle_analog"
    },
    "hard_constraints": [
      "Single subject only (the referenced male). No extra people.",
      "Face must match the reference exactly.",
      "No text, no logos, or watermarks.",
      "Realistic anatomy: no extra fingers/limbs."
    ],
    "creative_prompt": {
      "scene_summary": "Photoreal candid lifestyle photo in a modern home kitchen at night. The same man from the reference is leaning over a stovetop, cooking nachos in a large pan and grating cheese over them. Warm under-cabinet lighting, cozy intimate vibe, natural imperfections and texture.",
      "environment": {
        "location": "modern kitchen",
        "details": [
          "white square tile backsplash",
          "black induction cooktop",
          "under-cabinet light casting warm highlights",
          "countertop with casual items (mortar & pestle, tray, paper towel)"
        ],
        "time": "evening / night indoor"
      },
      "subject": {
        "identity": "EXACT same face as reference",
        "wardrobe": {
          "top": "{argument name=\"top wear\" default=\"shirtless OR sleeveless dark tank top\"} (choose the more realistic based on reference body/skin tone)",
          "bottom": "dark casual pants"
        },
        "pose_action": {
          "action": "grating cheese with both hands over a pan of nachos",
          "body_language": "leaning forward, focused on cooking",
          "expression": "soft concentration, subtle smile optional"
        },
        "details_to_keep_real": [
          "realistic arm hair and skin pores",
          "natural shadows on muscles",
          "accurate hands holding grater and cheese block"
        ]
      },
      "food_prop": {
        "dish": "nachos in a large pan",
        "topping": "freshly grated cheese falling onto chips",
        "realism_notes": "crispy chip texture, cheese strands visible, no plastic look"
      },
      "camera": {
        "style": "candid handheld phone photo look",
        "lens_feel": "28-"
      }
    }
  }
}
```

## Low-Quality Smartphone Photo Collage of Pilates Session

> Sinematik, minimal kolaj üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A beautiful, sensual blond woman doing Pilates, shown as a 2×2 grid collage on a 4:5 canvas. Each panel is a low-quality smartphone photo, casual and unpolished, as if taken during a workout break.

elegant facial features, and a calm yet confident presence. Her expression is focused and relaxed, not posed for a professional shoot.

Outfit (same in all frames):

Gray tight shorts

White sports bra with a deep neckline
Simple, realistic gym wear, slightly wrinkled, natural fit.

2×2 Grid – Pilates Movements (Smartphone Style)

Standing Roll Down – casual framing, slightly cropped feet, imperfect angle

Pilates Hundred (on mat) – mild motion blur in arms, uneven focus

Side Leg Lift – tilted framing, phone held slightly off-level

Seated Spine Stretch / Mermaid Stretch – relaxed posture, soft blur at edges

Smartphone Photo Look

Front or rear smartphone camera

Low resolution, slight blur
Visible film grain / digital noise
Uneven exposure and white balance
Mild wide-angle distortion
Handheld feel, imperfect framing
No retouching, natural skin texture
Environment
Simple Pilates studio or gym corner
Neutral walls, basic mats
No staged lighting, only ambient indoor light
Ordinary, real workout atmosphere
Optional Negative Prompt

professional studio lighting, DSLR quality, cinematic look, ultra-sharp focus, fashion shoot, CGI, cartoon style
```

## Hyper-realistic fashion portrait prompt for Ana de Armas style image generation

> Fotogerçekçi, sinematik moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt": {
    "subject_description": {
      "main_subject": "Portrait of a stunning young woman with long, voluminous dark brunette hair",
      "facial_features": "Hazel-brown eyes with sharp winged eyeliner, glowing dewy skin texture, high cheekbones with highlighter, soft full lips slightly parted, strong jawline",
      "hair_style": "Messy waves, hand running through hair at the crown lifting the roots, loose strands falling over face",
      "expression": "Sultry, intense direct gaze, confident and alluring",
      "attire": "Simple tight black t-shirt"
    },
    "lighting_and_atmosphere": {
      "type": "Dramatic chiaroscuro lighting, hard sunlight beam hitting the face",
      "shadows": "Deep contrast shadows covering half the face and body, creating a diagonal split between light and dark",
      "color_palette": "Warm golden skin tones contrasted with deep blacks and neutral grey background",
      "mood": "Cinematic, moody, intimate, elegant"
    },
    "technical_specs": {
      "camera_angle": "Eye-level close-up shot",
      "focus": "Sharp focus on eyes, shallow depth of field",
      "resolution": "8k uhd, hyper-realistic, highly detailed",
      "style": "Fashion photography, magazine editorial style"
    }
  },
  "negative_prompt": [
    "crosseyed",
    "bad anatomy",
    "text",
    "watermark",
    "grainy",
    "distorted hands",
    "extra fingers",
    "low contrast",
    "flat lighting",
    "cartoonish",
    "3d render",
    "blur"
  ],
  "parameters": {
    "aspect_ratio": "9:16",
    "sampler": "DPM++ 2M Karras",
    "steps": 30,
    "cfg_scale": 7.0
  }
}
```

## Y2K Influencer Flash Photo Portrait

> Portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_structure": {
    "subject": {
      "demographics": "Young woman, light skin tone",
      "hair": "Long straight black hair with bold {argument name="highlight color" default="rose-pink"} chunky highlights framing face",
      "expression": "Playful pout with slight head tilt",
      "pose": "Standing square, elbows bent outward, hands holding hair"
    },
    "outfit": {
      "top": "Black matte strapless corset with sweetheart neckline",
      "accessories": [
        "Lace fingerless gloves",
        "Metal ring choker",
        "Silver chain belt draped at hips"
      ]
    },
    "makeup": {
      "eyes": "Winged eyeliner, thick lashes",
      "lips": "Glossy pink lipstick"
    },
    "environment": {
      "location": "Indoor hallway",
      "background": "Large framed artwork with dark silhouette subject"
    },
    "lighting_and_style": {
      "aesthetic": "Y2K influencer flash photo",
      "lighting": "Hard on-camera flash with vignette",
      "quality": "Sharp, raw, digital snapshot look"
    }
  }
}
```

## Candid Mirror Selfie in Soft Aesthetic Bedroom

> Fotogerçekçi, minimal selfie fotoğrafı üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt": "Mirror selfie in a soft aesthetic bedroom. A young woman sitting on a beige carpet floor, full body visible. She wears a fitted black long-sleeve mini dress, white thigh-high ribbed socks, and white sneakers. Blonde hair with soft bangs, slightly wavy and shoulder length. Neutral, slightly sad expression, looking at her phone screen while taking the selfie. iPhone with triple camera visible in the mirror. Cozy bedroom background with a black dresser, minimal decor, clean white wall, and soft indoor lighting. Natural skin tones, realistic body proportions. Casual yet stylish pose with legs folded to the side. High realism, sharp focus, lifestyle photography, Instagram aesthetic, candid mirror shot.",
  "negative_prompt": "low quality, blurry, overexposed, underexposed, distorted face, extra fingers, extra limbs, bad anatomy, cropped body, watermark, text, logo, heavy makeup, cartoon, anime, painting",
  "style": "photorealistic",
  "camera": {
    "type": "smartphone",
    "model": "iPhone",
    "lens": "wide",
    "angle": "mirror selfie"
  },
  "lighting": "soft indoor ambient lighting",
  "quality": "high",
  "aspect_ratio": "4:5",
  "seed": "random"
}
```

## Nano Banana Pro Cinematic Night Romcom Ride Prompt

> Fotogerçekçi, sinematik çift fotoğrafı üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "generation_request": {
    "meta_data": {
      "tool": "NanoBanana Pro",
      "task_type": "photoreal_cinematic_night_fair_ride_couple_swing_motion_blur",
      "version": "v1.0_AMUSEMENT_SWING_RIDE_NEON_BOKEH_ROMCOM",
      "priority": "highest"
    },
    "references": {
      "female_reference_image": {
        "slot": 1,
        "purpose": "FEMALE_IDENTITY_LOCK",
        "strict_identity_lock": true
      },
      "male_reference_image": {
        "slot": 2,
        "purpose": "MALE_IDENTITY_LOCK",
        "strict_identity_lock": true
      },
      "composition_reference_image": {
        "source": "UPLOAD_REFERENCE_IMAGE (OPTIONAL)",
        "purpose": "EXACT_COMPOSITION_LIGHTING_MOTION_LOCK",
        "strict_lock": true,
        "no_layout_drift": true,
        "preserve_framing": true
      }
    },
    "output_settings": {
      "aspect_ratio": "4:5",
      "orientation": "portrait",
      "resolution": "ultra_high_res",
      "render_style": "ultra_photoreal_cinematic_romcom_night",
      "sharpness": "faces_tack_sharp_background_motion_blur",
      "film_grain": "subtle_analog",
      "color_grade": "teal_magenta_neon_filmic"
    },
    "hard_constraints": [
      "Exactly 2 main people only (one female, one male) in the foreground swing seat.",
      "Faces must match the uploaded references with maximum similarity (no morphing).",
      "Match the reference concept: couple riding a chair-swing amusement ride at night.",
      "Visible swing chains and seat, realistic rigging and perspective.",
      "Cinematic motion blur in background lights, but faces remain sharp.",
      "No text, no logos, no watermark.",
      "Photoreal anatomy: correct hands, legs, and seat interaction."
    ],
    "camera": {
      "style": "cinematic night photography",
      "lens": "35mm",
      "aperture": "f/1.8",
      "focus": "locked on couple faces and torsos",
      "shutter_speed": "1/30",
      "iso": 1600,
      "white_balance": "cool_night_neon"
    },
    "lighting": {
      "type": "mixed neon + ride lights",
      "contrast": "medium_high",
      "highlights": "sparkly bokeh points, controlled on skin",
      "shadows": "soft, lifted by ambient city/ride glow"
    },
    "prompt": {
      "scene_summary": "Ultra-photoreal cinematic romcom night scene at an amusement park. A couple sits together on a chair-swing ride seat, suspended by visible metal chains. They are mid-ride, slightly angled as they swing, laughing and looking at each other. The background is a city-like blur of colorful carnival lights and neon bokeh streaks (strong motion blur), creating a sense of speed and height. The couple remains sharp and well-exposed, with natural skin texture and realistic fabric detail.\n\nWardrobe (match the reference vibe):\n- Male: {argument name="male shirt" default="plain white t-shirt"}, light blue jeans, casual sneakers.\n- Female: {argument name="female top" default="beige/tan sleeveless top"}, ripped light jeans, white sneakers.\n\nComposition:\n- Couple centered in the frame, sea"
  }
}
```

## Top-Down Sunbathing Bikini Portrait

> Minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "subject": {
    "demographics": "Young adult fictional woman, clearly 21–24",
    "hair": {
      "color": "natural copper red",
      "style": "long softly wavy hair flowing naturally",
      "length": "mid-back"
    },
    "face": {
      "shape": "soft oval",
      "eyes": "blue-grey almond eyes",
      "expression": "soft relaxed smile with eyes gently closed",
      "skin": "very fair porcelain skin with light natural freckles"
    },
    "body": {
      "build": "soft feminine realistic proportions",
      "bust": "full natural chest with realistic weight and shape",
      "posture": "upright seated, shoulders relaxed"
    }
  },

  "pose_and_camera": {
    "pose": "she is seated on an outdoor lounge chair with her hands placed behind her on the seat for support",
    "torso": "upper body slightly leaning forward in a natural relaxed way",
    "head": "tilted slightly downward",
    "camera_angle": "clearly top-down, taken from slightly above her eye level",
    "framing": "upper body and hips fully visible",
    "visual_emphasis": "due to the top-down angle, the chest area appears naturally prominent and clearly visible, similar to a bikini lifestyle photo"
  },

  "wardrobe": {
    "outfit_type": "two-piece bikini",
    "color": "{argument name="bikini color" default="bright orange"}",
    "style": "minimal classic bikini with thin straps and metal ring details",
    "fit": "realistic natural fabric tension"
  },

  "environment": {
    "setting": "sunlit outdoor patio area",
    "floor": "light stone tiles",
    "furniture": "neutral toned lounge chair",
    "background": "soft greenery and bushes",
    "lighting": "bright warm natural sunlight with soft shadows",
    "mood": "calm relaxed summer atmosphere"
  },

  "aesthetic": {
    "style": "realistic natural photography",
    "tone": "warm sunlit lifestyle feeling",
    "color_palette": "orange swimwear contrasting with pale skin and natural tones"
  },

  "negative_prompt": {
    "avoid": [
      "cartoon or anime style",
      "unrealistic proportions",
      "studio background",
      "flat front-facing camera angle",
      "blurred background",
      "harsh lighting",
      "airbrushed plastic skin"
    ]
  }
}
```

## Image Generation Prompt for Shocked Young Woman

> Kadın figürlü görsel üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Use the same face from the reference image without changing facial features 
{
  "image_description": {
    "subject": {
      "person": "Young woman with {argument name="hair color" default="blonde"} hair and fair skin",
      "expression": "Extremely shocked and surprised, mouth wide open in a gasp, eyes rolled slightly upward, dramatic facial expression",
      "pose": "Reclining or lying down, captured from a low-angle perspective looking up"
    },
    "clothing_and_style": {
      "top": "{argument name="top color" default="Purple"} sheer or mesh top with a solid chest panel featuring a large, colorful butterfly print (yellow, orange, and red wings)",
      "details": "Small iridescent sequins or rhinestones on the fabric, dark nail polish on visible hand"
    },
    "environment": {
      "background": "A patterned pillow with a floral or leaf motif in shades of burgundy and beige, plain off-white wall behind it",
      "lighting": "Soft, indoor ambient lighting, slightly shadowed"
    },
    "technical_attributes": {
      "camera_angle": "Close-up, extreme low angle (worm's eye view)",
      "image_quality": "Slightly grainy, candid smartphone photography style, soft focus",
      "color_palette": "Deep purples, vibrant yellows from the butterfly print, and muted earth tones in the background"
    }
  }
}
```

## Contemporary Cinematic Fashion Portrait in a Luxury Elevator

> Sinematik, lüks moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "render_goal": "Contemporary cinematic fashion portrait",
  "subject": {
    "pose": "{argument name="subject pose" default="female standing inside a luxury elevator"}",
    "expression": "{argument name="subject expression" default="subtle confident smile"}"
  },
  "wardrobe": "{argument name="wardrobe description" default="sleek satin gown in muted graphite tone"}",
  "environment": {
    "location": "brushed metal elevator interior",
    "props": "soft ceiling lights, mirror reflections"
  }
}
```

## Intimate Portrait of Man Reading in Red Heart Sweater

> Fotogerçekçi portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Concept & Mood

Intimate lifestyle–fashion editorial with quiet masculine warmth and thoughtful calm.
Soft, cozy atmosphere reminiscent of a private winter afternoon spent reading indoors.
Emotional restraint with gentle confidence — reflective, composed, subtly romantic without performance.
Feels like a real, candid moment captured naturally, not posed or styled for effect.

---

Subject & Anatomy

Adult man with realistic proportions and natural build.
Relaxed posture with subtle asymmetry — body leaning forward slightly, one arm resting on the table, head supported by the hand.
Natural weight distribution through the elbow and forearm resting on the surface.
No tension in the shoulders or neck, posture feels unforced and comfortable.

---

Pose & Perspective

Seated at a wooden table indoors.
Head gently tilted, cheek resting against the palm of the hand.
Other arm relaxed and folded near an open book on the table.
Camera positioned at eye level, slightly off-center, creating an intimate, conversational perspective.
Framing is mid-close portrait, focusing on face, hands, and upper torso.

---

Face & Expression

Soft, calm expression with a subtle, knowing half-smile.
Eyes relaxed and warm, making gentle eye contact with the camera.
Brows natural and expressive, conveying ease and quiet confidence rather than performance.
Facial hair neatly groomed with realistic density and texture.

---

Skin (Key Focus)

Highly realistic skin texture featuring:

visible pores

natural tonal variation

subtle under-eye texture

realistic beard shadow and transitions
Skin appears alive and tactile.
No smoothing, no beauty retouching, no artificial glow or plastic finish.

---

Hair & Grooming

Medium-length dark hair with natural volume and movement.
Softly tousled with slight wave, imperfect strands falling naturally across the forehead.
Hair density realistic, not styled or over-defined.
Beard neatly trimmed, edges soft and organic, not sharply sculpted.

---

Wardrobe & Styling

Cozy {argument name="sweater color" default="red"} knit sweater with small {argument name="motif" default="white heart"} motifs.
Fabric appears thick and warm, with:

visible knit texture

realistic folds and stretch around elbows and shoulders

natural drape and compression at contact points
Sweater reads as casual, intimate, and personal — not fashion-staged.

---

Environment & Props

Simple indoor setting with a wooden table surface.
An open book placed naturally in front of the subject, pages slightly curved and imperfect.
Background softly blurred, suggesting a quiet home or café interior.
No distracting elements, environment supports calm and intimacy.

---

Lighting

Soft natural window light only.
Light falls gently across the face, creating smooth highlight-to-shadow transitions.
Warm, diffused illumination with no harsh shadows.
No artificial lighting, no flash, no studio feel.

---

Camera & Optics

Photographer mindset.
Full-frame look with a 50–55mm perspective.
```

## Hyper-realistic flash photography prompt featuring Jenna Ortega against a brick wall

> Fotogerçekçi fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "subject": {
    "description": "{argument name="subject description" default="Jenna Ortega, fit physique, looking back over left shoulder towards the camera."}",
    "hair": "Long, dark brown, straight to slightly wavy hair, parted in the middle, falling over the back.",
    "face": "Light complexion with prominent natural freckles on cheeks and nose. Light hazel-green eyes with defined lashes. High-gloss, dewy skin finish (glass skin) with visible pores and texture. Glossy brownish-red lipstick. Sharp jawline.",
    "skin_texture": "Hyper-realistic skin texture, visible pores, natural skin imperfections, freckles on face and shoulder, high specular highlights from flash."
  },
  "clothing": {
    "outfit": "{argument name="outfit" default="Black form-fitting dress, backless design with a single off-the-shoulder strap visible on the left arm."}",
    "accessories": "Gold bangle bracelet, layered gold chain bracelets on left wrist, gold rings on fingers."
  },
  "environment": {
    "setting": "Indoor setting against a textured, exposed red and brown brick wall.",
    "background_details": "Razor-sharp details on the brickwork and mortar. No blur. Distinct, hard shadow of the subject cast directly onto the wall behind her.",
    "mood": "Edgy, nightlife, candid celebrity snapshot style, confident."
  },
  "lighting": {
    "type": "Hard, direct on-camera flash.",
    "qualities": "High contrast, harsh shadows, bright specular highlights on the cheekbones, forehead, and shoulder. Cool-neutral color temperature.",
    "shadows": "Sharp, defined shadow cast on the brick wall immediately behind the subject."
  },
  "camera_gear": {
    "style": "Flash photography / Paparazzi style.",
    "lens": "35mm or 50mm prime lens.",
    "settings": "Aperture f/8 to f/11 (to maintain sharpness on both subject and wall), ISO 100, Shutter Speed 1/200s.",
    "sensor": "Full-frame high-resolution digital sensor (e.g., Sony A7R or similar)."
  },
  "technical_specs": [
    "8K Ultra HD",
    "RAW photograph",
    "Uncompressed",
    "Hyper-realistic",
    "Sharp focus edge-to-edge",
    "Deep depth of field",
    "No bokeh",
    "Highly detailed textures"
  ],
  "negative_prompt": [
    "blur",
    "bokeh",
    "out of focus background",
    "haze",
    "soft focus",
    "airbrushed skin",
    "cartoon",
    "3d render",
    "illustration",
    "distorted fingers",
    "low resolution",
    "grainy"
  ]
}
```

## Cinematic Indoor Portrait Prompt for Gemini Nano Banana Pro

> Sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Cinematic indoor portrait of a young woman with voluminous natural curly hair styled half-up, wearing a black knit top, black scarf, and distressed leather jacket. Calm, introspective expression looking off to the side. Warm-neutral, soft diffused elevator lighting with gentle shadows and subtle highlights on skin, curls, and jacket. Metallic brushed elevator background with smooth gradient blur. Realistic skin texture, detailed curls, shallow-to-medium depth of field, muted warm palette, soft cinematic realism.
```

## High-Contrast Black and White Portrait Prompt

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
A hyper-realistic, 8k black and white portrait, captured with a shallow depth of field using an 85mm lens. The composition is an extreme close-up, portrait orientation, focusing on the upper body of a person with uploaded face as reference. The subject's head is tilted slightly to the right, looking directly at the viewer with an intense, thoughtful gaze. Their left hand is raised, fingers gently curled, resting on their forehead, partially obscuring the left eye and brow. The subject has dark, textured hair swept back from the forehead and well-groomed short stubble. They are wearing a light-colored, possibly denim or chambray, collared shirt, unbuttoned at the top, with a rolled-up sleeve visible on the right side of the frame, revealing highly detailed fabric texture and buttons. Dramatic cinematic lighting from the upper left creates strong highlights on the forehead, nose, and cheekbone, emphasizing facial contours, with subtle rim lighting on the hair and ear. The background is a soft, blown-out bright white on the upper left, transitioning to a deep, dark, out-of-focus area on the right, creating high contrast and isolating the subject. The image features highly detailed skin texture, individual hair strands, and fabric wrinkles, rendered with a professional, editorial quality.
```

## 1970s Aesthetic Fashion Portrait with Coffee Cup

> Fotogerçekçi, sinematik moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Aesthetic 1970s-inspired fashion portrait of a stylish young woman sitting on outdoor cafe steps, holding a premium ornate {argument name="coffee cup color" default="green"} coffee cup with gold rim detailing, gazing softly at the camera. Her hair is styled in soft loose strands framing her face with vintage makeup, matte red lips, and subtle eyeliner. She is wearing a cozy forest {argument name="sweater color" default="green"} premium knit sweater paired with a long flowing black tutu skirt. A warm vintage plaid scarf in earthy brown, burnt orange, and muted red tones is wrapped loosely around her neck. A premium dark green leather crossbody bag with a gold filigree clasp and chain strap is placed beside her. Autumn street café setting with scattered fallen leaves and warm amber café lights glowing behind glass windows. 1970s film tone, warm grainy texture, muted earthy color palette, cinematic atmosphere, shallow depth of field, soft natural lighting, analog film look, fashion editorial photography, ultra-realistic, high detail, 85mm lens, f/1.8, vintage aesthetic, dreamy mood.
```

## 2x2 Collage of Woman with Golden Retriever Puppy

> Kolaj üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_metadata": {
    "type": "2x2 Collage",
    "style": "Casual, Lifestyle, Social Media",
    "setting": "Modern apartment interior with white walls and bright lighting"
  },
  "subject": {
    "description": "Young woman with long blonde hair and light fair skin",
    "outfit": {
      "top": "Black ribbed scoop-neck tank top",
      "bottom": "Black leggings/pants",
      "accessories": "Tortoiseshell sunglasses worn on top of head"
    }
  },
  "companion": {
    "species": "Dog",
    "breed": "{argument name="dog breed" default="Golden Retriever"}",
    "age": "Puppy",
    "color": "Golden/Cream"
  },
  "panels": [
    {
      "position": "top_left",
      "description": "Close-up portrait holding the puppy chest-high, looking at camera."
    },
    {
      "position": "top_right",
      "description": "Sitting down, holding the puppy in lap and kissing its head."
    },
    {
      "position": "bottom_left",
      "description": "Standing profile view, lifting the puppy up playfully."
    },
    {
      "position": "bottom_right",
      "description": "Crouched or kneeling, hugging the puppy close to the chest."
    }
  ]
}
```

## Candid Kitchen Portrait with Refrigerator Light

> Fotogerçekçi, minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_type": "photorealistic_portrait",
  "subject_details": {
    "demographics": "Young female, early 20s, slender and fit physique.",
    "skin": {
      "tone": "Warm tan with olive undertones, sun-kissed.",
      "texture": "Smooth, high fidelity skin texture, realistic shading.",
      "special_markers": "Small, minimal tattoo on the back of the left upper arm (tricep area)."
    },
    "hair": {
      "color": "Dirty blonde to light brown roots fading into honey blonde highlights (balayage/ombre style).",
      "style": "Long, loose beach waves extending down the back to waist level.",
      "parting": "Middle part."
    },
    "facial_features": {
      "shape": "Oval face shape with a soft jawline.",
      "eyes": "Large, almond-shaped, brown/hazel color, looking directly at the viewer over the left shoulder.",
      "eyebrows": "Natural shape, well-groomed, slightly arched.",
      "nose": "Straight bridge, petite button nose.",
      "lips": "Natural pink shade, slightly plump, closed in a neutral, relaxed expression.",
      "cheeks": "Subtle contouring, natural flush.",
      "expression": "Neutral, alluring, calm, direct eye contact."
    }
  },
  "attire": {
    "top": "White, tight-fitting cropped camisole/tank top with thin spaghetti straps, ribbed texture.",
    "bottom": "Black tight-fitting boy-short style underwear or lounge shorts.",
    "accessories": "Thin silver bracelet on the right wrist.",
    "footwear": "White knee-high socks (visible only at the very bottom frame)."
  },
  "pose_and_action": {
    "stance": "Standing facing away from the camera, body angled slightly towards the right.",
    "head_position": "Turned back over the left shoulder to face the camera.",
    "hands": "Right hand holding the refrigerator door edge; Left hand reaching inside the fridge.",
    "framing": "Medium-long shot (from knees up)."
  },
  "environment": {
    "setting": "Modern home kitchen.",
    "key_object": "Large, modern stainless steel refrigerator with the door wide open.",
    "background_details": "Interior of fridge illuminated with LED light, stocked with various jars, bottles, and condiments on glass shelves and door racks. Background behind the fridge is a blurred kitchen counter.",
    "lighting": "Cool white LED lighting coming from inside the refrigerator illuminating the subject's front; softer ambient warm lighting from the room illuminating her back and hair.",
    "shadows": "Soft shadows cast on her back due to the fridge light source."
  },
  "technical_specs": {
    "style": "Candid lifestyle photography, influencer style.",
    "camera_angle": "Eye-level.",
    "focus": "Sharp focus on the subject's face and eyes, slight bokeh/blur on the background elements inside the fridge.",
    "aspect_ratio": "3:4 (Vertical Portrait).",
    "color_grading": "Natural, slightly warm tones, high contrast."
  }
}
```

## Ultra-Photorealistic Flash Photography Prompt for a Dynamic Female Pose on a Grand Piano

> Fotogerçekçi, retro kadın figürlü görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "meta": {
    "aspect_ratio": "4:5",
    "quality": "ultra-photorealistic",
    "resolution": "8k",
    "camera": "Professional DSLR with direct flash",
    "lens": "35mm",
    "style": "celebrity candid lifestyle, flash photography, high-end interior aesthetic, raw and unpolished realism"
  },

  "scene": {
    "location": "Luxury mansion living room",
    "environment": [
      "glossy wooden grand piano surface",
      "vintage floor lamp with fringed shade (left)",
      "heavy patterned gold/brown curtains (right)",
      "tall indoor ficus plant in background",
      "high ceilings with wooden beams"
    ],
    "time": "night",
    "atmosphere": "spontaneous party moment, playful glamour, exclusive after-party vibe"
  },

  "lighting": {
    "type": "Direct on-camera flash",
    "key_light": "hard flash illuminating subject directly",
    "shadows": "sharp, hard drop shadows visible on the curtains behind the leg",
    "reflections": "intense specular highlights on the sequin dress",
    "contrast": "high contrast typical of flash photography",
    "effect": "vibrant colors, shiny skin texture, darkened background focus"
  },

  "camera_perspective": {
    "pov": "eye-level, straight on",
    "framing": "full body, slightly cropped at the top",
    "focus": "sharp focus on subject, slight depth of field falloff in deep background",
    "composition": "dynamic diagonal line created by the extended leg"
  },

  "subject": {
    "gender": "female",
    "age": "mid 20s",
    "ethnicity": "Mediterranean / White",
    "body": {
      "type": "fit and toned",
      "legs": "very long, muscular definition visible in thigh",
      "skin": "tan, naturally glowing, realistic texture with flash reflection (not matte)",
      "posture": "playful and dynamic"
    },

    "hair": {
      "color": "dark brunette",
      "style": "sleek high ponytail/bun, pulled back tight",
      "texture": "glossy",
      "details": "clean hairline, no flyaways"
    },

    "face": {
      "expression": "{argument name="facial expression" default="playful pout, blowing a kiss or whistling, confident gaze to side"}",
      "brows": "thick, dark, well-groomed",
      "makeup": "glamorous evening makeup, contouring, nude lip",
      "skin_details": "realistic pores visible under flash, subtle shine on forehead and cheeks"
    },

    "pose": {
      "position": "sitting on top of a grand piano",
      "support": "leaning back on right hand",
      "legs": "left leg bent at knee, right leg kicked high up in the air (can-can style)",
      "energy": "energetic, fun, flexible"
    },

    "outfit": {
      "main_piece": {
        "type": "micro mini dress",
        "material": "large circular sequins (paillettes)",
        "color": "{argument name="dress color" default="metallic mix (gold, silver, bronze reflections)"}",
        "fit": "loose fit but short",
        "details": "sequins reflecting the flash brightly, creating a shimmering armor effect"
      },
      "shoes": {
 "
```

## Ultra Photorealistic Editorial Portrait Prompt: Venetian Masquerade

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_configuration": {
    "type": "Ultra Photorealistic Editorial Portrait",
    "aspect_ratio": "3:4",
    "style_model": "Raw Flash Photography"
  },
  "prompt_structure": {
    "subject_description": {
      "identity": "{argument name="subject identity" default="Exceptionally beautiful young woman, early 20s, magnetic screen presence, effortless confidence."}",
      "hair": "Long, thick dark brown hair with soft volume, slightly tousled, framing the face and falling forward over both shoulders.",
      "face": "Striking symmetrical face, large expressive eyes with intense eye contact, relaxed brows, soft glossy lips slightly parted, natural confident smile.",
      "pose": "Standing very close to the camera with a subtle forward lean from the waist. Shoulders gently rolled back and chest naturally lifted. Chin slightly lowered while eyes look straight into the lens for strong intimacy. Right hand raised near cheek level, clearly holding an ornate Venetian masquerade mask angled outward and fully visible. Left hand resting at the hip to accentuate curves."
    },
    "attire_and_accessories": {
      "outfit": "Silver sequin dress with thin straps and a deep, elegant neckline that naturally frames cleavage without exaggeration. Fabric catches flash light with intense sparkle.",
      "accessories": [
        "{argument name="mask type" default="Ornate silver-and-black Venetian masquerade mask with detailed filigree, held in the right hand."}",
        "Minimal diamond necklace sitting just above the neckline."
      ]
    },
    "environment_and_atmosphere": {
      "setting": "Luxury rooftop or balcony at night.",
      "background": "Very dark, softly blurred city lights with no distractions.",
      "lighting": "Direct flash placed slightly above eye level, sculpting the eyes, cheekbones, collarbones, neckline, and mask with crisp highlights and clean shadows."
    },
    "technical_specifications": {
      "image_quality": "8K UHD, ultra-photorealistic, raw fashion photography.",
      "camera_style": "35mm editorial lens, paparazzi flash aesthetic, cinematic realism.",
      "focus": "Tack-sharp focus on eyes and mask, shallow depth of field.",
      "texture": "Natural skin texture with realistic pores, high-detail sequin reflections, sharply defined mask details, natural hair strands."
    }
  }
}
```

## Pixar-Style 3D Character Portrait with Fennec Fox

> Sinematik, minimal 3B sahne üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
1. A cute 3D Pixar-style character portrait of a little girl with big expressive eyes and round glasses, soft smooth skin, and slightly rosy cheeks. She has dark hair styled into two messy space buns tied with {argument name="hair accessory color" default="red"} scrunchies. She is wearing a cozy {argument name="sweater color" default="red"} knitted sweater with white winter patterns and blue denim overalls with small fabric details and light wear. Her arms are crossed casually. A small adorable {argument name="animal" default="fennec fox"} with huge ears and sleepy eyes is resting on her shoulder, leaning against her neck affectionately.

2. A cute 3D Pixar-style character portrait of a young girl with big round glasses and twin messy hair buns tied with red bands, wearing a red knit sweater under light blue denim overalls with small patches and worn details. She is standing with her arms crossed, smiling gently. A tiny sleepy fennec fox is resting on her shoulder. The background is a clean solid coral-red color. Soft studio lighting, shallow depth of field, ultra-detailed, high quality render, smooth skin, warm color palette, cozy and wholesome mood, centered composition, 4k, cinematic lighting.
```

## Birthday Celebration Portrait with Cupcake and Champagne

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_structure": {
    "subject": {
      "type": "Young woman",
      "appearance": "Beautiful, radiant smile, soft facial features, natural skin texture with visible pores, rosy cheeks",
      "hair": "Dark brunette, styled in a loose, elegant messy bun, wispy tendrils and strands framing the face",
      "eyes": "Warm hazel brown eyes, looking directly at the camera with a happy expression"
    },
    "attire_and_accessories": {
      "clothing": "Black off-the-shoulder dress with ruffled/pleated texture, elegant evening wear",
      "jewelry": "Chunky gold hoop earrings, delicate thin gold necklace with a small pendant, simple ring on finger"
    },
    "props_and_action": {
      "right_hand": "Holding a chocolate cupcake with white swirl frosting, chocolate sprinkles, and a single lit candle with a small flame",
      "left_hand": "Holding a crystal champagne flute filled with sparkling bubbly liquid",
      "pose": "Portrait shot, holding items up near chest level, facing forward"
    },
    "environment": {
      "background": "Blurred bokeh background, cityscape through a window or soft indoor evening lights",
      "lighting": "Soft diffused natural lighting, warm ambient glow, cinematic lighting, catchlights in eyes"
    },
    "technical_specs": {
      "style": "Ultra-realistic, photorealistic, 8k resolution, raw photography",
      "camera": "Shot on 85mm lens, f/1.8 aperture for shallow depth of field",
      "quality": "High definition, sharp focus on face, highly detailed fabric and frosting textures"
    }
  }
}
```

## Ultra-Realistic Glamour Polaroid Prompt

> Fotogerçekçi, sinematik fotoğraf üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Create candid ultra-realistic cinematic glamour image 100% copy face ,identical to the attached image. A young woman high-quality Fuji Instax polaroid photo . She is wearing a black-and-white oversized flannel plaid shirt with a faint silver star or “sparkle” pattern. She has dark hair styled in a loose, casual updo with soft strands framing her face. She is making a “half-heart” hand gesture (curving her thumb and index finger) towards the camera. Her expression is a soft, charming “smize” with a slight pout. The lighting is slightly overexposed with a cool-toned flash, typical of vintage film. The background is a minimalist, dimly lit interior. There is a black marker signature at the bottom white border of the polaroid.

High-resolution, realistic photograph. Clear focus on the subject. Camera: Shot on a high-end mirrorless camera (e.g., {argument name="camera model" default="Sony A7R V"} or Canon R5) with a fast 85mm lens (e.g., f/1.8 or f/1.2), sharp focus on model. Soft, dramatic high-key lighting, beautiful skin texture, elegant, shallow depth of field. Realistic high detail HD DSLR shot and glamour shot.
```

## Ultra Photorealistic Portrait of a Young Woman Lying Down

> Fotogerçekçi portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_type": "Ultra Photorealistic Portrait",
  "subject": {
    "description": "Young woman with a soft, alluring expression",
    "hair": "Long, wavy, {argument name="hair color" default="platinum silver or ash blonde"} hair, styled with a large rectangular pearl hair clip on the side",
    "skin": "Fair complexion with visible natural texture and light freckles",
    "eyes": "Gazing directly at the camera, soft and dreamy"
  },
  "apparel": {
    "outfit": "{argument name="outfit color" default="Pale peach or soft pink"} sundress with subtle vertical stripes",
    "details": "Sweetheart neckline, thick straps, textured linen or cotton fabric, fitted bodice"
  },
  "pose": {
    "position": "Lying supine on a bed",
    "arms": "Right arm bent upwards with hand resting near the head/hair, framing the face; left arm resting gently on the bed",
    "angle": "Overhead or slightly high-angle shot looking down at the subject"
  },
  "environment": {
    "setting": "Bright, airy bedroom interior",
    "foreground": "Bed with a beige and white gingham (checkered) duvet or sheet",
    "background": "Blurred white French windows or balcony doors allowing natural light to enter"
  },
  "lighting": {
    "type": "Natural window light (Golden Hour or bright morning)",
    "effects": "Dappled sunlight creating soft, geometric shadow patterns across the bed and the subject's body, high contrast between light and shadow"
  },
  "camera_settings": {
    "style": "Analog film photography aesthetic",
    "lens": "50mm or 85mm portrait lens",
    "aperture": "f/1.8 to f/2.8 (Shallow depth of field with creamy bokeh in the background)",
    "focus": "Sharp focus on the face and eyes",
    "film_stock": "Kodak Portra 400 vibe"
  },
  "mood": [
    "Intimate",
    "Dreamy",
    "Soft",
    "Relaxed",
    "Sensual",
    "Cottagecore aesthetic"
  ],
  "technical_details": [
    "Ultra Photorealistic",
    "8k resolution",
    "Highly detailed skin texture",
    "Realistic fabric folds",
    "Soft film grain",
    "Volumetric lighting"
  ]
}
```

## Cinematic fashion portrait in a luxury car interior

> Sinematik, lüks moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "render_goal": "Narrative cinematic fashion portrait",
  "subject": {
    "pose": "{argument name="pose" default="female seated in the back seat, relaxed posture"}",
    "expression": "{argument name="expression" default="quiet confident smile"}"
  },
  "wardrobe": "{argument name="wardrobe" default="structured silk gown in deep olive"}",
  "environment": {
    "location": "luxury car interior",
    "props": "window light, city blur outside"
  }
}
```

## 2x2 Grid Composition for Consistent Images

> Görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Create a 2×2 grid composition containing 4 vertical images (aspect ratio 3:4)
Each image should feature a different pose and angle, while maintaining consistent appearance, outfit, lighting, and style across all images
```

## Cinematic Street Portrait of a Young Woman Listening to Music

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "model": "Nano Banana Pro",
  "scene": "Urban street corner at dusk beside a brick wall covered in graffiti",
  "subject": {
    "type": "Young woman",
    "pose": "Sitting on a skateboard with knees bent, back resting against a brick wall",
    "expression": "Calm, introspective, slightly distant",
    "gaze": "Eyes gently closed or lowered, absorbed in music",
    "emotion": "Stillness, reflection, quiet detachment"
  },
  "appearance": {
    "hair": {
      "color": "{argument name="hair color" default="Silver-blonde"}",
      "style": "Loose, slightly tousled"
    },
    "accessories": "Over-ear black headphones",
    "skin": "Natural tone with soft evening light"
  },
  "attire": {
    "top": "Oversized plaid flannel shirt",
    "bottoms": "Loose cargo pants",
    "footwear": "Worn white sneakers",
    "style_note": "Relaxed streetwear, functional and unstyled"
  },
  "environment": {
    "location": "City alley or side street",
    "background": "Brick wall with faded graffiti art",
    "props": [
      "Skateboard leaning against the wall",
      "Street lamp mounted above"
    ],
    "atmosphere": "Urban, quiet, end-of-day calm"
  },
  "lighting": {
    "primary": "Warm street lamp light",
    "secondary": "Soft natural twilight",
    "effect": "Golden highlights on brick texture, gentle shadows"
  },
  "camera": {
    "angle": "Low-angle three-quarter view",
    "lens": "35mm cinematic lens",
    "depth_of_field": "Moderate, subject in focus with softly blurred background",
    "framing": "Vertical composition emphasizing street depth and wall lines"
  },
  "color_palette": {
    "dominant": ["warm brick red", "muted olive", "soft amber"],
    "accents": ["cool gray", "faded graffiti tones"]
  },
  "mood": "Urban, introspective, grounded",
  "style": {
    "aesthetic": "Cinematic street photography",
    "realism": "Photorealistic",
    "texture": "Rough brick, worn asphalt, fabric folds",
    "post_processing": "Warm highlights with slightly muted saturation"
  },
  "details": {
    "ground": "Rough asphalt with small debris",
    "board": "Scuffed skateboard deck showing use",
    "motion": "Still frame, no action or blur"
  },
  "themes": [
    "Urban solitude",
    "Music as escape",
    "Youth and pause",
    "Belonging without noise"
  ],
  "quality": "Ultra-detailed, high dynamic range, professional cinematic street portrait"
}
```

## Hyper-realistic image generation prompt for a woman on a jet ski with strict anatomical fidelity requirements

> Fotogerçekçi kadın figürlü görsel üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
"subject": {
"description": "Young woman with tan, sun-kissed skin and wet, slicked-back dark blonde hair reaching mid-back. She is wearing a ribbed royal blue two-piece bikini. The top is a bralette style with thin spaghetti straps, and the bottoms are high-cut, cheeky coverage, pulled up high on the hips. She wears small, thick gold hoop earrings. Water droplets are visible on her skin and the jet ski seat.",
"anatomical_fidelity": "Preserve exact body proportions from the reference. Bust volume (visible side profile) and gluteal volume must visually match the reference image exactly. Do not reduce or normalize the curvature of the hips or the projection of the glutes. Soft tissue must behave naturally with gravity; heavy, natural texture on skin. Maintain the natural crease where the thigh meets the glute. Do not slim the waist or thighs artificially.",
"hair": "Wet, textured, slicked back, dark blonde roots transitioning to lighter ends, resting on the upper back.",
"skin": "Tan, golden undertone, realistic skin texture with visible pores, wet sheen from water, natural shadows on the back."
},
"pose": {
"type": "Seated straddle with torso twist",
"details": "Subject is sitting on a grey and silver personal watercraft (jet ski), facing away from the camera but twisting her torso sharply to the left to look back over her left shoulder directly at the viewer. Her back is arched, accentuating the curve of the spine and hips. Arms are extended forward to hold the jet ski handlebars. Legs are straddling the seat, knees bent.",
"head_position": "Turned left, looking over shoulder, face 3/4 view.",
"gaze": "Direct eye contact with the camera, calm and confident expression."
},
"environment": {
"setting": "Ocean or bay area on a clear day.",
"foreground": "The rear and seat of a grey and silver personal watercraft (jet ski) with black textured grip mats and handle details.",
"background": "Calm, deep blue water with gentle ripples extending to the horizon. In the distance, a coastline with a row of tall palm trees and a stone breakwater/jetty structure.",
"sky": "Clear, gradient blue sky, lighter near the horizon."
},
"camera": {
"perspective": "Medium shot, slightly low angle to eye-level relative to the seated subject. Captures from the hips up to the top of the head, including the jet ski seat.",
"focal_length": "35mm to 50mm equivalent, strictly preserving the depth and perspective of the reference.",
"depth_of_field": "Subject in sharp focus, background slightly softer but distinct.",
"framing": "Centered horizontally, subject fills the frame vertically."
},
"lighting": {
"type": "Natural golden hour sunlight.",
"direction": "Light source coming from the left/front (west), illuminating the face and the left side of the body.",
"quality": "Warm, direct, hard sunlight creating distinct shadows on the right side of the back and the right arm. Spe
```

## Anime Character Style Transfer to Bikini and Stockings

> Minimal karakter görseli üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Female anime characters in same position wearing a bikini and stocking with minimalist details. Based on the reference image but in bikini style. only change clothes.
```

## Happy Couple Snowy Mountain Selfie Prompt

> Fotogerçekçi, lüks manzara üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A happy young couple taking a close-up selfie while hiking in a snowy mountain landscape. Woman with long, dark wavy hair, a seductive smile showcasing perfect white teeth, subtle makeup enhancing her features, wearing a luxurious {argument name="woman jacket color" default="rose gold"} puffer jacket, a cashmere cream-colored turtleneck sweater, and a stylish dark brown faux fur headband. Man with neatly styled dark hair, a well-groomed beard, and a confident expression, sporting a designer dark grey waxed canvas baseball cap, a high-end black ski jacket, and dark grey technical backpack straps visible. Candid selfie, faces close together, exuding warmth and a playful vibe. Setting: A breathtaking mountain vista with snow-covered peaks and scattered evergreen trees. Bright daylight creating natural highlights and shadows, cool color temperature with a hint of warmth from the sun. High-resolution smartphone-style photography, close-up perspective, slightly upward angle emphasizing the majestic scenery. Color Palette: Forest Green, Matte Black, Creamy White, Earth Tones, Icy Blue. Sharp focus, realistic skin textures, and a clear depiction of the alpine environment.. A stylish handwritten signature {argument name="signature name" default="Willy"} is elegantly and small letters placed at the Bottom Right corner
```

## Ultra Photorealistic Selfie with Auburn Hair and Freckles

> Fotogerçekçi selfie fotoğrafı üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_type": "Ultra Photorealistic Portrait",
  "subject": {
    "demographics": "Young woman, roughly 20s",
    "hair": {
      "color": "{argument name="hair color" default="Vibrant auburn / ginger red"}",
      "texture": "Messy, voluminous natural curls and waves",
      "style": "Shoulder-length with wispy, face-framing curtain bangs",
      "detail": "Individual strands visible, frizz texture caught in light"
    },
    "face": {
      "skin": "Fair complexion, highly detailed texture with visible natural freckles scattered across nose and cheeks",
      "eyes": "Soft brown, gazing directly into lens",
      "lips": "Full, plump, glossy light pink lips",
      "expression": "Neutral, soft, slightly alluring, relaxed pout"
    }
  },
  "apparel": {
    "garment": "Long-sleeve fitted top",
    "color": "{argument name="top color" default="Pastel sage green / matcha green"}",
    "neckline": "Deep U-shape or scoop neckline",
    "material": "Smooth, stretch fabric (likely activewear or cotton blend)",
    "fit": "Tight, form-fitting"
  },
  "pose": {
    "angle": "Selfie perspective, slightly high angle looking down",
    "position": "Head tilted to the right, shoulder slightly raised",
    "framing": "Upper body / bust shot",
    "composition": "Intimate close-up, centered subject"
  },
  "lighting": {
    "source": "Natural diffused window light",
    "direction": "Front-facing",
    "quality": "Soft and flattering, creating gentle highlights on the forehead, nose, and lips",
    "shadows": "Minimal soft shadows under the jawline and hair"
  },
  "environment": {
    "background": "Plain, minimalist interior wall",
    "color": "Off-white / light grey",
    "context": "Indoors, simple bedroom or living space",
    "clutter": "None, clean background focus"
  },
  "mood_and_atmosphere": {
    "vibe": "Candid, effortless, intimate, natural beauty",
    "tone": "Warm, soft, authentic"
  },
  "technical_camera_details": {
    "style": "Raw photography, smartphone selfie aesthetic",
    "resolution": "8K, highly detailed",
    "lens": "24mm wide angle (simulating phone camera)",
    "aperture": "f/2.8 for slight depth of field blurring the background",
    "film_stock": "Kodak Portra 400 simulation for warm skin tones",
    "rendering": "Unreal Engine 5, Octane Render, ray tracing",
    "texture_quality": "Ultra-realistic skin pores, hair strands, and fabric weave"
  }
}
```

## Vertical Street Portrait of a Young Woman

> Portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
create a 4:5 vertical street portrait of a young woman with confident allure, lips slightly parted and a direct gaze. She stands in subtle contrapposto, left arm bent gripping a cardigan over her shoulder, right hand holding its edge, head tilted right. Outfit: {argument name="top color and text" default="purple ribbed top with “Babe” text"} with white lace trim, light-wash high-waist jeans, and an off-white sherpa cardigan. Scene: sunlit suburban street with {argument name="background elements" default="palm trees, lush foliage, and a brick wall"}, bright daylight from the upper right creating crisp highlights and natural shadows, modern lifestyle mood with realistic texture and color.
```

## Manga-style Sketch Prompt for Nano Banana Pro

> Minimal, elle çizilmiş çizgi roman karesi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Please create it in a loose and comforting drawing style, like a casual sketch drawn by a professional manga artist.
```

## Nostalgic Film Print Portrait on Wooden Table

> Minimal, retro portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{

"subject": {

"description": "A physical analog film photograph print resting flat on a textured wooden table surface, showing a portrait of a striking young woman",

"age": "young adult",

"expression": "enigmatic, direct gaze into the lens, faint almost-smile, confident",

"hair": {

"color": "jet black",

"style": "tousled, shoulder-length, slightly messy fringe framing the face, natural texture"

},

"face": {

"preserve_original": false,

"skin": "very pale, porcelain complexion with a distinct dusting of light natural freckles across the bridge of nose and cheeks",

"eyes": "piercing, clear ice-blue, striking contrast with dark hair",

"structure": "very prominent, sculpted cheekbones and defined jawline caught by the natural light"

},

"clothing": {

"top": {

"type": "vintage corduroy jacket",

"color": "worn faded emerald green",

"details": "textured fabric visible over a simple dark t-shirt"

}

}

},

"accessories": {

"headwear": "none",

"jewelry": "minimal, maybe a small silver sleeper hoop earring visible in one ear",

"prop": "none inside the photo content"

},

"photography": {

"style": "A physical print from a 35mm film camera (e.g., shot on Kodak Portra 400 film that has expired slightly)",

"texture": "The image is on textured, matte photographic paper with slightly worn, soft corners. Heavy, natural film grain is visible throughout. The colors are nostalgic, slightly desaturated with warm, earthy undertones and a subtle green/magenta film tint.",

"shot_type": "Medium close-up portrait",

"lighting": "Soft, natural window light coming from the side, creating gentle shadows that emphasize bone structure"

},

"background": {

"setting": "(Inside the photo): Blurred interior of a vintage cafe or bohemian apartment with warm wood and plants. (Outside the photo): The photo print itself is lying flat on a scratched wooden table surface, maybe next to a ceramic coffee cup, showing it's a real object.",

"atmosphere": "Nostalgic, authentic, tangible, melancholic beauty, raw",

"framing": "The photo print has a slightly off-white, textured border typical of old darkroom prints."

}

}
```

## Cinematic Portrait beside the Thames River in London

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "scene": "Photorealistic cinematic portrait beside the Thames River in London",
  "subject": {
    "identity": "girl identical to the reference image",
    "pose": "standing confidently, leaning casually on the stone railing",
    "expression": "calm, reflective, composed",
    "outfit": {
      "style": "elegant and refined dress, flowing but structured",
      "details": "subtle textures, tasteful tailoring, timeless silhouette",
      "footwear": "stylish yet comfortable shoes",
      "accessories": "minimal jewelry, elegant wristwatch, sunglasses"
    }
  },
  "environment": {
    "location": "Thames River, London",
    "background": [
      "{argument name="background landmark 1" default="Big Ben"}",
      "{argument name="background landmark 2" default="Palace of Westminster"}",
      "Westminster Bridge curving into frame"
    ],
    "weather": "overcast sky with soft diffused light",
    "atmosphere": "timeless, sophisticated, cinematic"
  },
  "composition": {
    "camera_focus": "subject sharp, background softly blurred",
    "angle": "slightly off-center, subject looking to her right",
    "palette": "warm muted browns, beiges, greys blending with London architecture",
    "mood": "modern elegance meets classic London charm"
  },
  "lighting": {
    "type": "soft natural daylight",
    "feel": "gentle, flattering, subtle highlights on face and dress"
  },
  "style": {
    "tone": "cinematic, realistic, gracefully composed",
    "vibe": "quiet luxury, confident but understated"
  }
}
```

## Photorealistic Watermelon Fruit Carving Prompt

> Fotogerçekçi, lüks karakter görseli üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
(masterpiece, best quality, photorealistic:1.3),
A whole watermelon carved in the center with [ {argument name="character description" default="brown hair, short twin tails, red eyes, slightly pointed teeth (giza teeth)"} ],

(oblique angle:1.4), (3/4 view:1.3), (side view:1.2),
Composition capturing the watermelon from an oblique front angle, stem not visible,

(Intricate Thai fruit carving style:1.4),
(sculpted eyes made of watermelon skin:1.6),
(eyes are expressed only by carving lines and negative space:1.5),
(no color in eyes, monochromatic eyes:1.5),
The eye area is expressed only by the remaining skin and the step difference of the white part,
Eye color is the natural color of the watermelon material itself, without color,

(deep carving exposing red flesh in the background patterns:1.5),
Gradation of deep-carved red flesh in the pattern areas,
Contrast of three colors: green skin, white mesocarp, and red flesh,
Elegant rose and geometric relief patterns surrounding the character's face, arabesque patterns and flower carvings,
Three-dimensional spiral patterns utilizing the contrast between the green skin and the white layer,
Artisan skill, texture of the carving knife,

Placed on a silver tray on a tablecloth,
Various fresh fruits such as strawberries, grapes, oranges, and berries are lavishly arranged around the watermelon,
Depth of field, bright natural light, vivid colors, close-up, high-resolution photo, 8k

Negative Prompt:
(stem:1.5),iris, pupil color, makeup, painted, skin tone, colored hair, illustration, drawing, 2d, smooth skin, plain watermelon skin, simple background, text, watermark, low quality
```

## Cinematic Vintage Indoor Portrait from Photo Reference

> Sinematik, retro portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
using my photo as the main reference, create a cinematic, moody indoor portrait. keep my exact facial features, hairstyle, skin tone, and outfit shape. place me sitting on a wooden stool in a vintage living-room with warm tungsten lighting. add soft shadows and a cozy, retro atmosphere. behind me, include wooden wall panels, old stereo speakers, vinyl records, and a low shelf with ceramic vases. maintain a shallow depth of field with soft blur in the background.

keep the colors warm—browns, ambers, and orange highlights. the style should be cinematic, soft, and film-like, with natural skin texture, realistic lighting, and a quiet, contemplative mood. full-body shot, slightly low angle, 35mm lens look
```

## Hyper-realistic 8K image of a man and a black panther in a snowy forest

> Fotogerçekçi, sinematik manzara üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
A hyper-realistic 8k medium shot, captured with a standard lens (e.g., 85mm) at a slightly low angle, frames a man seated in deep snow within a snowy forest. The man, with uploaded face as reference, wears a highly detailed {argument name="jacket color and type" default="black puffer jacket"} and black pants, looking calmly towards the left side of the frame. Directly behind him, a majestic {argument name="animal type" default="black panther"} stands, its large front paws gently resting on his shoulders, creating a surreal yet intimate spatial relationship. The panther's head is positioned just above and slightly to the right of the man's head, its piercing {argument name="animal eye color" default="yellow eyes"} looking forward. The scene is bathed in soft, natural daylight, typical of an overcast winter day, providing cinematic lighting with subtle shadows and highlighting the highly detailed texture of the panther's sleek fur and the man's quilted jacket. Volumetric lighting is evident through the abundant falling snow, which dots the subjects and the environment. The background features a softly blurred snowy forest, emphasizing the central figures and their unique interaction.
```

## Celebrity Portrait Generation Prompt for Sydney Sweeney

> Retro portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_data": {
    "subject": {
      "name": "{argument name="subject name" default="Sydney Sweeney"}",
      "appearance": "young woman with shoulder-length wavy blonde bob hairstyle, blue eyes, light makeup",
      "expression": "calm, neutral expression with a slight smile, looking directly at the camera"
    },
    "attire": {
      "style": "retro-inspired athletic chic",
      "top": "fitted red tank-style crop top with white piping trim around the neckline and armholes",
      "bottom": "matching red high-waisted dolphin shorts with white piping trim on the hems",
      "jewelry": "delicate diamond tennis necklace, silver rings on fingers, small stud earrings"
    },
    "pose": {
      "stance": "standing facing forward",
      "hands": "hands loosely clasped together in front of the waist"
    },
    "environment": {
      "setting": "{argument name="setting" default="red carpet event / media step-and-repeat"}",
      "background": "black backdrop featuring repeated white sponsor logos",
      "visible_text": ["glaad", "HYUNDAI"]
    },
    "technical_specs": {
      "medium": "photography",
      "style": "celebrity portrait, high-resolution red carpet photo",
      "lighting": "professional flash photography, even illumination on face, slight shadows on background",
      "framing": "medium shot, capturing from mid-thigh up"
    }
  }
}
```

## Hyper-Realistic Cinematic Night Rain Portrait JSON Prompt

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "type": "image_generation_prompt",
  "aspect_ratio": "9:16",
  "style": "hyper-realistic cinematic night portrait",
  "identity_preservation": {
    "use_reference_image": true,
    "strict_identity_lock": true,
    "alter_face": false,
    "alter_hair": false,
    "notes": "Preserve 100% of the subject’s face, facial structure, proportions, skin texture, and hairstyle exactly as in the reference image."
  },
  "subject": {
    "gender": "female",
    "pose": {
      "position": "standing outdoors in the rain at night",
      "head": "tilted slightly upward",
      "gaze": "looking upward, feeling the rain"
    },
    "expression": "intense, emotional, contemplative",
    "appearance": {
      "hair": {
        "state": "wet and tousled",
        "notes": "Hair must remain identical to the reference image, only affected naturally by rain"
      },
      "skin": {
        "details": [
          "raindrops glistening on the face",
          "natural skin texture",
          "no smoothing or beautification"
        ]
      }
    },
    "wardrobe": {
      "top": "soaked white button-up shirt clinging naturally to the body",
      "accessories": [
        "luxury wristwatch on the wrist"
      ]
    }
  },
  "environment": {
    "setting": "outdoor urban environment at night",
    "weather": "heavy rain",
    "atmosphere": "moody, dramatic, cinematic"
  },
  "lighting": {
    "style": "dramatic low-key lighting",
    "features": [
      "deep shadows",
      "strong highlights on water droplets",
      "cinematic contrast"
    ]
  },
  "visual_effects": {
    "rain": "water droplets frozen in motion",
    "motion": "subtle rain streaks visible",
    "depth": "cinematic depth of field"
  },
  "camera": {
    "shot_type": "portrait",
    "angle": "eye-level to slightly low",
    "focus": "sharp focus on face and upper body",
    "look": "professional photography style"
  },
  "quality": {
    "resolution": "high resolution",
    "realism": "ultra-photorealistic",
    "detail_level": "extreme detail in skin, fabric, water, and lighting"
  },
  "constraints": [
    "Do not alter face or hair",
    "No artificial filters",
    "No cartoon or stylized effects",
    "No distorted anatomy",
    "No text or watermarks"
  ],
  "output_goal": "Create a hyper-realistic cinematic night portrait of a woman standing in the rain, preserving her exact facial identity and hairstyle, with dramatic lighting, visible rain droplets, and an intense emotional atmosphere."
}
```

## Vintage Polaroid Photo Collection Prompt

> Fotogerçekçi, retro fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt": {
    "subject": {
      "description": "A collection of five vintage Polaroid instant photographs featuring the same young {argument name="woman's name" default="Sadie pink"} woman, arranged casually on a textured surface.",
      "appearance": {
        "hair": "Wavy, highlighted brown hair.",
        "skin": "Tan, glowing skin.",
        "makeup": "Natural, dewy makeup with defined brows and neutral lip color.",
        "clothing": "Black tank top.",
        "accessories": "Gold pendant necklaces."
      },
      "poses": [
        {
          "photo": "Top left",
          "description": "Winking, sticking out tongue, making a peace sign."
        },
        {
          "photo": "Top right",
          "description": "Blowing a kiss."
        },
        {
          "photo": "Center",
          "description": "Looking off-camera, hand on cheek."
        },
        {
          "photo": "Bottom left",
          "description": "Making a kissy face, peace sign."
        },
        {
          "photo": "Bottom right",
          "description": "Laughing broadly, head tilted."
        }
      ]
    },
    "environment": {
      "surface": "Thick, cream-colored knit wool blanket with a textured stitch pattern.",
      "details": "Several red lipstick kiss marks imprinted directly onto the blanket fabric.",
      "arrangement": "The five Polaroid prints are scattered naturally, overlapping slightly."
    },
    "lighting": {
      "type": "Soft, overhead ambient light, likely natural daylight, illuminating the entire scene.",
      "photo_lighting": "Direct studio flash within the Polaroid photos, creating a bright, slightly overexposed look with soft shadows."
    },
    "mood": "Playful, casual, nostalgic, warm, and personal.",
    "camera_details": {
      "style": "Ultra Photorealistic overhead photograph.",
      "focus": "Sharp focus on the Polaroid prints and the textures of the blanket.",
      "perspective": "Top-down view.",
      "film_type": "Vintage Polaroid instant film with classic white borders and slight wear." Ratio 3.4
    }
  }
}
```

## Snowy Himeji Castle in Kyouka Suigetsu Style

> Görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Snowy Himeji Castle [Mirror Flower, Water Moon]
Well, this doesn't happen, so it's fake 😅💦
【Nano Banana Pro】
```

