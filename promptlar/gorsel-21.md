# Görsel — 21/38

`400 prompt`  ·  [← tüm kategoriler](../README.md#kategoriler)

---

## Candid Portrait in Sunlit Minimalist Apartment

> Minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A candid portrait of a captivating young woman, barefoot, relaxing in a sunlit, minimalist apartment living room. She is wearing a form-fitting ribbed knit bodysuit and comfortable lounge pants, posed gracefully on a plush rug. Her silhouette is emphasized by soft, golden hour window light. Aesthetic composition, natural elegance, looking confidently towards the camera. 9:16 aspect ratio. --ar 9:16
```

## Cinematic Romantic Editorial: Balcony Flower Exchange

> Fotogerçekçi, sinematik fotoğraf üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "generation_request": {
    "meta_data": {
      "tool": "NanoBanana Pro",
      "task_type": "photoreal_cinematic_romantic_editorial",
      "version": "v1.0_BALCONY_TO_BALCONY_FLOWERS_REACH_BLUE_SKY",
      "priority": "highest"
    },

    "references": {
      "reference_image_1": {
        "source": "UPLOAD_REFERENCE_IMAGE",
        "purpose": "COMPOSITION_AND_STORY_REFERENCE",
        "strict_lock": true,
        "match_reference_priority": "MAX",
        "preserve_symmetry_and_negative_space": true,
        "preserve_balcony_architecture": true,
        "preserve_subject_positions": true,
        "preserve_action_gesture": true,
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
      "concept": "A cinematic romantic editorial shot: two people on opposite balconies reach across an open sky gap, one offering a bouquet of soft pink flowers. Minimalist, poetic, and visually striking with strong symmetry and expansive negative space.",
      "mood": "tender, playful, sunlit, modern romance",
      "style_keywords": "minimal composition, architectural symmetry, airy blue sky, film still"
    },

    "scene": {
      "location": "Mediterranean-style apartment balconies facing each other",
      "architecture": {
        "balconies": "two symmetrical balconies left and right, pale warm-toned building facades, classic railings",
        "details": "subtle plants and shadows, clean lines"
      },
      "time": "late afternoon / golden hour",
      "weather": "clear sky, no clouds",
      "composition": {
        "framing": "square composition with huge negative space sky",
        "symmetry": "strong left-right symmetry",
        "subject_positions": "male on left balcony, female on right balcony, arms reaching toward center"
      }
    },

    "subjects": {
      "male": {
        "wardrobe": "{argument name="male shirt color" default="light blue"} button-up shirt, casual, sleeves slightly rolled",
        "pose": "leaning over balcony railing, arm extended offering bouquet",
        "prop": "bouquet of soft pink roses/peonies with green stems"
      },
      "female": {
        "wardrobe": "{argument name="female dress color" default="yellow"} satin or chiffon dress, elegant summer look",
        "pose": "leanin"
      }
    }
  }
```

## Industrial Streetwear Fashion Shoot on Shipping Container

> Minimal moda çekimi üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Use the same face from the reference image without changing facial features 

{
  "image_description": "A high-angle, low-perspective full-body portrait of a young western woman with blonde hair sitting on the edge of a red industrial shipping container.",
  "subject": {
    "person": "Young western woman, fit build, serious expression, looking away from the camera toward the horizon.",
    "hair_style": "long blonde",
    "clothing": {
      "jacket": "Light grey quilted puffer bomber jacket with a diamond pattern.",
      "undershirt": "Plain crisp white crew-neck t-shirt.",
      "pants": "Classic medium-wash blue denim jeans, straight fit.",
      "footwear": "Clean, bright white leather low-top sneakers."
    },
    "pose": "Sitting relaxed on the edge of a metal container, legs dangling, leaning slightly back on his right hand."
  },
  "setting": {
    "location": "Industrial shipping yard or port.",
    "background_elements": [
      "Stacked corrugated {argument name="container color" default="red"} metal shipping containers.",
      "A vertical red container behind the subject creates a strong leading line.",
      "Yellow stencil lettering visible on the container beneath the subject."
    ],
    "atmosphere": "Urban, gritty yet clean, modern streetwear aesthetic."
  },
  "composition_and_lighting": {
    "camera_angle": "Low angle looking up, creating a sense of scale and height.",
    "lighting": "Natural, diffused daylight; soft shadows; overcast sky providing even illumination.",
    "color_palette": [
      "Primary: Bold industrial red",
      "Secondary: Denim blue, light grey, and crisp white",
      "Background: Muted grey/white sky"
    ],
    "lens_effects": "Deep depth of field with sharp focus on the subject and the immediate container texture."
  },
  "technical_tags": "Street photography, architectural lines, hyper-realistic, 8k resolution, cinematic lighting, industrial fashion shoot."
}
```

## Hyper-Realistic Cinematic Food Action Shot of a Gourmet Burger Mid-Bite

> Fotogerçekçi, sinematik fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "content_goal": "viral food visual with extreme craving appeal",
  "image_type": "ultra-photorealistic food action photography",
  "visual_style": {
    "aesthetic": "cinematic food editorial, hyper-real",
    "vibe": "juicy, indulgent, irresistible",
    "realism": "high-end commercial food realism"
  },
  "composition": {
    "framing": "tight close-up or medium close-up",
    "camera_angle": "slightly low or front-facing",
    "subject_position": "centered hero bite moment",
    "perspective": "depth-rich with strong foreground focus"
  },
  "subject": {
    "description": "large gourmet {argument name="food item" default="burger"} captured mid-bite",
    "bite_action": "visible bite mark with compressed layers",
    "ingredients": "juicy beef patty, melted cheese, fresh lettuce, tomato, sauce drip",
    "details": "cheese stretch, sauce gloss, steam rising"
  },
  "texture_details": {
    "bun": "soft toasted bun with sesame seeds",
    "patty": "juicy with visible meat fibers",
    "cheese": "melted, glossy, stretching",
    "sauce": "thick, dripping naturally"
  },
  "human_element": {
    "hands": "realistic hands holding burger",
    "bite_mark": "natural teeth impression",
    "skin_detail": "natural skin texture, clean nails"
  },
  "lighting": {
    "type": "dramatic food lighting",
    "quality": "warm, directional, high-contrast",
    "direction": "side or top-side light emphasizing gloss",
    "highlight_focus": "cheese melt and sauce texture",
    "shadow_style": "deep but controlled shadows"
  },
  "color_palette": {
    "primary": ["golden brown", "cheese yellow", "deep red"],
    "accent": ["lettuce green"],
    "mood": "rich, bold, indulgent"
  },
  "environment": {
    "location": "burger joint, café, or studio food setup",
    "background": "dark, blurred background to isolate burger",
    "atmosphere": "warm, indulgent, street-food luxury"
  },
  "camera_details": {
    "camera_type": "professional DSLR / mirrorless simulation",
    "lens": "85mm or macro food lens",
    "focus": "tack-sharp on bite area",
    "depth_of_field": "shallow for dramatic bokeh",
    "resolution": "advertising-grade clarity"
  },
  "quality_control": {
    "food_realism": "hyper-real textures, no plastic look",
    "bite_accuracy": "natural compression of ingredients",
    "ai_artifacts": "none",
    "professional_finish": "commercial food photography quality"
  },
  "overall_mood": "mouth-watering, bold, indulgent",
    "intended_use": {
    "primary": "viral food post on X",
    "secondary": "restaurant branding, food editorial, ads"
  }
}
```

## Vintage-Inspired Reclining Portrait in Velvet and Fur

> Fotogerçekçi, retro portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "meta": {
    "aspect_ratio": "3:4",
    "quality": "ultra_photorealistic, raw, unedited photograph",
    "resolution": "8k",
    "camera": "Mirrorless camera with a portrait lens",
    "lens": "50mm f/1.2 portrait lens",
    "style": "Vintage-inspired portrait, soft indoor lighting, luxurious and melancholic atmosphere",
    "composition": "A medium shot of a woman reclining on a patterned carpet, looking directly at the camera with a serious, sultry expression."
  },
  "scene": {
    "location": "Indoor vintage room",
    "environment": [
      "Floral patterned carpet on the floor ({argument name="carpet colors" default="blue and brown flowers on a beige background"})",
      "White quilted armchair in the background",
      "Round table with a lace tablecloth in the background"
    ],
    "time": "Indeterminate time, indoor lighting",
    "atmosphere": "Luxurious, quiet, vintage, slightly melancholic"
  },
  "lighting": {
    "type": "Soft, warm ambient indoor light",
    "source": "Indeterminate interior light source",
    "effect": "Warm, soft illumination that highlights the textures of the velvet dress and fur stole, creating gentle shadows."
  },
  "subject": {
    "identity": "A young woman with long, wet-look platinum blonde hair.",
    "body": {
      "pose": "Reclining on her side on the carpet, propped up slightly. Her left arm is bent with her hand near her shoulder, her right arm rests on the fur stole. She is looking directly at the camera with a serious, intense gaze.",
      "physique": "Slim build, tan skin, light-colored eyes, full lips."
    },
    "outfit": {
      "clothing": "A {argument name="dress color" default="beige"} velvet spaghetti strap slip dress.",
      "accessories": "A large, fluffy cream-colored faux fur stole draped over her shoulders and arms."
    }
  },
  "realism_focus": {
    "textures": "Rich texture of the beige velvet dress, individual strands and fluffiness of the faux fur stole, wet texture of the blonde hair, weave of the floral carpet, lace texture on the table.",
    "imperfections": "Natural folds and drapes in the velvet fabric and fur, realistic skin texture with pores, slight shine on the wet hair."
  }
}
```

## Tropical Twilight Bikini Portrait with Baker Boy Cap

> Fotogerçekçi portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
"subject": {
"description": "Young woman with a fit, tanned physique standing outdoors.",
"anatomy": {
"body_type": "Fit, toned, hour-glass figure with defined abdominal muscles.",
"bust": "Visibly full, heavy, and volumetric bust; deep cleavage; natural gravity affecting shape; breast mass is prominent and projects forward; distinctly above average volume maintained without compression.",
"skin": "Tanned complexion, realistic skin texture with visible pores, slight sheen/oiliness indicating humidity or skin care, natural subsurface scattering."
},
"hair": "Dark brown hair, messy loose strands framing the face, majority tucked under a hat.",
"face": {
"features": "Plump glossy lips, defined eyebrows, soft jawline.",
"makeup": "Natural glam, highlighter on nose and cheeks, mauve-pink lip gloss."
},
"clothing": {
"headwear": "Beige baker boy cap (newsboy hat) with a rope trim detail.",
"top": "{argument name="bikini top color" default="Metallic shimmering light pink"} triangle bikini top, halter neck string tie.",
"bottom": "White high-cut bikini bottoms.",
"accessories": "Silver quilted crossbody bag with a chain strap hanging on the left shoulder, small silver hoop earrings."
}
},
"pose": {
"stance": "Standing upright, body angled slightly to the right, hips shifted.",
"arms": {
"right_arm": "Bent at elbow, hand touching the waistband of the bikini bottom, thumb hooked inside.",
"left_arm": "Relaxed by side, partially obscured by the handbag."
},
"head_orientation": "Facing forward, chin level, direct eye contact with the camera."
},
"environment": {
"location": "Outdoor street or parking area in a tropical setting.",
"background_elements": "Tall palm trees, lush green foliage, distant street signs, asphalt pavement.",
"time_of_day": "Dusk or twilight (Blue Hour), soft fading daylight."
},
"camera": {
"shot_type": "Medium shot, capturing from mid-thigh to just above the hat.",
"angle": "Eye-level, straight on.",
"focus": "Sharp focus on the subject, background slightly defocused (bokeh) but distinguishable.",
"perspective": "Neutral focal length, strictly avoiding wide-angle distortion."
},
"lighting": {
"type": "Soft ambient twilight mixed with a direct frontal fill light (likely soft flash).",
"qualities": "Even illumination on the face and torso, creating specular highlights on the metallic bikini top and shiny skin (shoulders, chest, forehead).",
"shadows": "Soft, diffuse shadows falling naturally behind the subject."
},
"mood_and_expression": {
"emotion": "Confident, sultry, relaxed.",
"atmosphere": "Tropical evening, calm, stylish."
},
"style_and_realism": {
"aesthetic": "High-fidelity photorealism, raw unprocessed photography style.",
"texture_quality": "High definition, preserving fabric weave of the hat and metallic grain of the bikini.",
"rendering": "Physically based rendering to match real-world light transport on skin and metallic surfaces."
},
"colors_and_tone": {
"palette": "Soft beige, metallic pink, crisp white, tropical gre"
}
```

## Hyper-Realistic Wet Skin Portrait (Macro Focus)

> Fotogerçekçi portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "request_metadata": {
    "version": "2.0",
    "priority_focus": "Hyper-realistic skin textures and identity fidelity",
    "aspect_ratio": "3:4"
  },
  "subject_configuration": {
    "identity": {
      "name": "the person I uploaded",
      "reference_mode": "strict_identity_matching",
      "source_reference": "uploaded_files",
      "preservation_weight": 1.0,
      "angle": "Extreme profile view"
    },
    "facial_attributes": {
      "eyes": {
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
      "color_palette": ["{argument name="color 1" default="Steel Blue"}", "{argument name="color 2" default="Soft Cyan"}", "Natural Skin Tones"],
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

## High-Fashion Studio Portrait with Depth and Gloves

> Fotogerçekçi, sinematik moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_type": "high-fashion studio portrait",
  "subject": {
    "gender": "female",
    "appearance": {
      "hair": "long {argument name="hair color" default="copper-red"} wavy hair",
      "skin": "pale flawless skin with natural texture",
      "makeup": "soft neutral makeup, natural lips"
    },
    "expression": "calm confident neutral",
    "pose": {
      "body_position": "leaning slightly forward toward the camera",
      "hand_action": "one gloved hand reaching toward the lens creating depth"
    }
  },
  "wardrobe": {
    "outfit": "black corset-style bodysuit",
    "tights": "sheer black tights",
    "gloves": "semi-transparent black gloves"
  },
  "camera": {
    "angle": "chest-level",
    "focus": {
      "face": "sharp and in focus",
      "foreground_hand": "slightly blurred"
    },
    "depth_of_field": "shallow",
    "style": "professional fashion photography"
  },
  "lighting": {
    "type": "soft directional studio lighting",
    "equipment": "softbox visible at frame edge",
    "effect": [
      "gentle highlights on skin",
      "subtle sculpting shadows"
    ]
  },
  "background": {
    "color": "light neutral",
    "style": "clean minimal studio"
  },
  "visual_style": {
    "aesthetic": [
      "editorial",
      "high-fashion",
      "modern",
      "cinematic"
    ],
    "detail_level": "ultra-realistic",
    "quality": "high resolution",
    "mood": "bold elegant confident"
  },
  "final_look": "Vogue-style editorial fashion portrait with strong depth and clean studio composition"
}
```

## Surreal Commercial Photography of Woman in Giant French Fry Carton

> Minimal, lüks fantastik sahne üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
"young western woman with long blonde hair sitting playfully inside a giant red french fry carton, surrounded by oversized golden-brown fries, some fries floating in the air, she is wearing a textured {argument name="sweater color" default="red"} sweater and beige trousers with yellow sneakers, cheerful expression, bright yellow studio background, surreal commercial photography style, high saturation, sharp focus, clean composition, 8k resolution, professional lighting",
  "negative_prompt": "low quality, blurry, distorted face, bad anatomy, extra limbs, dull colors, messy background, text, watermark, grainy, realistic size fries",
  "aspect_ratio": "3:4",
  "style": "surreal commercial photography",
  "lighting": "vibrant studio lighting with soft shadows",
  "camera": "eye-level medium shot, 50mm lens",
  "quality_tags": "masterpiece, ultra-detailed, high-end commercial aesthetic"
```

## Image-to-Image Fusion Prompt for Ana de Armas Identity and Attire Transfer

> Fotogerçekçi sahne üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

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
        "face": "{argument name="celebrity name" default="Ana de Armas"} (reference image 1)",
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
    "flat textures" Ratio 3.4 
  ]
}
```

## Asymmetric Five-Frame Editorial Spread: Seoul Streetwear/Tokyo Avant-Garde

> Fotogerçekçi, minimal moda çekimi üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "project_title": "TFANTASIE",
  "aesthetic_direction": {
    "primary_style": "Modern Seoul Street Culture",
    "secondary_influence": "Tokyo Avant-Garde",
    "visual_quality": "8K Ultra-Photorealistic",
    "color_science": "Film-grade, high contrast, neon-infused",
    "lighting_theme": "Japanese Minimalist / Dramatic Rim Lighting"
  },
  "subject_identity": {
    "anchor_reference": "uploaded_file_073708",
    "consistency_rules": [
      "identical facial structure",
      "consistent skin tone and eye color",
      "signature blonde hairstyle",
      "personal accessories/eyewear retention"
    ]
  },
  "layout_configuration": {
    "type": "Asymmetric Five-Vertical-Frame Spread",
    "frames": [
      {
        "position": "far_left",
        "shot_type": "Ultra-tight facial close-up",
        "detail_focus": "Neon reflections in iris, skin texture",
        "lighting": "Korean beauty style"
      },
      {
        "position": "left_mid",
        "shot_type": "Full-body walking",
        "fashion": "Monochrome Seoul streetwear, oversized silhouette",
        "movement": "Confident stride"
      },
      {
        "position": "center",
        "shot_type": "Dominant portrait",
        "expression": "Fierce yet calm",
        "lighting": "Clean shadows, editorial intensity"
      },
      {
        "position": "right_mid",
        "shot_type": "Relaxed full-body",
        "fashion": "Tokyo influence, layered jackets, experimental cuts",
        "pose": "Effortless attitude"
      },
      {
        "position": "far_right",
        "shot_type": "Side-profile extreme close-up",
        "lighting": "Strong rim light, glowing edges"
      }
    ]
  },
  "foreground_hero": {
    "action": "Siting casually on urban props ({argument name="urban props" default="concrete blocks/steel crates"})",
    "styling": {
      "outfit": "Elevated streetwear, tailored relaxed fit",
      "accessory": "Reflective lens sunglasses",
      "textures": "Premium fabric folds, techwear accents"
    }
  },
  "environment": {
    "location_blend": "Seoul Night Street / Tokyo Alley",
    "elements": [
      "Wet pavement reflections",
      "Abstract Japanese/Korean typography neon signs",
      "Urban textures (metal, glass, concrete)",
      "Cinematic bokeh/Shallow depth of field"
    ]
  },
  "typography": {
    "text": "{argument name="title text" default="TFANTASIE"}",
    "style": "Minimal modern, luxury editorial",
    "placement": "Subtle bottom center"
  }
}
```

## 3x3 Editorial Photo Collage Contact Sheet Portrait

> Fotogerçekçi, sinematik kolaj üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
[Layout & Format] 3x3 grid editorial photo collage, a contact sheet of 9 cinematic frames, consistent character identity, high-end magazine layout. [Subject Core] A single character wearing an oversized dark navy shirt and ivory trousers, barefoot, relaxed authenticity, raw skin texture, hyper-realistic facial features, loose messy hair. [Pose & Narrative Variations] The 9 frames include: extreme close-up of lips with blurred hand, tight crop on eyes looking into lens, black and white portrait resting chin on fist, over-shoulder shot with blurred plant foreground, frontal close-up with light streak across eyes, angled portrait with hair in face, detail shot of hands on jawline, half-body seated sideways on low stool, intense profile with a single tear. [Environment & Light] Set in a modern soft urban loft with textured concrete walls, warm ambient lighting, large diffused window light, soft shadow gradients, subtle indoor haze. [Optics & Texture] Photographed on {argument name="lens 1" default="35mm"}, {argument name="lens 2" default="50mm"}, and {argument name="lens 3" default="85mm"} lenses, mixed aperture f/1.8 to f/4.5, shallow depth of field, soft bokeh, fine film grain, muted cinematic color grading, soft contrast, warm highlights, storytelling photography, visual forensic detail. --ar 1:1
```

## Ultra-Photorealistic Cinematic Food Shot of a Plated Dessert

> Fotogerçekçi, sinematik yemek görseli üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "content_goal": "viral food visual with high craving appeal",
  "image_type": "ultra-photorealistic food photography",
  "visual_style": {
    "aesthetic": "editorial, luxury, cinematic food styling",
    "vibe": "indulgent, rich, irresistible",
    "realism": "high-end commercial food realism"
  },
  "composition": {
    "framing": "close-up to medium shot",
    "camera_angle": "45-degree angle or top-front angle",
    "subject_position": "centered hero dessert",
    "perspective": "depth-focused with foreground emphasis"
  },
  "subject": {
    "description": "premium plated dessert with rich textures",
    "type": "{argument name="dessert type" default="cake, pastry, cheesecake, or chocolate-based dessert"}",
    "details": "visible layers, glossy glaze, delicate toppings"
  },
  "texture_details": {
    "surface": "silky chocolate, creamy frosting, flaky pastry",
    "micro_details": "crumb texture, melting chocolate, sugar dusting"
  },
  "styling": {
    "plating": "minimal, elegant ceramic plate",
    "garnish": "{argument name="garnish" default="berries, gold leaf, mint, or powdered sugar"}",
    "props": "subtle cutlery or linen napkin"
  },
  "lighting": {
    "type": "soft directional food lighting",
    "quality": "warm, diffused, mouth-watering highlights",
    "direction": "side or top-side lighting to enhance texture",
    "shadow_style": "soft shadows for depth"
  },
  "color_palette": {
    "primary": ["chocolate brown", "cream", "warm caramel"],
    "accent": ["berry red", "mint green"],
    "mood": "luxurious, cozy, indulgent"
  },
  "environment": {
    "location": "modern café, studio table, or kitchen counter",
    "background": "soft blurred background (bokeh)",
    "atmosphere": "warm, inviting, premium"
  },
  "camera_details": {
    "camera_type": "professional DSLR or mirrorless simulation",
    "lens": "85mm or 100mm macro lens",
    "focus": "tack-sharp on dessert details",
    "depth_of_field": "shallow for creamy background blur",
    "resolution": "commercial-grade clarity"
  },
  "quality_control": {
    "food_realism": "hyper-real textures without plastic look",
    "color_accuracy": "true-to-life food colors",
    "ai_artifacts": "none",
    "professional_finish": "advertisement-quality output"
  },
  "overall_mood": "tempting, rich, luxurious",
  "intended_use": {
    "primary": "viral food post on X",
    "secondary": "food branding, café promotion, editorial use"
  }
}
```

## Y2K Denim-on-Denim Fashion Shot in Garden Setting

> Moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "subject": {
    "type": "Young woman",
    "appearance": "Fair skin tone, long wavy Brown hair with a center part, smiling expression",
    "face_detail": "Blue flower accessory tucked behind the left ear"
  },
  "fashion": {
    "aesthetic": "Y2K denim-on-denim, monochromatic blue",
    "top": "Blue denim corset-style crop top with front lace-up detailing, worn with a matching blue cropped hoodie shrug",
    "bottoms": "Light wash wide-leg jeans with heavy distressing and rips on the thighs and knees",
    "footwear": "White and grey chunky sneakers with star design",
    "accessories": "Dark blue denim shoulder bag with a large silver buckle and chain strap held in hands"
  },
  "environment": {
    "setting": "Outdoor garden entrance",
    "architecture": "Large black wooden archway gate with lattice sides",
    "text": "Gold '{argument name="brand name" default="RALPH LAUREN"}' lettering centered on the top of the arch",
    "flooring": "Red brick pathway arranged in a herringbone pattern",
    "landscape": "Lush green trees and manicured round topiary bushes on either side"
  },
  "photography": {
    "style": "Influencer lifestyle shot, fashion photography",
    "framing": "Full-body shot, centered composition, eye-level angle",
    "lighting": "Soft natural daylight, even illumination",
    "quality": "High resolution, sharp focus, realistic"
  }
}
```

## Photorealistic Female Athlete at Magazine Stand

> Fotogerçekçi, minimal kadın figürlü görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_type": "photorealistic image generation",
  "subject": {
    "gender": "female",
    "age": 18,
    "ethnicity_appearance": "light-skinned Caucasian appearance",
    "body_type": "slim, athletic, toned midsection",
    "pose": "standing upright, shoulders relaxed, arms naturally down with one hand slightly forward",
    "facial_expression": "neutral to mildly confident expression, relaxed lips, soft gaze directly at the camera"
  },

  "face_details": {
    "face_shape": "oval with softly defined jawline",
    "skin_tone": "light fair skin with warm-neutral undertones, smooth complexion, natural subtle glow",
    "skin_texture": "clear, even, realistic skin texture with minimal visible pores",
    "cheeks": {
      "shape": "slightly rounded cheekbones",
      "color": "soft natural pink flush, very subtle"
    },
    "nose": {
      "shape": "straight nose bridge",
      "size": "small to medium",
      "tip": "softly rounded tip, symmetrical"
    },
    "lips": {
      "shape": "full lips with defined cupid’s bow",
      "color": "natural muted rose-pink",
      "finish": "soft satin finish, no heavy gloss"
    },
    "eyes": {
      "color": "light hazel-green",
      "shape": "almond-shaped",
      "expression": "calm, focused, direct eye contact",
      "eyelashes": "natural length, lightly enhanced"
    },
    "eyebrows": {
      "shape": "naturally arched",
      "thickness": "medium",
      "color": "light brown"
    }
  },

  "hair": {
    "color": "dark blonde to light brown",
    "style": "center-parted with face-framing strands",
    "length": "medium, tied back into a low ponytail",
    "texture": "smooth with slight natural wave"
  },

  "clothing": {
    "top": {
      "type": "sports bra",
      "color": "bright red",
      "details": "white piping lines outlining the shape, snug athletic fit"
    },
    "bottom": {
      "type": "high-waisted leggings",
      "color": "bright red",
      "details": "white piping accents matching the top"
    },
    "outerwear": {
      "type": "jacket",
      "color": "red",
      "wearing_style": "slipped off shoulders, hanging loosely on arms"
    }
  },

  "accessories": {
    "bag": "small black shoulder bag strap visible on one shoulder",
    "jewelry": "no visible jewelry"
  },

  "background": {
    "setting": "outdoor magazine stand",
    "objects": [
      "wooden magazine shelves",
      "multiple rows of magazines",
      "visible magazine covers featuring music, lifestyle, fashion, and celebrity themes",
      "varied colors and typography on magazine covers"
    ],
    "depth_of_field": "moderate, background slightly soft but readable"
  },

  "lighting": {
    "type": "natural daylight",
    "direction": "even frontal lighting",
    "effect": "soft shadows, realistic skin tones, no harsh highlights"
  },

  "camera": {
    "shot_type": "medium-full shot",
    "angle": "eye-level",
    "focus": "sharp focus on subject"
  },

  "image_qualit
```

## Mixed Reality Street Portrait with Cartoon Twin

> Fotogerçekçi, minimal portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "output_resolution": "64K_DSLR_ultra_high_detail",
  "engine_style": ["Octane Render", "Unreal Engine 5"],
  "scene_type": "mixed_reality_street_portrait",
  "environment": {
    "location": "urban outdoor setting",
    "background": {
      "wall": "weathered concrete wall with subtle graffiti traces",
      "window": "large rectangular window above subject reflecting sky, trees, and soft interior lights"
    },
    "ground": "stone steps and sidewalk with chipped teal paint along edges",
    "lighting": {
      "type": "natural daylight",
      "quality": "soft, evenly diffused",
      "shadows": "realistic and grounded"
    }
  },
  "real_subject": {
    "identity": "same face as uploaded image",
    "gender": "male",
    "age_group": "young adult",
    "position": "seated on steps, slightly angled toward camera",
    "pose": {
      "legs": "one knee bent, one leg extended",
      "arms": "one forearm resting on knee, other relaxed by side"
    },
    "expression": "calm, confident, effortless cool",
    "gaze": "looking slightly upward, away from camera",
    "outfit": {
      "top": "oversized forest-green hoodie with minimal chest graphic",
      "bottom": "washed charcoal baggy denim jeans",
      "shoes": "white chunky sneakers with blue and black accents",
      "accessories": [
        "black beanie worn snug",
        "silver chain necklace",
        "simple wristwatch"
      ],
      "style_reference": "early-2000s streetwear with modern urban twist"
    }
  },
  "illustrated_counterpart": {
    "identity": "cartoon version of the same face",
    "style": {
      "art_type": "flat graphic illustration",
      "linework": "thick black outlines",
      "shading": "clean flat colors with minimal gradients",
      "inspiration": "hand-drawn street art and animated hip-hop characters"
    },
    "pose_matching": "mirrors real subject exactly in posture, scale, and alignment",
    "outfit_matching": "identical clothing, colors, and accessories as real subject",
    "interaction": {
      "visual_connection": "illustrated hand lightly overlaps or aligns with real subject’s arm",
      "effect": "playful illusion of cartoon and reality interacting"
    }
  },
  "visual_contrast": {
    "realism": ["fabric texture", "skin detail", "concrete grain", "natural shadows"],
    "illustration": ["smooth color blocks", "simplified facial features", "bold outlines"]
  },
  "camera_settings": {
    "lens": "50mm",
    "aperture": "f/2.8",
    "depth_of_field": "moderate subject separation",
    "focus": "sharp on both real and illustrated figures"
  },
  "mood_and_tone": [
    "cool",
    "nostalgic",
    "playful",
    "creative",
    "urban storytelling"
  ],
  "keywords": [
    "mixed media photography",
    "real person with cartoon twin",
    "urban street portrait",
    "Y2K streetwear influence",
    "graphic illustration blend",
    "playful surrealism",
    "nostalgic urban culture",
    "high-resolu"
  ]
}
```

## Ana de Armas Look-Alike in Black Swimwear at Indoor Pool

> Lüks portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_properties": {
    "width": 504,
    "height": 1002,
    "orientation": "vertical",
    "aspect_ratio": "1:2"
  },
  "subject": {
    "identity": "{argument name="celebrity look-alike" default="Ana de Armas"} look-alike",
    "gender": "female",
    "age_appearance": "youthful adult",
    "physique": "slim, elegant feminine build",
    "facial_features": {
      "complexion": "fair to lightly warm",
      "eyes": "dark brown",
      "expression": "soft, calm, subtly alluring"
    },
    "hair": {
      "color": "dark brown",
      "style": "casual ponytail",
      "details": "loose face-framing strands, natural texture"
    }
  },
  "attire": {
    "outfit_type": "two-piece swimwear",
    "top": {
      "style": "camisole-style",
      "color": "black",
      "fit": "sleek, form-fitting",
      "straps": "thin"
    },
    "bottom": {
      "style": "pleated mini-skirt over bikini bottoms",
      "color": "black"
    },
    "material": "spandex or nylon blend",
    "finish": "slight sheen"
  },
  "pose": {
    "position": "kneeling on pool deck",
    "legs": "tucked to one side",
    "posture": "slightly leaning forward",
    "gaze": "looking directly at the camera"
  },
  "setting": {
    "location": "modern indoor swimming pool",
    "pool_water": {
      "color": "vibrant turquoise",
      "clarity": "clear"
    },
    "background_elements": [
      "lane rope with red and yellow floats",
      "metallic staircase or bleacher structure",
      "yellow lifebuoy on far deck"
    ]
  },
  "lighting": {
    "type": "soft, even indoor lighting",
    "effect": "enhances facial softness and water reflections",
    "shadows": "minimal"
  },
  "composition": {
    "focus": "subject-centered",
    "depth_of_field": "shallow",
    "framing": "full vertical frame, elegant elongated composition"
  },
  "visual_style": {
    "aesthetic": "bright, clean, high-quality digital / AI portrait",
    "clarity": "very sharp, cinematic realism",
    "color_palette": {
      "dominant": ["blue", "teal"],
      "contrast": ["black outfit", "warm skin tones"]
    }
  }
}
```

## Macro Food Photography of Tearing Martabak Telur

> Yemek görseli üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
"Macro food photography of a crispy martabak telur tearing open mid-air, thin golden wrapper shattering with a crack, hot filling of minced beef, scallions, and egg bursting outward. Flecks of fried onion and pepper suspended in motion, steam visible, glossy oil sheen catching the light. Warm Indonesian street-stall lighting, tungsten + charcoal warmth, dramatic rim light, ultra high texture detail (bubbled wrapper, layered interior).Editorial food shot, shallow depth of field, bokeh of night market signage, Nikon Z9 look, 105mm macro, fast shutter freeze, hyper-real crumbs. --ar 3:4"
```

## Studio Commercial Shot of Woman Hugging Giant Lotion Bottle

> Kadın figürlü görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "metadata": {
    "original_width_px": 736,
    "original_height_px": 920,
    "aspect_ratio": "4:5",
    "dominant_art_style": "Studio commercial photography",
    "overall_mood": "Playful, joyful, oversized surrealism"
  },
  "color_palette": {
    "dominant_colors_hex": ["#E8D8C3", "#FFFFFF", "#3D3D3D", "#913E44", "#7B8EA5", "#F2F2F2"],
    "accent_colors_hex": ["#D99FB0", "#000000"],
    "gradient_directions": ["Soft radial falloff from center to edges of the beige background"]
  },
  "lighting": {
    "key_light": "Front-left, 45-degree angle, high-key, soft diffused white light",
    "fill_light": "Front-right, low ratio, softens shadows"
  },
  "exact_prompt_for_nano_pro": "Studio commercial shot of a joyful young woman with long dark hair, laughing and hugging a giant, 5-foot tall white '{argument name="product brand" default="OZONE"}' body lotion bottle. Cream sweater, blue jeans, white sneakers. Cherry blossom branch illustration. Seamless soft beige background. High-key lighting, glossy textures, 8k."
}
```

## Old Hollywood Glamour Portrait of Ana de Armas in a Cafe

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_structure": {
    "subject": {
      "name": "{argument name="subject name" default="Ana de Armas"}",
      "appearance": "elegant, sophisticated, red lipstick, hair tied back in a classic bun",
      "clothing": "navy blue strapless satin evening gown, multi-strand pearl choker necklace, sheer black lace opera gloves, vintage statement earrings"
    },
    "action": {
      "pose": "seated at a cafe table, holding a vintage green and gold tea cup near shoulder level, looking away from camera with a contemplative expression",
      "hand_position": "delicate grip on the cup handle with gloved hands"
    },
    "scene_elements": {
      "foreground": "marble table top, silver moka pot coffee maker, plate of fresh croissants dusted with powdered sugar",
      "background": "blurred vintage luxury cafe interior, warm beige tones, classic architecture",
      "props": "green espresso cup with gold rim, silver coffee pot"
    },
    "technical_specs": {
      "lighting": "soft diffuse natural window light, warm cinematic glow, golden hour ambiance",
      "camera": "85mm portrait lens, shallow depth of field, sharp focus on face",
      "style": "high fashion editorial, vogue aesthetic, old hollywood glamour, hyper-realistic, 8k resolution, highly detailed texture"
    },
    "parameters": {
      "aspect_ratio": "--ar 9:16",
      "resolution": "high definition",
      "quality": "--q 2",
      "stylize": "--s 750"
    }
  },
  "full_prompt_string": "{argument name="subject name" default="Ana de Armas"} sitting in a vintage cafe wearing a navy blue strapless satin gown and black lace gloves, holding a green tea cup, pearl necklace, red lipstick, silver moka pot and croissants on table, old hollywood glamour, cinematic lighting, hyper-realistic, 8k, editorial photography --ar 9:16 --stylize 750"
}
```

## Ultra-Realistic Cinematic Close-up Portrait of a Man with Wet Skin

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Ultra-realistic cinematic close-up portrait of a young man with wet skin and damp, messy hair. He is lightly touching the frame of dark, rectangular aviator sunglasses beaded with clear water droplets. The lighting is low-key and dramatic, creating deep shadows that emphasize the moisture on his skin and the fine texture of his beard. He wears a plain, form-fitting matte black t-shirt that blends into a dark, minimal background. Detailed hand gesture showing defined knuckles and a silver ring with stone on the pinky finger. Razor-sharp micro-details, shallow depth of field, 85mm f/1.4 lens effect, moody high-contrast realism, and a high-end fashion editorial aesthetic.

Use my uploaded face image as the  facial and identity reference.
```

## Hyper-Detailed Manga-Influenced Portrait on Classic Car

> Fotogerçekçi, sinematik çizgi roman karesi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt": "hyper-detailed portrait of a beautiful young blonde woman, 20 years old, seductive and slightly moody expression, large expressive dark eyes with heavy eyeliner and long lashes, full lips, pale flawless skin, sharp facial features, long straight blonde hair with bangs, sitting provocatively on the hood of a classic gray {argument name="car year" default="1980s"} sports car, wearing extremely revealing outfit: tight white cropped tank top showing deep cleavage and underboob, very short glossy black latex miniskirt, shiny black thigh-high latex boots, black armbands with white text on both upper arms, delicate necklace with small pendant, realistic skin texture, detailed pores, soft natural outdoor daylight, subtle rim lighting, cinematic atmosphere, highly detailed fabric textures, realistic latex reflections and highlights, sharp focus, 8k resolution, photorealistic yet with slight manga-inspired stylization, in the style of Shigenori Soejima and Tetsuya Nomura mixed with Masamune Shirow aesthetic",
  "negative_prompt": "cartoon, anime, 2d, illustration, drawing, sketch, low quality, blurry, deformed, extra limbs, bad anatomy, bad hands, watermark, text, signature, overexposed, underexposed, plastic skin, doll-like, childlike, ugly, morbid",
  "parameters": {
    "style": "photorealistic with manga influence",
    "aspect_ratio": "3:4",
    "quality": "ultra detailed, masterpiece, best quality",
    "lighting": "natural daylight, soft shadows, subtle rim light",
    "sampling_steps": 40,
    "cfg_scale": 7.5,
    "seed": -1,
    "model": "realistic vision / flux / sd3 medium / juggernaut xl"
  },
  "additional_tags": [
    "seductive pose",
    "sitting on car hood",
    "classic car background",
    "latex clothing",
    "glossy black latex thighboots",
    "revealing crop top",
    "deep cleavage",
    "moody expression",
    "blonde bombshell",
    "detailed eyes",
    "sharp jawline",
    "realistic skin texture",
    "high detail reflections"
  ]
}
```

## Cinematic Portrait with Chibi Figurine Prop

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_description": "A high-quality, cinematic portrait of a beautiful young woman with long blonde hair, styled in a half-updo, smiling warmly while holding a small, stylized 3D cartoon figurine of herself. The woman is wearing a {argument name="coat color" default="light pink"} woolen coat over a white turtleneck sweater. The figurine mimics her appearance exactly, including the blonde hair, pink coat, white top, and blue jeans, but is rendered in a cute, large-eyed 'chibi' or Pixar-inspired animation style with arms raised in joy. The lighting is soft and golden, creating a professional studio bokeh background with warm, circular light orbs. The focus is sharp on the woman's face and the figurine, highlighting the realistic skin textures and the smooth, matte finish of the toy.",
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

## Editorial Portrait for Personal Branding and Confidence

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "content_goal": "strong personal branding and confidence-driven viral visual",
  "image_type": "ultra-photorealistic lifestyle / editorial portrait",
  "visual_style": {
    "aesthetic": "editorial, cinematic, minimal luxury",
    "vibe": "confident, calm authority, self-assured",
    "realism": "high-end professional realism"
  },
  "composition": {
    "framing": "mid-to-full body seated portrait",
    "camera_angle": "slightly low or eye-level for authority",
    "subject_position": "centered or rule-of-thirds placement",
    "perspective": "stable, grounded composition"
  },
  "subject": {
    "description": "confident individual seated with grounded posture",
    "pose": "seated upright, shoulders back, relaxed but firm stance",
    "body_language": "open chest, relaxed arms, grounded presence",
    "expression": "calm confidence, subtle power",
    "gaze": "direct eye contact with camera or slightly off-camera"
  },
  "facial_details": {
    "emotion": "self-assured, composed",
    "micro_details": "natural skin texture, sharp facial structure"
  },
  "wardrobe": {
    "clothing": "tailored casual or minimalist outfit",
    "textures": "structured fabric with soft folds",
    "color_tones": "{argument name="color tones" default="neutral, earth tones, monochrome palette"}"
  },
  "environment": {
    "location": "minimal studio, modern interior, or urban space",
    "background": "clean, uncluttered backdrop",
    "atmosphere": "quiet strength, professionalism"
  },
  "lighting": {
    "type": "soft directional lighting",
    "quality": "sculpting yet natural",
    "direction": "side-front light to define facial structure",
    "shadow_style": "controlled, elegant shadows"
  },
  "color_palette": {
    "primary": ["warm neutrals", "charcoal", "skin tones"],
    "mood": "strong, calm, premium"
  },
  "camera_details": {
    "camera_type": "professional camera simulation",
    "lens": "50mm or 85mm portrait lens",
    "focus": "sharp on eyes and face",
    "depth_of_field": "subtle background blur",
    "resolution": "editorial-grade clarity"
  },
  "quality_control": {
    "posture_accuracy": "balanced and realistic",
    "skin_realism": "natural texture without over-smoothing",
    "ai_artifacts": "none",
    "professional_finish": "magazine-quality output"
  },
  "overall_mood": "grounded, confident, elegant",
  "intended_use": {
    "primary": "viral confidence post on X",
    "secondary": "personal branding, lifestyle, professional image"
  }
}
```

## High-Fashion Supercar Showroom Portrait

> Fotogerçekçi, minimal moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_description": {
    "subject": {
      "person": "A slender blonde woman with long hair, wearing a sheer, shimmering {argument name="dress color" default="gold"} mesh mini dress with thin spaghetti straps and a vertical gold zipper detail.",
      "accessories": "Layered gold necklaces, gold bracelets, and metallic gold high-heeled sandals.",
      "pose": "Standing elegantly in front of a luxury car, legs crossed at the ankles, looking directly at the camera."
    },
    "vehicle": {
      "type": "A sleek, modern {argument name="car color" default="white"} supercar with gold accents.",
      "details": "High-gloss white paint, metallic gold rims, gold trim around the windows, and low-profile body styling."
    },
    "environment": {
      "location": "A bright, high-end luxury car showroom.",
      "lighting": "Clean, architectural indoor lighting with soft reflections on the polished white floor.",
      "background": "Large floor-to-ceiling glass windows showing other vehicles in a blurred outdoor setting."
    },
    "technical_style": {
      "composition": "Full-body shot, eye-level angle, centered subject.",
      "aesthetic": "High-fashion photography, photorealistic, sharp focus on the subject with a shallow depth of field (bokeh) in the background.",
      "color_palette": "Dominant white and gold, with neutral grey and black architectural tones."
    }
  }
}
```

## Food Action Photography Prompts for Melted Cheese and Gooey Textures

> Sinematik fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "model": "Nano Banana / Gemini-style",
  "aspect_ratio": "3:4",
  "render_mode": "raw",
  "series": [
    {
      "index": "1/5",
      "prompt": "two hands pulling apart a grilled cheese sandwich, strands of melted cheddar stretching dramatically between the halves, toasted bread edges crisp and golden, crumbs falling mid-air, warm cozy light, cinematic food action photography",
      "category": "cheese pull",
      "lighting": "warm cozy cinematic light",
      "detail_level": "high-detail"
    },
    {
      "index": "2/5",
      "prompt": "two hands breaking a warm chocolate chip cookie in half, melted chocolate strands stretching between the pieces, crumbs falling mid-air, cozy warm light, high-detail food action photography",
      "category": "chocolate stretch",
      "lighting": "soft cozy warm light",
      "detail_level": "high-detail"
    },
    {
      "index": "3/5",
      "prompt": "two hands splitting a peanut butter and jelly sandwich in half, thick peanut butter and jam stretching in gooey strands, toasted bread edges crisp, crumbs falling mid-air, warm cozy backlight, high-detail food action photography",
      "category": "gooey spread pull",
      "lighting": "warm backlight",
      "detail_level": "high-detail"
    },
    {
      "index": "4/5",
      "prompt": "two hands tearing a syrup-soaked Belgian waffle, caramel strands stretching between pieces, crumbs and syrup droplets suspended mid-air, golden hour backlight, cozy cinematic food action photography",
      "category": "syrup stretch",
      "lighting": "golden hour backlight",
      "detail_level": "ultra-detailed"
    },
    {
      "index": "5/5",
      "prompt": "two hands breaking a southern-style buttery biscuit in half, hot steam rising, melted butter pooling inside the cracks, crumbs falling mid-air, warm country kitchen light, cinematic high-detail food action photography",
      "category": "steam & butter",
      "lighting": "warm kitchen light",
      "detail_level": "ultra-detailed"
    }
  ]
}
```

## Extreme Profile Portrait with Wet Skin and Identity Matching

> Fotogerçekçi portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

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

## Extreme Worm's Eye View Portrait of Megan Fox

> Fotogerçekçi portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "technical_specifications": {
    "camera_angle": "Extreme Worm's Eye View (Low Angle)",
    "camera_position": "Placed at ground level, inches from the subject's feet, shooting vertically upwards.",
    "lens_type": "Wide-angle (approx. 20mm-24mm)",
    "visual_effect": "Forced perspective causing dramatic elongation of the legs and a towering, dominant subject presence.",
    "aspect_ratio": "9:16"
  },
  "subject_details": {
    "identity": "{argument name="celebrity name" default="Megan Fox"}",
    "hair": "Long, dark, loose waves, parted on the side.",
    "apparel": {
      "garment": "{argument name="garment color" default="Crimson red"} satin gown with a corset-style bodice.",
      "details": "Rhinestone/crystal trim on the bust cups and off-the-shoulder straps. High thigh-high slit on the left side.",
      "legwear": "Nude fishnet stockings visible through the slit.",
      "footwear": "Silver rhinestone open-toe heels (partially visible)."
    },
    "accessories": "Diamond choker tennis necklace.",
    "expression": "Sultry, confident, looking down toward the camera lens."
  },
  "environment_and_background": {
    "setting": "Event 'Step and Repeat' press wall.",
    "floor": "Black plush event carpet.",
    "backdrop_color": "Matte black.",
    "text_content": {
      "primary_text": "KeorUnreal",
      "secondary_text": "jenniebae_ai",
      "distribution": "Logos must appear in equal counts (50/50 split), arranged in an alternating repeating pattern across the wall behind the subject."
    }
  },
  "lighting_style": {
    "type": "Flash photography / Event lighting.",
    "characteristics": "Sharp focus, high contrast, specular highlights on the satin fabric and jewelry."
  }
}
```

## High-End Editorial Beauty Portrait

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
High-end editorial beauty portrait in a controlled studio setting, focused on emotional intimacy and tactile realism. Tight close-up framing from head to clavicle, vertical orientation, with the subject as the sole visual anchor.
85mm telephoto equivalent, eye-level camera position, close working distance. Chosen to compress facial features, soften contours, and create a cinematic, luxurious portrait. Shallow depth of field at f/1.8 for strong background separation and creamy bokeh.
Soft directional key light from camera-left, slightly above eye level, sculpting facial planes and hair volume. Minimal fill light to preserve shadow depth without losing detail. Subtle rim/back light for clean subject–background separation. Medium-low contrast, controlled shadows. Cinematic, low-key editorial mood.
Warm, natural skin tones contrasted against a cool dark-gray background. Subtle cinematic color grading with smooth tonal transitions; no aggressive stylization.
Long, wavy hair with intentional imperfection, fine side braids and {argument name="ribbon color" default="black"} satin ribbons as secondary details. Semi-transparent {argument name="top color" default="black"} knit top with visible weave texture. Hand gently touching face/chin, relaxed elegant pose with slight lean toward camera.
Low ISO for maximum tonal cleanliness. Editorial sharpness on hair and fabric, natural skin rendering with light professional retouching. Photorealistic, cinematic, luxury fashion editorial standard.
```

## High-Fashion Studio Portrait with Depth of Field

> Fotogerçekçi, sinematik moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_type": "high-fashion studio portrait",
  "subject": {
    "gender": "female",
    "appearance": {
      "hair": "long natural wavy hair",
      "skin": "pale flawless skin with natural texture",
      "makeup": "soft neutral makeup, natural lips"
    },
    "expression": "calm confident neutral",
    "pose": {
      "body_position": "leaning slightly forward toward the camera",
      "hand_action": "one gloved hand reaching toward the lens creating depth"
    }
  },
  "wardrobe": {
    "outfit": "black corset-style bodysuit",
    "tights": "sheer black tights",
    "gloves": "semi-transparent black gloves"
  },
  "camera": {
    "angle": "chest-level",
    "focus": {
      "face": "sharp and in focus",
      "foreground_hand": "slightly blurred"
    },
    "depth_of_field": "shallow",
    "style": "professional fashion photography"
  },
  "lighting": {
    "type": "soft directional studio lighting",
    "equipment": "softbox visible at frame edge",
    "effect": [
      "gentle highlights on skin",
      "subtle sculpting shadows"
    ]
  },
  "background": {
    "color": "light neutral",
    "style": "clean minimal studio"
  },
  "visual_style": {
    "aesthetic": [
      "editorial",
      "high-fashion",
      "modern",
      "cinematic"
    ],
    "detail_level": "ultra-realistic",
    "quality": "high resolution",
    "mood": "bold elegant confident"
  },
  "final_look": "Vogue-style editorial fashion portrait with strong depth and clean studio composition"
}
```

## Day vs. Night Split Portrait Comparison

> Sinematik, minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Before-and-after upper-body portrait photo of Sydney Sweeney, smiling in both images, split vertically down the center into two equal halves for a direct visual comparison. Clear text labels appear at the top of each half.

Left side – “Day” (label at top):
Natural, no makeup look. Realistic skin texture with visible pores, slight under-eye shadows, natural lips, minimal grooming. Soft, relaxed smile. Hair casually styled. She is wearing a simple nightgown for bed, comfortable and modest. Daytime feeling, fresh and unstyled, authentic at-home appearance.

Right side – “Night” (label at top):
Professional makeup applied: even skin tone, subtle contouring, enhanced eyes with mascara and eyeliner, defined brows, soft lipstick. Bright, confident smile. Hair styled elegantly. She is wearing a beautiful, pink dress with a deep neckline

Both sides show the same pose, framing, camera distance, background, and angle to ensure the contrast comes purely from makeup, styling, and wardrobe.

Photography & Camera Style:
Smartphone camera realism, portrait mode look, handheld feel, natural lighting, slight digital noise, mild compression compression artifacts, realistic color balance, minimal retouching, honest skin detail. Casual but clear comparison photo rather than studio perfection.

Aspect ratio:
3:4 (portrait)

negative prompt:
beauty filters, over-smoothed skin, exaggerated makeup, inconsistent lighting, mismatched expressions, face distortion, studio glamour lighting, cinematic look, watermark, text artifacts (except “Day” and “Night” labels)
```

## Fashion Portrait with Vintage Car and Pearl Accessories

> Fotogerçekçi, retro moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_generation_prompt": {
    "subject": {
      "demographics": "Young woman, early 20s, slim model physique",
      "hair": "Long, dark brunette hair, center part, loose natural waves, wind-swept texture",
      "face": "Symmetrical features, piercing green/hazel eyes, neutral to soft alluring expression, defined eyebrows, natural makeup with nude-pink lips",
      "pose": "Leaning casually against the side of a vintage car, body angled slightly, left hand raised delicately near shoulder, right hand resting on thigh holding a pearl accessory"
    },
    "apparel": {
      "outfit": "{argument name="dress color" default="Dusty pink"} satin slip dress, mini length, structured bustier cup with lace trim detailing, thin spaghetti straps, subtle floral jacquard fabric texture",
      "accessories": "Single strand classic white pearl necklace, holding a strand of large white pearls (likely a beaded bag handle)"
    },
    "scene_and_props": {
      "vehicle": "Classic vintage convertible car, two-tone color scheme (salmon pink and cream/beige), polished chrome trim, open top with visible tan leather interior",
      "location": "Upscale urban street, daytime, sidewalk setting",
      "background": "Softly blurred background (bokeh), glimpses of palm trees, modern storefronts, and street signage"
    },
    "technical_specifications": {
      "quality": "4K, Ultra HD, 8K resolution, masterwork, highly detailed",
      "style": "Photorealistic fashion photography, lifestyle portrait",
      "lighting": "Natural outdoor daylight, soft diffuse lighting, no harsh shadows, flattering skin illumination",
      "camera_settings": "Shallow depth of field, sharp focus on subject, high dynamic range (HDR), incredibly detailed textures on skin and satin fabric"
    }
  }
}
```

## Neo-Noir High-Fashion Bowling Editorial

> Fotogerçekçi, sinematik moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_type": "Editorial Fashion Photography",
  "shot": "Medium Close-Up (MCU)",
  "shot_details": "Capturing the climax of dynamic action, focusing on form, tension, and texture.",
  "style": "Cinematic Neo-Noir, High-Fashion Editorial, Helmut Newton Aesthetic, Sci-Fi Glamour",
  "quality": "16k UHD, Hyper-photorealistic, Extreme textural fidelity, Maximum detail depth, Sharp focus, 70mm film grain.",
  "color_grade": "Synthetic, cool, highly saturated palette. Electric Cyan, Pulsating Magenta, Deep Saturated Black.",
  "meta": {
    "aspect_ratio": "21:9 (Cinematic)",
    "resolution": "16K UHD"
  },
  "camera": {
    "device": "Professional Cinema Camera (e.g., ARRI LF)",
    "lens": "Fast Prime Lens (85mm)",
    "aperture": "f/1.4",
    "angle": "Subtle Low Angle",
    "framing": "Mid-body to hips focus",
    "pov": "Intimate, high-tension",
    "focus": "Razor-sharp focus (Shallow Depth of Field) on hips/thong and bowling ball",
    "lens_effect": "Subtle film grain, high contrast optics."
  },
  "lighting": {
    "description": "Extremely dramatic, hard Chiaroscuro light setup. Sculptural modeling of leather and skin.",
    "type": "Hard Light, High Contrast Neon Backlighting",
    "source": "Isolated Pin-Spot, Pulsating Neon Tubes",
    "primary": "Intense, cold white pin-spot focused on subject's muscles and bowling ball.",
    "secondary": "Vibrant electric Cyan and Magenta neon glow shaping the environment and reflections.",
    "highlights": "Specular, cold white/blue highlights maximizing the reflectivity of patent leather.",
    "shadows": "Absolute, deep, black shadows (Black-out background)."
  },
  "scene": {
    "location": "Hyper-stylized, Claustrophobic Neo-Noir Bowling Lounge",
    "environment": "Highly reflective, polished lane surface; vague futuristic acoustic panels in deep shadow.",
    "atmosphere": "Cool, air-conditioned, palpable smell of ozone and new leather."
  },
  "subject": {
    "gender": "Female",
    "age": "28-35",
    "appearance": "Athletic, highly self-assured, dominant.",
    "body": {
      "type": "Muscular, athletic, toned."
    },
    "expression": {
      "gaze": "Intense, focused, slightly challenging.",
      "face_vibe": "Determined, sensual."
    },
    "pose": {
      "description": "Dynamic action pose at the moment of peak tension, milliseconds before releasing the bowling ball.",
      "stance": "Upper body sensually bent forward; one leg elegantly stretched backward to maximize hip and glute extension.",
      "arms": "Holding the highly polished bowling ball with a supple, powerful grip.",
      "energy": "Dominant tension, controlled power."
    }
  },
  "wardrobe": "Set of high-gloss black patent leather.",
  "outfit_details": {
    "top": {
      "type": "Architecturally shaped Micro-Bikini Top",
      "color": "Glossy Black Patent Le
```

## Sadie Sink in the Upside Down High-Fashion Editorial

> Sinematik, minimal moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_prompt": {
    "subject": {
      "description": "Young woman with long, voluminous, wavy bright red hair parting in the middle.",
      "features": {
        "skin_tone": "Pale porcelain skin with realistic texture and natural pores.",
        "eyes": "Light blue eyes, intense and direct gaze.",
        "expression": "Neutral to slightly parted lips, confident and dramatic look."
      }
    },
    "apparel": {
      "outfit": "Black strapless corset bodysuit with structural boning detail.",
      "accessories": [
        "Sheer black opera-length gloves",
        "Sheer black tights"
      ],
      "styling": "High-fashion editorial aesthetic, monochromatic black outfit with deep cleavage against a upside down with mind flayer movie background."
    },
    "pose": {
      "type": "Dynamic crouching or kneeling stance.",
      "action": "Leaning forward towards the camera.",
      "perspective_play": "Right hand reaching out dramatically towards the camera lens, creating extreme foreshortening and depth.",
      "focus": "Face is in sharp focus while the reaching hand is slightly blurred due to depth of field."
    },
    "environment": {
      "setting": "Professional minimalist photo studio.",
      "background": "Dark, decaying parallel dimension, with a membrane-like flora, toxic spores, and sprawling vines.",
      "props": "Huge Mind Flayer shadowy hive-mind entity in backdrop."
    },
    "lighting": {
      "type": "Dark creepy lighting.",
      "quality": "Even illumination on the face, feep highlights on hair, dark shadows to accentuate the corset structure.",
      "shadows": "Surreal contact shadows on the floor."
    },
    "camera_settings": {
      "style": "Wide-angle macro shot.",
      "perspective": "Forced perspective.",
      "depth_of_field": "Shallow depth of field (bokeh on foreground hand).",
      "resolution": "8k, RAW photo.",
      "details": "Ultra-sharp focus on eyes and lips."
    },
    "mood": "Cinematic, intense, bold, fashion-forward, cinematic, vogue-esque."
  }
}
```

## High Fashion Dual Model Studio Shot Prompt

> Minimal, retro moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "shot": {
    "composition": "full body dual shot, 50mm lens, static angle, high fashion composition",
    "camera_motion": "static studio setup",
    "frame_rate": "still photography",
    "film_grain": "light vintage fashion grain, mimicking early 2000s campaigns"
  },
  "subject": {
    "description": "Two female fashion models in bold editorial poses. One kneeling with long platinum pink hair, the other behind her with short black hair. Both wear mini Dior-style outfits and newspaper-printed thigh-high boots.",
    "wardrobe": "designer print bikinis, newspaper-print thigh-high boots, large statement accessories, small shoulder bags",
    "makeup": "bold eyeliner, overlined lips, high-gloss highlight on cheeks",
    "hair": "model 1: platinum pink straight, long; model 2: short black wavy bob"
  },
  "scene": {
    "location": "studio with white seamless backdrop",
    "time_of_day": "artificial lighting, studio session",
    "environment": "clean background, shadow below subjects from soft directional lighting"
  },
  "visual_details": {
    "action": "model 1 kneeling and arching her back with attitude, model 2 seated close behind with hand on hip",
    "props": "designer handbags, large earrings, over-the-knee boots with printed patterns"
  },
  "cinematography": {
    "lighting": "flat studio light, front-lit with soft diffused fill, subtle shadows for contour",
    "tone": "high-gloss, bold, provocative fashion magazine look"
  },
  "audio": {
    "ambient": "none (photo)",
    "music": "implied editorial fashion shoot silence"
  },
  "color_palette": "desaturated whites, chrome, denim blue, muted skin tones, with pops of print",
  "dialogue": {
    "character": "N/A",
    "line": "",
    "subtitles": false
  }
}
```

## Luxury Cosmetic Advertising Prompt for Nano Banana Pro

> Fotogerçekçi, minimal fantastik sahne üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt": "Vertical advertising visual with a playful anthropomorphic tone. Luxury pink lipsticks arranged in a neat vertical queue at the top, each lipstick posed like a diver on a diving platform, some slightly tilted forward, some mid-lean, conveying anticipation and focus before the jump. Below them, thick molten lipstick flowing downward, glossy, creamy, and elastic, forming a rich liquid lipstick pool at the bottom. Several lipsticks frozen mid-air in precise diving poses, angled downward like synchronized divers, capturing a clean pre-splash moment. Warm pink gradient background, studio beauty advertising lighting, soft specular highlights, refined shadows. Strong central axis composition, clear visual hierarchy. Minimalist graphic layout, fun yet premium cosmetics advertising aesthetic, ultra-detailed textures, hyper-realistic, 8K resolution.",
  "negative_prompt": "low quality, blurry, noisy, grainy, flat lighting, dull colors, distorted shapes, broken lipstick, messy composition, cluttered background, text, watermark, logo, oversharpening, artifacts",
  "aspect_ratio": "9:16",
  "style": "luxury cosmetic advertising, playful anthropomorphic surrealism",
  "lighting": "studio beauty lighting, soft diffused key light with controlled specular highlights",
  "camera": "straight-on front view, centered composition, product macro look",
  "quality_tags": [
    "masterpiece",
    "ultra-detailed",
    "hyper-realistic",
    "8K",
    "premium",
    "clean composition"
  ]
}
```

## Cinematic Teal and Orange Kitchen Shot

> Sinematik, minimal sahne üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
    "shot": "Cinematic Medium Shot (MS) on Elevated Subject",
    "shot_details": "Dynamic, slightly low-angle framing capturing the model kneeling on a reflective kitchen counter. The scene utilizes a strong, theatrical 'Teal and Orange' lighting contrast, highlighting the wet texture of the subject's skin and clothing for a highly energetic, performance-based aesthetic.",
    "subject": {
      "age": "25-30",
      "appearance": "Athletic, toned physique; long dark hair appears wet/slicked; intense, slightly breathless expression suitable for a music video or emotional performance.",
      "pose": "Kneeling directly on a polished dark countertop, torso twisting forward. Both hands are actively pulling or adjusting a large flannel shirt off the shoulders/back. Head slightly arched back, gaze directed downward/forward."
    },
    "wardrobe": "Wet, semi-sheer {argument name="tank top color" default="white"} athletic tank top/undershirt; Minimalist dark navy or black bikini bottoms/boy shorts; A red and black large-scale plaid/flannel button-down shirt being actively removed; Dark brown, high-heeled sandals with delicate ankle straps.",
    "environment": "Sleek, modern, industrial-chic kitchen interior. Features include dark-stained wooden upper cabinets, stainless steel appliance backs/backsplash, and a large, highly reflective black or dark grey stone kitchen island/countertop. Walls are painted a cool, muted cyan/light blue.",
    "lighting": "High-contrast dual-source lighting. Primary/Fill light is a cool, intense cyan LED or strobe washing the foreground, subject's front, and side walls. Accent/Back light is warm, amber/yellow ambient light from recessed ceiling fixtures, richly illuminating the wooden cabinetry and providing strong separation from the cold foreground.",
    "camera": {
      "focal_length": "50mm (Standard Prime)",
      "aperture": "f/4.0",
      "distance": "Medium Shot",
      "angle": "Slightly low angle (looking up at the elevated subject)",
      "framing": "Full view of the kneeling subject from the lower thigh up, centrally positioned against the kitchen background."
    },
    "color_grade": "Aggressive cinematic color grading, emphasizing the separation between cold cyan shadows and warm amber midtones (Teal and Orange LUT). Overall scene is slightly underexposed to maximize dramatic effect, characteristic of high-end video production.",
    "selective_color": {
      "mask_target": "Highlights (wet skin, stainless steel) and Shadows (ambient fill)",
      "palette_hex": [
        "#00CFFF",
        "#FF8C00"
      ],
      "rule": "Enforce the cold blue wash on reflective surfaces and ambient light, contrasting with saturated warm tones in the background wood and subject's skin. Use the picture as the reference for final aspect ratio."
    },
    "style": "High-energy, glossy mu"
}
```

## Early 2000s High Fashion Studio Shoot

> Minimal, retro moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "shot": {
    "composition": "full body dual shot, 50mm lens, static angle, high fashion composition",
    "camera_motion": "static studio setup",
    "frame_rate": "still photography",
    "film_grain": "light vintage fashion grain, mimicking early 2000s campaigns"
  },
  "subject": {
    "description": "Two female fashion models in bold editorial poses. One kneeling with long platinum pink hair, the other behind her with short black hair. Both wear mini Dior-style outfits and newspaper-printed thigh-high boots.",
    "wardrobe": "designer print bikinis, newspaper-print thigh-high boots, large statement accessories, small shoulder bags",
    "makeup": "bold eyeliner, overlined lips, high-gloss highlight on cheeks",
    "hair": "model 1: platinum pink straight, long; model 2: short black wavy bob"
  },
  "scene": {
    "location": "studio with white seamless backdrop",
    "time_of_day": "artificial lighting, studio session",
    "environment": "clean background, shadow below subjects from soft directional lighting"
  },
  "visual_details": {
    "action": "model 1 kneeling and arching her back with attitude, model 2 seated close behind with hand on hip",
    "props": "designer handbags, large earrings, over-the-knee boots with printed patterns"
  },
  "cinematography": {
    "lighting": "flat studio light, front-lit with soft diffused fill, subtle shadows for contour",
    "tone": "high-gloss, bold, provocative fashion magazine look"
  },
  "audio": {
    "ambient": "none (photo)",
    "music": "implied editorial fashion shoot silence"
  },
  "color_palette": "desaturated whites, chrome, denim blue, muted skin tones, with pops of print",
  "dialogue": {
    "character": "N/A",
    "line": "",
    "subtitles": false
  }
}
```

## Gothic Lolita K-Pop Idol Group Portrait Prompt

> Portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
"Three young women lying down on a textured surface. The bodies are intertwined in a triangular composition.",
      "background": "Plush, high-pile bright pink faux fur rug or fabric."
    },
    "subject_details": {
      "demographics": "Three young Asian women (K-pop idol aesthetic), pale skin tones.",
      "styling_theme": "Gothic Lolita / Dark Coquette / Black on Pink.",
      "makeup": "Consistent across all three: dark red gradient lips, soft smoky eye makeup, defined brows.",
      "subject_1_top": {
        "position": "Lying horizontally at the top.",
        "hair": "Blonde, long wavy hair.",
        "outfit": "Black corset top with ruffled straps, black velvet opera gloves, crystal choker necklace."
      },
      "subject_2_middle_right": {
        "position": "Lying diagonally below Subject 1, head resting near Subject 1's shoulder.",
        "hair": "Black, long straight hair.",
        "outfit": "Black leather/latex bustier top with sheer mesh panel, crystal collar necklace."
      },
      "subject_3_bottom_center": {
        "position": "Lying vertically in the foreground, head resting near Subject 2's chest.",
        "hair": "Black, long wavy hair.",
        "outfit": "Black brocade corset with lace trim, black opera gloves, black satin skirt, crystal choker.",
        "pose": "Arms extended upwards and outwards, framing the composition."
      }
    },
    "exact_pose_anatomical": {
      "viewpoint": "Bird's-eye view (Directly overhead).",
      "heads": "All three faces are angled upwards towards the camera lens.",
      "eyes": "Direct eye contact from all subjects.",
      "limbs": "Arms are positioned to create leading lines; Subject 3's gloved arms reach up towards the other two."
    },
    "camera_technical_values": {
      "angle": "90-degree Top Down.",
      "focal_length": "50mm (Standard lens to capture the group without wide-angle distortion).",
      "aperture": "f/5.6 (To ensure all three faces, which are on slightly different planes, are in sharp focus).",
      "shutter_speed": "1/125s (Studio setting).",
      "iso": "ISO 100 (Clean image quality).",
      "framing": "Tight framing, filling the canvas with the subjects and the pink texture."
    },
    "lighting_setup": {
      "type": "Soft Studio Lighting (Beauty Dish or Softbox).",
      "direction": "Frontal/Overhead (relative to the camera).",
      "quality": "Even, shadowless illumination on the faces ('Butterfly lighting').",
      "contrast": "High contrast between the jet-black outfits and the bright pink background/pale skin.",
      "highlights": "Soft specular highlights on the black leather and latex textures."
```

## Mysterious Portrait with Butterflies (Duplicate)

> Fotogerçekçi, minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "subject": {
    "type": "Woman",
    "age": "Young adult",
    "appearance": {
      "hair": {
        "color": "Dark brown",
        "style": "Medium length, with messy bangs",
        "texture": "Wavy"
      },
      "eyes": {
        "color": "Hazel",
        "gaze": "Directly at camera"
      },
      "skin": {
        "texture": "Natural, with freckles and a warm glow",
        "makeup": "Minimal, dewy finish"
      },
      "features": "Full lips, prominent cheekbones"
    },
    "pose": "Portrait, close-up, neutral expression, head slightly tilted"
  },
  "styling": {
    "clothing": {
      "type": "Top",
      "material": "Velvet",
      "color": "Dark burgundy/maroon"
    },
    "accessories": {
      "type": "Butterflies",
      "color": "Dark red with black veining",
      "placement": [
        "One covering the mouth",
        "Two in the hair on the right side",
        "One on the left collarbone"
      ]
    }
  },
  "environment": {
    "type": "Studio",
    "background": "Dark, blurred, muted brown tones",
    "setting": "Indoors, low-key"
  },
  "lighting": {
    "type": "Soft, warm, directional",
    "source": "From the front-left",
    "effect": "Creates gentle shadows, highlights skin texture and butterfly wings"
  },
  "mood": {
    "atmosphere": "Mysterious, serene, slightly melancholic, intimate"
  },
  "photography": {
    "style": "Photorealistic portrait",
    "shot_type": "Close-up",
    "depth_of_field": "Shallow, sharp focus on eyes and butterflies",
    "camera": {
      "type": "DSLR",
      "lens": "85mm portrait lens",
      "aperture": "f/1.8"
    }
  }
}
```

## Cinematic Grilled Cheese Action Photo

> Sinematik fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
two hands pulling apart a grilled cheese sandwich, strands of melted {argument name="cheese type" default="cheddar"} stretching dramatically between the halves, toasted bread edges crisp and golden, crumbs falling mid-air, warm cozy light, cinematic food action photography
```

## Cinematic Boxer Portrait with Cartier Branding

> Sinematik, minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
"shot": {
"composition": "Cinematic close-up, 50mm lens, shot on ARRI Alexa LF, center-framed, symmetrical head-on angle",
"camera_motion": "static camera",
"frame_rate": "24fps",
"film_grain": "clean digital with subtle texture"
 "aspect_ratio":"5:6",
},
"subject": {
"description": "A young female boxer with a piercing gaze, wet dark hair slicked back, skin glistening with sweat. A black sports sticker with the Cartier logo on her nose, gold hoop earrings on her ears, and black boxing gloves raised in front of her face in a fighting stance.",
"wardrobe": "Minimalist athletic look: gold Cartier earrings, black leather boxing gloves, dewy skin without makeup."
},
"scene": {
"location": "a studio with a clean White background",
"time_of_day": "neutral daylight",
"environment": "a smooth white background without shadows or unnecessary details—the focus is on the face and brand"
},
"visual_details": {
"action": "A woman looks directly into the camera with cool concentration. Beads of sweat are on her face. She remains motionless, her gaze intense and purposeful.",
"props": "A black sticker on the nose with the Cartier inscription, boxing gloves"
},
"cinematography": {
"lighting": "bright directional light from the front, highlighting beads of sweat and skin texture",
"tone": "a glamorous and austere style, a balance of strength and style"
},
"audio": {
"ambient": "a dull heartbeat, breathing, the short sound of gloves stretching as a fist is clenched"
},
"color_palette": "Black and white contrast with gold accents, leather in natural, warm tones,"
"dialogue": {
"character": "Boxer,"
"line": "You either take a punch... or jewelry is just a mask for you.",
"subtitles": false
}
}
```

## High-Fashion Latex Portrait of Sydney Sweeney

> Fotogerçekçi, sinematik moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_quality": {
    "resolution": "8K ultra-detailed",
    "focus": "ultra-sharp",
    "depth_of_field": "shallow",
    "texture_detail": "high, realistic skin, hair, fabric"
  },
  "lighting": {
    "type": "soft studio lighting",
    "shadows": "gentle, soft",
    "contrast": "cinematic"
  },
  "color_grading": {
    "skin_tone": "natural, slightly warm",
    "hair": "natural shine",
    "background": "neutral/desaturated",
    "overall_tone": "cinematic, high-fashion glamour realism"
  },
  "parameters": {
    "aspect_ratio": "9:16",
    "steps": 50,
    "cfg_scale": 9.5,
    "style": "Photorealistic"
  }
},

Subject: {argument name="subject name" default="Sydney Sweeney"},
High-fashion latex couture mini dress,
Mirror-gloss scarlet red latex,
Square neckline, ultra-sculpted waist,
Paparazzi flash glamour, luxury magazine editorial
```

## Ultra-Realistic Cinematic Lifestyle Portrait with Identity Lock

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{   "type": "image_generation_prompt",   "resolution": "16K Ultra HD",   "aspect_ratio": "3:4",   "style": "ultra-realistic cinematic lifestyle portrait",   "identity_preservation": {     "use_reference_image": true,     "strict_identity_lock": true,     "alter_face": false,     "alter_hair": false,     "notes": "The woman’s face and hairstyle must be exactly identical to the uploaded reference image. No changes to facial structure, proportions, skin texture, or hair styling."   },   "subject": {     "gender": "female",     "appearance": {       "face": "identical to reference image",       "hair": "same haircut and neatly styled as reference"     },     "pose": {       "description": "leaning slightly with one shoulder against a sleek glass railing",       "hands": "both hands in pockets",       "legs": "one leg crossed slightly in front of the other",       "head": "fully facing the camera"     },     "expression": "confident, relaxed, subtle smirk"   },   "wardrobe": {     "top": "{argument name="top item" default="white knitted crewneck sweater"}",     "bottom": "{argument name="bottom item" default="light-wash denim jeans"}",     "footwear": "simple white sneakers",     "style": "casual, modern, stylish"   },   "environment": {     "location": "modern luxury poolside",     "elements": [       "sleek glass railing",       "modern swimming pool",       "lush tropical plants"     ],     "time_of_day": "bright sunny day",     "mood": "stylish, relaxed, casual luxury lifestyle"   },   "lighting": {     "type": "soft natural daylight",     "effects": [       "reflections on pool water",       "reflections on glass railing",       "gentle highlights on face and clothing"     ]   },   "camera": {     "shot_type": "cinematic portrait",     "angle": "eye-level",     "focus": "sharp focus on the woman",     "depth_of_field": "shallow, softly blurred background",     "look": "DSLR / cinematic crisp tones"   },   "quality": "ultra-photorealistic",     "detail_level": "extreme detail in skin, fabric, glass, and water reflections"   },   "constraints": [     "Do not alter face or hairstyle",     "No stylization or AI-art look",     "No body distortion",     "No text, logos, or watermarks"   ],   "output_goal": "Create a 16K ultra-realistic cinematic portrait of a stylish young woman leaning against a glass railing by a luxury poolside, preserving her exact facial identity and hairstyle, with a bright, relaxed, modern lifestyle atmosphere." }
```

## High-End Soda Advertising Visual

> Minimal, lüks görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A vibrant, high-end advertising visual of a {argument name="product name" default="PRODUCT NAME"} can/bottle floating dynamically in the center. The background is a soft gradient inspired by the drink’s color, blending into fresh sky-blue tones for a refreshing summer feel.  A powerful splash of {argument name="liquid type" default="LIQUID TYPE"} explodes around the product, forming the word ”{argument name="word" default="WORD"}” in smooth, fluid, organic liquid typography.  Crystal-clear ice cubes burst around the composition, with fresh [FRUITS RELATED TO THE DRINK] (whole and sliced) flying in the air. Juicy splashes, droplets, light mist, and condensation create an intense refreshing atmosphere.  Bright sunlight, glossy highlights, commercial lighting, premium brand look, dynamic motion, hyper-detailed, semi-realistic illustration style, ultra-clean, 4k, sharp focus.
```

## Corporate Portrait Generation Prompt for Nano Banana Pro

> Fotogerçekçi, minimal portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "reference_usage": {
    "use_reference_for": [
      "pose",
      "framing",
      "camera_angle",
      "lighting_style",
      "background_style",
      "overall_composition"
    ],
    "do_not_copy": [
      "face",
      "facial_structure",
      "identity",
      "celebrity_likeness"
    ]
  },
  "scene": {
    "type": "studio",
    "background": "smooth_neutral_gradient_same_as_reference",
    "lighting": "soft_balanced_professional_studio_lighting_same_as_reference"
  },
  "subject": {
    "identity": "generic_adult_male_not_a_real_person",
    "age_range": "late_20s_to_mid_30s",
    "pose": "upright_head_and_shoulders_pose_same_as_reference",
    "expression": "confident_friendly_smile_similar_intensity",
    "gaze": "direct_eye_contact_with_camera",
    "hair": {
      "style": "short_neatly_groomed",
      "color": "dark_brown_or_or_black"
    },
    "facial_features": "original_unique_face_not_matching_reference"
  },
  "outfit": {
    "type": "formal_business",
    "jacket": "tailored_dark_gray_suit",
    "shirt": "clean_white_dress_shirt",
    "tie": "navy_blue_classic"
  },
  "camera": {
    "framing": "tight_head_and_shoulders",
    "angle": "straight_on_same_as_reference",
    "lens": "85mm_portrait",
    "aperture": "f2.8",
    "depth_of_field": "shallow",
    "focus": "razor_sharp_on_face"
  },
  "style": {
    "look": "photorealistic_high-end_corporate_portrait",
    "skin_texture": "natural_realistic",
    "contrast": "clean_professional",
    "detail_level": "high"
  },
  "negative_prompt": [
    "Cristiano Ronaldo",
    "celebrity",
    "famous person",
    "lookalike",
    "same face as reference",
    "identity match",
    "overly stylized",
    "cartoon",
    "illustration",
    "blur",
    "low quality"
  ]
}
```

## New Chinese Wuxia Style Fashion Shoot Prompt for Nano Banana Pro

> Moda çekimi üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
As a world-class photographer (Ren Hang / Chen Man / Tim Walker / Jimmy Nelson / Steve McCurry), create a new Chinese Wuxia style fashion blockbuster set in a landscape for **{argument name="character description" default="the character in Reference Image 1"}**, showcasing the “New Wuxia Spirit in the Mountains and Rivers.”

Core Principles
Reference Image 1 (100% Retention):

All appearance features: face shape, facial features, age, body type, skin tone
Hairstyle features: strictly follow the actual hairstyle in Reference Image 1

Reference Image 2 (Precise Extraction):

Core style: New Chinese Wuxia fashion blockbuster
Hairstyle: Tied-up style
Clothing: Light-colored loose long gown + polka dot pants + thick-soled boots
Core prop: Gourd tied with a red silk ribbon
Core pose: Standing sideways with hands behind back, leaning against a waterfall
Environment: Giant multi-tiered waterfall + mossy rock wall
Composition: Large scene, small subject
Color tone: Cool cyan-green + light off-white + red accents
Atmosphere: Cold, isolated, Wuxia spirit

I. Character Appearance Restoration (Reference Image 1)
Face shape and features
✅ 100% pixel-level restoration of Reference Image 1

Facial contour, facial width, jawline
Eyes, nose, lips, ears - fully retained
Cheekbone position, facial dimensionality
Skin tone, age features, body type

Hairstyle
✅ Reference Image 1 hairstyle + tied-up treatment
Basic hairstyle:

Fully retain the hairstyle from Reference Image 1

Tied-up treatment (Reference Image 2):

Tied-up style

Hair tied back
Secured with a hairband or hairpin
Possibly on top of the head or back of the neck
Iconic Wuxia style
Conveys a “disciplined heroic feel”

Tied-up style:

High bun or half-bun
Neat and sharp
Possibly with a hair knot
Wuxia demeanor

II. Clothing Design - New Chinese Wuxia (Reference Image 2 Core)
Main clothing - Light-colored loose long gown
✅ Flowing and unrestrained
Gown features:

Color: Light beige, off-white, or light gray
Style:

Loose fit
Long length (past knee or mid-calf)
Chinese stand collar or cross collar
Flowing feel

Material:

Lightweight fabric (cotton linen or silk)
Flowing, draped
Wuxia feel

Details:

Possibly frog buttons
Wide sleeves
Flowing hem

Pants - Polka dot pants
✅ Modern fashion integration
Pants features:

Pattern: Polka dots (circles)

Dark base + light dots
Or light base + dark dots

Style: Loose or slim fit
Function: Modern element integrated into Chinese style

Shoes - Thick-soled boots
✅ Ancient and modern combination
Boots features:

Thick sole design
Black or dark color
Balances ancient style with modern fashion

Symbolic meaning:

Long gown = Traditional Wuxia spirit
Polka dot pants = New Chinese fashion integration
Thick-soled boots = Collision of ancient and modern

III. Core Prop - Gourd tied with a red silk ribbon (Reference Image 2 Core)
Gourd
✅ Chinese Wuxia symbol
Gourd features:

Shape: Traditional gourd shape

Small top, large bottom
Tightened waist

Material:

Natural gourd or ceramic
Rustic texture
Possibly with patterns or textures

Color:

Dark brown, yellowish-brown
Natural tones

Red Silk Ribbon
✅ Vibrant accent
Red ribbon features:

Color: {argument name="ribbon color" default="vivid red"}

High saturation
The only bright color in the image

Tying method:

Tied around the neck or waist of the gourd
Flowing, dynamic
Possibly with tassels

Effect:

Adds dynamism
Vibrant accent
Breaks the cool tone

Holding method:

Holding the gourd
Or lifting the red ribbon
Natural, casual

Symbolic meaning:

Gourd = Symbol of a wandering hero, casualness
Red ribbon = Passion, heroism, dynamism

IV. Core Pose - Standing Sideways with Hands Behind Back (Reference Image 2 Core)
Pose
✅ Isolated relaxation, solitary wandering hero
Standing posture:

Standing sideways

Body angled towards the camera
Not frontal
Shows the side silhouette

Hands behind back (optional)

One or both hands behind the back
The other hand might hold the gourd
Relaxed, composed

Position:

Leaning against a waterfall or rock wall

Standing in front of the waterfall
Standing on a rock
Integrated with the landscape

Head direction:

Sideways or slightly turned towards the camera
Eyes looking into the distance
Or looking straight ahead

Overall temperament:

Isolated, relaxed
"Solitary wandering hero" temperament
Cold, unrestrained

V. Environment Design - Giant Waterfall Landscape (Reference Image 2 Standard)
Core Scene
✅ Giant multi-tiered waterfall + mossy rock wall
Waterfall features:

Giant waterfall

Multi-tiered waterfall
Pouring down from a height
Rapid water flow
Grand, spectacular

Mist pervasive

Mist created by the waterfall
Fills the entire scene
Adds an ethereal feel

Rock wall features:

Mossy rocks

Covered in dark green moss
Hemid, rustic
Uneven texture

Layered rocks

Multi-layered structure
Strong sense of depth

Vegetation:

Green moss
Possibly ferns
Enhances the landscape atmosphere

VI. Composition Design - Large Scene, Small Subject (Reference Image 2 Standard)
Core Composition
✅ Use the grand landscape to highlight the character's isolation
Character proportion:

Small proportion subject

Character occupies 10-20% of the frame
Positioned towards the right or left
Not centered

Waterfall proportion:

Giant background

Waterfall occupies 70-80% of the frame
Visual core
Grand, shocking

Composition effect:

Uses the grand landscape to contrast the character
Reinforces the sense of "isolation"
The hero's smallness and boldness within nature

Layout

Character: Bottom right or bottom left
Waterfall: Occupies most of the frame
Top: Sky or brand text
Bottom: Theme text (optional)

VII. Lighting Design - Cool Diffused Light (Reference Image 2 Core)
Main Light - Natural Cool Tone Light
✅ Cool texture of mountains and rivers
Light source setting:

Light source: Natural light (overcast or forest light)
Light quality: Diffused light, soft light
Color temperature: Cool tone (5500-7000K)
Effect: Cold, misty texture

Lighting Effect
✅ Cool landscape atmosphere
Waterfall lighting:

Cool white light
Misty and hazy water
Clear layers

Character lighting:

Soft and even
Light-colored long gown is bright
Clear silhouette

Overall atmosphere:

Cold, isolated
Ethereal feel of the landscape

VIII. Color Scheme - Cool Cyan-Green + Red Accent (Reference Image 2 Standard)
Main Color Tone
✅ Cool cyan-green + light off-white + red
Color distribution:
Background (Dominant):

Cyan-green (#4A7C78 / #5F9EA0)

Waterfall flow
Mossy rock wall
Vegetation
Cool tone, cold

Clothing:

Light off-white (#F5F5DC / #FAEBD7)

Long gown is bright
Contrasts with cyan-green
Flowing feel

Prop (Accent):

{argument name="accent color" default="vivid red"} (#DC143C / #E60012)

Red ribbon
The only bright color in the image
High saturation 90-100%
Visual focus

Overall color tone:

"Heroic passion hidden within the cold silence of the landscape"
Cool cyan-green 70%
Light off-white 30%
Red accent <5%

Contrast

60-75%
Cool but layered

Saturation

Cyan-green: Medium (40-60%)
Light off-white: Low (20-30%)
Red ribbon: Extremely high (90-100%)

IX. Texture and Post-Processing
Hairstyle Texture
✅ Neat tied-up hair

Hair tied up neatly
Clear hair strands
Disciplined heroic feel

Clothing Texture
✅ Flowing and light

Gown fabric drapes well
Flowing feel
Possibly fluttering in the wind

Prop Texture
✅ Rustic gourd + vibrant red ribbon

Clear gourd texture
Silky sheen of the red ribbon
Flowing dynamics

Environment Texture
✅ Landscape layers

Clear waterfall flow
Misty water haze
Texture of rocks and moss
Hemid texture

Post-Processing
Step 1: Color Grading

Enhance cool cyan-green tones
Lower color temperature to 5500-7000K

Step 2: Red Ribbon Enhancement

Increase red saturation to 90-100%
Becomes the visual focus

Step 3: Mist Effect

Enhance waterfall mist
Increase haziness
Ethereal atmosphere

Step 4: Detail Enhancement

Sharpen the flowing texture of the clothing
Sharpen the gourd texture
Sharpen the waterfall layers

Step 5: Text Overlay (Optional)

Top brand logo
Bottom theme text

Step 6: Film Grain Texture

Slight grain (ISO 400-800)

X. Text Layout (Optional)
Top Brand Logo
"{argument name="brand logo" default="SHANG CHENG SHI"}"

Position: Top center of the frame
Color: White or light color
Font: Simple and modern
```

## Mysterious Portrait with Butterflies

> Fotogerçekçi, minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "subject": {
    "type": "Woman",
    "age": "Young adult",
    "appearance": {
      "hair": {
        "color": "Dark brown",
        "style": "Medium length, with messy bangs",
        "texture": "Wavy"
      },
      "eyes": {
        "color": "Hazel",
        "gaze": "Directly at camera"
      },
      "skin": {
        "texture": "Natural, with freckles and a warm glow",
        "makeup": "Minimal, dewy finish"
      },
      "features": "Full lips, prominent cheekbones"
    },
    "pose": "Portrait, close-up, neutral expression, head slightly tilted"
  },
  "styling": {
    "clothing": {
      "type": "Top",
      "material": "Velvet",
      "color": "Dark burgundy/maroon"
    },
    "accessories": {
      "type": "Butterflies",
      "color": "Dark red with black veining",
      "placement": [
        "One covering the mouth",
        "Two in the hair on the right side",
        "One on the left collarbone"
      ]
    }
  },
  "environment": {
    "type": "Studio",
    "background": "Dark, blurred, muted brown tones",
    "setting": "Indoors, low-key"
  },
  "lighting": {
    "type": "Soft, warm, directional",
    "source": "From the front-left",
    "effect": "Creates gentle shadows, highlights skin texture and butterfly wings"
  },
  "mood": {
    "atmosphere": "Mysterious, serene, slightly melancholic, intimate"
  },
  "photography": {
    "style": "Photorealistic portrait",
    "shot_type": "Close-up",
    "depth_of_field": "Shallow, sharp focus on eyes and butterflies",
    "camera": {
      "type": "DSLR",
      "lens": "85mm portrait lens",
      "aperture": "f/1.8"
    }
  }
}
```

## Modern Fitness Editorial Portrait

> Fotogerçekçi, lüks portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "subject": {
    "gender": "female",
    "skin_tone": "fair with warm undertones",
    "hair": {
      "color": "dirty blonde to light brown with visible roots",
      "style": "high ponytail",
      "texture": "straight with slight flyaways",
      "accessory": "wide pale cream or white fabric headband"
    },
    "face": {
      "eyes": "dark brown, heavy black winged eyeliner, defined lashes, groomed arched brows, direct gaze over left shoulder",
      "nose": "straight bridge with button tip",
      "lips": "natural mauve-pink matte lipstick, full, slightly parted, serious sultry expression",
      "skin": "smooth complexion with contoured cheekbones",
      "ears": "left ear visible with small gold hoop earrings"
    },
    "hands": {
      "right": "index finger against lips in a shush gesture, long dark almond nails, faint line-art tattoo on inner forearm",
      "left": "palm resting on gym wall or machine surface, matching dark nails"
    },
    "apparel": {
      "top": "light {argument name="top color" default="sage green"} ribbed sports bra with thin straps",
      "bottom": "dark {argument name="bottom color" default="forest green"} high-waisted athletic shorts",
      "accessories": "white wireless earbud in left ear"
    },
    "pose": "standing with back to camera, head sharply turned left to face the camera"
  },
  "environment": {
    "location": "modern high-end gym",
    "design": "black and red color theme, matte black surfaces, red accent lighting",
    "equipment": "modern gym machines with black metal frames and red details",
    "floor": "dark rubber gym flooring"
  },
  "technical": {
    "aspect_ratio": "9:16",
    "lighting": "overhead gym lighting with subtle red accents, realistic highlights on skin and hair",
    "camera": "eye-level shot from behind, cinematic realism",
    "style": "photorealistic modern fitness editorial, clean and sharp"
  }
}
```

## High-Fashion Editorial Portrait with Grillz and Forced Perspective

> Fotogerçekçi, sinematik moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
16:9 aspect ratio, cinematic orientation. High-fashion editorial studio portrait with a bold, luxurious edge. A female model with long wavy {argument name="hair color" default="copper-red"} hair and pale flawless skin leans forward, smiling confidently to clearly reveal a full set of sparkling diamond grillz on her teeth. One hand in a semi-transparent black glove reaches towards the camera lens, creating significant depth; the hand is slightly blurred, while her face and the grillz are in sharp focus. She wears a black corset-style bodysuit, sheer black tights, and is impeccably styled with tall, futuristic 3D-printed black rubber boots resembling Balenciaga sculptures. Soft directional studio lighting with gentle highlights and subtle sculpting shadows; professional studio equipment (softbox) is visible at the frame's edge. Clean, minimal light neutral studio background. Ultra-realistic, 8k resolution, Vogue-style composition, modern and confident aesthetic.
```

## Vintage 70s Desert Highway 3x3 Grid Collage

> Retro kolaj üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "Objective": "Create a 3x3 grid photo collage with vintage 70s film aesthetics",
  "FaceReference": {"Mode": "Strict face preservation", "Instruction": "Use uploaded reference for exact facial features", "Consistency": "Face identical across all nine frames"},
  "GridComposition": {"Layout": "3x3 grid", "PoseVariety": ["Leaning on vintage car", "Cigarette prop pose", "Sunglasses reflection", "Hitchhiking gesture", "Sitting on car hood", "Wind in hair", "Through car window", "Walking empty road", "Polaroid candid"]},
  "PersonaDetails": {"Subject": {"Type": "Same as reference", "Wardrobe": "Vintage denim jacket, band tee, high-waisted flares, aviators", "OverallPresence": "Retro cool, free spirit"}},
  "Environment": {"Setting": "Desert highway, vintage car", "Background": "Open road, blue sky, retro signage", "Lighting": {"Style": "Natural harsh sunlight", "Quality": "Film grain, light leaks"}},
  "ImageQuality": {"Resolution": "Kodak Portra 400 emulation", "Aesthetic": "70s road trip editorial"},
  "NegativePrompt": ["digital sharpness", "modern elements", "different face", "altered facial features"],
  "ResponseFormat": {"Layout": "3x3 grid", "AspectRatio": "1:1"}
}
```

## Red Carpet Celebrity Portrait

> Fotogerçekçi, lüks portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_prompt_structure": {
    "subject": {
      "demographics": " female celebrity 
      "hair": "Shoulder-length textured bob, dark black roots to honey blonde waves, tousled style",
      "face": "Symmetrical features, blue eyes with winged eyeliner, groomed brows, fair skin with visible texture and pores, nude glossy lips, soft rosy blush",
      "pose": "Standing front-facing, head slightly turned to the left, direct eye contact, arms relaxed by sides",
      "expression": "Poised, confident, soft glare, elegant"
    },
    "fashion": {
      "garment": "Pale ice-blue custom satin gown open on a toned leg with fishnets",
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
      "background": "Dark navy or black press wall with white repeated logos (partially visible text like 'KeorUnreal'), shallow depth of field (bokeh) to isolate subject"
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
        "Cinematic lighting",
        "Masterpiece" Ratio 3.4 change the girl to {argument name="celebrity name" default="Megan Fox"} and the dress color should be {argument name="dress color" default="red"}
      ]
    }
  }
}
```

## High-Fashion Urban Gangster Editorial Portrait

> Sinematik, minimal moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "type": "High-fashion urban editorial portrait",
  "aspect_ratio": "16:9",
  "shot": "Cinematic medium close-up, 50mm lens, ARRI Alexa LF look, static camera, eye-level, symmetrical framing, slight head tilt",
  "subject": "A modern urban gangster woman in a luxury fashion editorial. She subtly smiles, revealing diamond-encrusted grillz that catch the studio light. Her face is elegant and powerful, with special emphasis on a refined, well-defined nose as a signature feature. Skin is luminous, ultra-detailed, and realistic with visible micropores, microhairs, subsurface scattering, and natural highlights.",
  "pose": "Facing forward, chin slightly raised, one hand near the face in a confident, controlled gesture",
  "hair": "Sleek dark hair styled back with a polished editorial wet finish",
  "wardrobe": {
    "top": "Biker-inspired cropped jacket worn as a top, abdomen exposed, intense red with vinotinto undertones, luxury fabric featuring a subtle banana emoji pattern",
    "pants": "High-waisted baggy pants with tailored luxury streetwear fit",
    "gloves": "High-fashion motorcycle gloves, fingerless, leather and technical fabric",
    "accessories": ["Diamond grillz", "Gold hoop earrings", "Minimal metallic nose accent"]
  },
  "scene": "Professional fashion photography studio with pure white seamless background, no props, no distractions",
  "lighting": "High-key studio lighting, soft frontal key light, controlled fill, even skin tones, subtle specular highlights on lips, grillz, and nose",
  "mood": "Luxury, urban authority, modern femininity, confident fashion editorial",
  "color_palette": "Red and vinotinto dominant, neutral skin tones, gold and diamond accents",
  "style": "Photorealistic, magazine-quality fashion photography, clean, polished, contemporary"
}
```

## Elegant Backless Dress Portrait on Modern Staircase

> Minimal, lüks portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "scene": {
    "location": "modern indoor staircase",
    "materials": ["white marble stairs", "smooth light-colored walls"],
    "interior_style": "minimalist, modern luxury",
    "background_elements": [
      "floating console table",
      "warm table lamp with soft glow",
      "clean architectural lines"
    ]
  },
  "pose": {
    "body_position": "seated sideways on stairs",
    "orientation": "back facing camera, torso slightly twisted",
    "head_position": "head turned over shoulder, downward gaze",
    "posture": "relaxed yet elegant, subtly seductive"
  },
  "outfit": {
    "dress_type": "long {argument name="dress color" default="black"} backless evening dress",
    "design": "open back with thin criss-cross straps",
    "details": [
      "butterfly-shaped lace accents on back",
      "multiple thin strings creating geometric lines",
      "floor-length silhouette"
    ],
    "style_vibe": "elegant, sensual, minimal"
  },
  "framing": {
    "shot_type": "full body",
    "camera_angle": "slightly elevated, behind and to the side",
    "composition": "subject centered on staircase lines",
    "aspect_ratio": "4:5"
  },
  "lighting": {
    "type": "soft indoor lighting",
    "color_temperature": "warm-neutral",
    "highlights": "gentle highlights on skin and fabric",
    "shadows": "soft, natural shadows enhancing contours"
  },
  "mood": {
    "atmosphere": "intimate, calm, luxurious",
    "emotion": "quiet confidence with subtle allure"
  },
  "photography_style": {
    "realism": "editorial realism",
    "processing": "clean, natural tones, no overprocessing",
    "detail_level": "high fabric and skin texture clarity"
  },
  "negative_prompt": [
    "cropped body",
    "half body",
    "distorted anatomy",
    "extra limbs",
    "overexposed lighting",
    "harsh shadows",
    "low resolution",
    "cartoonish style",
    "exaggerated proportions"
  ]
}
```

## Ultra-Cinematic Beverage Advertising Shot

> Sinematik, fütüristik yemek görseli üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Ultra-cinematic beverage advertising shot of a sparkling lime soda can, captured from a low three-quarter angle with the camera positioned slightly below the product for a heroic, powerful perspective; the can appears partially torn open as vivid lime wedges explode outward in slow motion, frozen mid-air with high-energy splashes of neon-green liquid and micro droplets; intense backlighting makes the citrus flesh glow translucently while sharp rim light outlines
```

## Exploding food photography prompt for Nano Banana Pro

> Minimal yemek görseli üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Create a professional exploding food photography with ingredients using this prompt 👇
```

## Glamorous Birthday Fashion Portrait

> Sinematik, retro moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt": "A glamorous birthday-themed fashion portrait of a confident young woman posing in an elegant dressing room. She has long, wavy platinum-blonde hair cascading over her shoulders and detailed tattoos covering her arms and legs. She wears a black sequined bodysuit with fringe detailing and sheer stockings, styled for a sultry, high-fashion look. She leans against a vintage wooden vanity with a large ornate gold-framed mirror behind her, reflecting soft studio lights. Her expression is calm, powerful, and self-assured. Lighting is warm and cinematic, with soft highlights and gentle shadows that accentuate skin texture, sequins, and hair. The atmosphere feels intimate, luxurious, and celebratory, like a private birthday photoshoot backstage.",
  "style": [
    "glamour photography",
    "high-fashion editorial",
    "luxury aesthetic",
    "birthday celebration"
  ],
  "lighting": [
    "warm studio lighting",
    "cinematic shadows",
    "soft highlights",
    "vanity mirror lights"
  ],
  "camera": {
    "shot_type": "three-quarter body portrait",
    "angle": "eye-level",
    "lens": "85mm",
    "depth_of_field": "shallow",
    "focus": "sharp subject, soft background"
  },
  "environment": {
    "location": "vintage dressing room",
    "background_elements": [
      "ornate gold mirror",
      "wooden vanity",
      "studio light reflections"
    ],
    "atmosphere": "intimate, elegant, celebratory"
  },
  "quality": [
    "ultra-high resolution",
    "editorial magazine quality",
    "photorealistic",
    "fine detail"
  ],
  "mood": [
    "confident",
    "glamorous",
    "sensual",
    "celebratory"
  ]
}
```

## Flash Photography Evening Gown Portrait at Sunset

> Fotogerçekçi portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "subject": {
    "appearance": {
      "gender": "Female",
      "age": "Young adult",
      "hair": "Long, straight, dark brunette, parted in the middle, falling over back",
      "skin": "Natural fair, glowing complexion",
      "makeup": "Glamorous evening look, contoured cheeks, glossy mauve lips, winged eyeliner, defined brows"
    },
    "clothing": {
      "item": "Evening gown",
      "material": "Satin or silk",
      "color": "Emerald green",
      "fit": "Form-fitting, backless or low back",
      "details": "Reflective sheen, fabric ripples around the waist and hips"
    },
    "pose": {
      "stance": "Standing, body turned away from camera in 3/4 profile view",
      "head": "Turned over left shoulder looking directly at lens",
      "arms": "Left arm resting on railing, right hand holding a cocktail glass up near shoulder level",
      "expression": "Sultry, confident, relaxed"
    }
  },
  "environment": {
    "setting": "Upscale cliffside restaurant or rooftop bar terrace",
    "time": "Blue hour/Sunset (dusk)",
    "background_elements": {
      "ocean": "Vast dark blue water, white foam crashing on rocks below",
      "sky": "Gradient of soft purple, orange, and blue",
      "structures": "Glass safety railing with metallic handrail, blurred dining tables with warm yellow lamps in distance"
    }
  },
  "props": {
    "drink": "Cocktail in a coupe glass",
    "garnish": "Green herb garnish (rosemary or mint)",
    "liquid_color": "Yellow/Amber"
  },
  "lighting": {
    "style": "Direct on-camera flash combined with ambient natural light",
    "effect": "Subject is brightly illuminated with high contrast against a dimmer, softer background; highlights on the satin dress and skin; catchlights in eyes"
  },
  "camera": {
    "type": "DSLR or High-end Mirrorless",
    "lens": "35mm or 50mm prime lens",
    "aperture": "f/2.8 (shallow depth of field to blur background lights)",
    "shutter_speed": "Sync speed for flash capture",
    "iso": "400-800",
    "perspective": "Eye-level"
  },
  "photorealism_tags": [
    "8k resolution",
    "hyper-realistic skin texture",
    "ray-traced reflections",
    "physically based rendering",
    "volumetric lighting",
    "flash photography aesthetic",
    "candid celebrity style",
    "sharp focus"
  ]
}
```

## Clay Velocity Product Ad

> Minimal, retro afiş üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Create a square, caricature-style product advertisement for {argument name="brand name" default="Brand Name"} in a surreal clay-sculpted + retro poster aesthetic, as if the product were hand-molded and frozen mid-motion. Exaggerate form and proportion to dramatize its core traits—speed, power, durability, intelligence, and creativity—using tactile textures, bold silhouettes, and playful distortion. Embed distinct symbolic elements directly into the scene to represent each trait through material, motion, or interaction (no repeated or generic symbols). Shape the color palette, lighting, and visual rhythm to reflect {argument name="brand name 2" default="Brand Name"}’s personality. Add a witty or poetic tagline at the top in the brand’s voice. Place a minimal, styled {argument name="brand name 3" default="Brand Name"} logo at the bottom
```

## Vogue-esque High-Fashion Portrait with Forced Perspective

> Sinematik, minimal moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_prompt": {
    "subject": {
      "description": "Young woman with long, voluminous, wavy {argument name="hair color" default="bright red"} hair parting in the middle.",
      "features": {
        "skin_tone": "Pale porcelain skin with realistic texture and natural pores.",
        "eyes": "Light blue eyes, intense and direct gaze.",
        "expression": "Neutral to slightly parted lips, confident and dramatic look."
      }
    },
    "apparel": {
      "outfit": "Black strapless corset bodysuit with structural boning detail.",
      "accessories": [
        "Sheer black opera-length gloves",
        "Sheer black tights"
      ],
      "styling": "High-fashion editorial aesthetic, monochromatic black outfit against light background."
    },
    "pose": {
      "type": "Dynamic crouching or kneeling stance.",
      "action": "Leaning forward towards the camera.",
      "perspective_play": "Right hand reaching out dramatically towards the camera lens, creating extreme foreshortening and depth.",
      "focus": "Face is in sharp focus while the reaching hand is slightly blurred due to depth of field."
    },
    "environment": {
      "setting": "Professional minimalist photo studio.",
      "background": "Clean white cyclorama or seamless paper background.",
      "props": "Corner of a large professional softbox light visible in the top left frame."
    },
    "lighting": {
      "type": "Soft diffused studio lighting.",
      "quality": "Even illumination on the face, gentle highlights on hair, soft shadows to accentuate the corset structure.",
      "shadows": "Natural contact shadows on the floor."
    },
    "camera_settings": {
      "style": "Wide-angle macro shot.",
      "perspective": "Forced perspective.",
      "depth_of_field": "Shallow depth of field (bokeh on foreground hand).",
      "resolution": "8k, RAW photo.",
      "details": "Ultra-sharp focus on eyes and lips."
    },
    "mood": "Cinematic, intense, bold, fashion-forward, vogue-esque."
  }
}
```

## Anthropomorphic Potato Chips Diving into Cheese Sauce

> Fotogerçekçi, minimal görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Vertical snack advertising visual with playful anthropomorphic tone. At the top, golden Lay’s potato chips arranged in a neat vertical queue, each chip posed like a diver on a diving platform, some slightly bent forward, some mid-tilt, suggesting preparation and focus before jumping. Below them, thick molten cheese flowing downward, glossy and stretchy, forming a rich cheese lava pool at the bottom. Several chips are frozen mid-air in clean diving poses, angled downward like synchronized divers, capturing a precise pre-splash moment. Warm yellow and cheese-orange gradient background, studio advertising lighting, soft highlights, refined shadows. Strong central axis composition, clear visual hierarchy. Minimalist graphic layout, fun yet premium commercial food photography aesthetic, ultra-detailed textures, hyper-realistic, 8K resolution.
```

## Stone-Carved Pet Statue on Workbench

> Sinematik görsel üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
A tiny stone-carved statue of {argument name="subject" default="image given"}, with chisel marks and uneven surfaces, sitting on a sculptor’s workbench. Stone dust, small chisels, and directional warm light emphasizing texture and form. Cinematic realism. 1080×1080.
```

## Surreal Commercial Photography: Woman in Giant French Fry Carton

> Minimal, lüks fantastik sahne üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt": "young western woman with long blonde hair sitting playfully inside a giant red french fry carton, surrounded by oversized golden-brown fries, some fries floating in the air, she is wearing a textured red sweater and beige trousers with yellow sneakers, cheerful expression, bright yellow studio background, surreal commercial photography style, high saturation, sharp focus, clean composition, 8k resolution, professional lighting",
  "negative_prompt": "low quality, blurry, distorted face, bad anatomy, extra limbs, dull colors, messy background, text, watermark, grainy, realistic size fries",
  "aspect_ratio": "3:4",
  "style": "surreal commercial photography",
  "lighting": "vibrant studio lighting with soft shadows",
  "camera": "eye-level medium shot, 50mm lens",
  "quality_tags": "masterpiece, ultra-detailed, high-end commercial aesthetic"
}
```

## Dua Lipa Style Photo Set Generation Prompt

> Fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "meta": {
    "image_quality": "High",
    "image_type": "Photo Set",
    "aspect_ratio": "4:5",
    "frame_count": 4
  },

  "global_context": {
    "scene_description": "Outdoor suburban street corner with a curved sidewalk, grass lawn, parked cars, and residential houses in the background. Large green trees frame the scene. A visible street sign and bus stop sign appear behind the subject.",
    "time_of_day": "Golden hour (late afternoon / early evening)",
    "weather_atmosphere": "Clear skies, warm sunlight",
    "lighting": {
      "source": "Natural sunlight",
      "direction": "Low-angle side/front lighting",
      "quality": "Warm and soft",
      "color_temp": "Golden warm tones"
    }
  },

  "composition": {
    "camera_angle": "Eye-level",
    "framing": "Full-body to three-quarter body framing depending on pose",
    "depth_of_field": "Medium (subject sharp, background slightly softened)",
    "series_layout": "Four-pose grid showing different stances and expressions"
  },

  "subject": {
    "appearance": {
      "gender_presentation": "Female",
      "hair": {
        "color": "{argument name="hair color" default="Platinum blonde"}",
        "style": "Long, loose, softly waved",
        "part": "Center part"
      },
      "skin_tone": "Fair with warm sunlit highlights",
      "physique": "Athletic, toned"
    },

    "clothing": {
      "top": {
        "type": "Sports bra",
        "color": "White",
        "fit": "Fitted, supportive",
        "brand_marking": "Small black logo on chest"
      },
      "bottom": {
        "type": "Athletic shorts",
        "color": "Black",
        "waistband_text": "NIKE PRO",
        "fit": "High-waisted, form-fitting"
      },
      "footwear": {
        "type": "Athletic sneakers",
        "color": "White"
      }
    },

    "poses": [
      {
        "pose_id": "pose_01",
        "body_position": "Standing upright",
        "arms": "Relaxed at sides",
        "expression": "Neutral-confident",
        "gaze": "Direct eye contact with camera"
      },
      {
        "pose_id": "pose_02",
        "body_position": "Standing with hands on hips",
        "arms": "Bent, hands resting on waist",
        "expression": "Focused, confident",
        "gaze": "Looking off to the side"
      },
      {
        "pose_id": "pose_03",
        "body_position": "Kneeling on both knees",
        "arms": "Hands resting on thighs",
        "expression": "Relaxed, slightly playful",
        "gaze": "Looking toward camera"
      },
      {
        "pose_id": "pose_04",
        "body_position": "One knee down, one knee up",
        "arms": "Hands resting naturally",
        "expression": "Soft smile, confident",
        "gaze": "Direct eye contact with camera"
      }
    ],

    "position_in_frame": "Center",
    "prominence": "Foreground"
  },

  "background_elements": [
    "Curved sidewalk",
    "Grass lawn",
    "Residential houses",
    "Parked cars",
    "Street sign",
    "Bus stop sign"]
}
```

## Ultra-realistic Fitness Photography of Sydney Sweeney

> Fotogerçekçi, sinematik fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt": "A fit young woman doing a deep forward lunge stretch on green grass in a quiet suburban neighborhood during golden hour. She is wearing a white sports bra, black Nike Pro shorts, and white athletic sneakers. Side profile pose with one knee bent forward and the other leg extended back, hands resting lightly on the front knee. Blonde hair tied back in a ponytail, natural smile, athletic toned body. Warm sunlight casting soft shadows, clear blue sky, leafy trees, residential houses, parked cars, sidewalk and street signs in background. Ultra-realistic photography, natural skin texture, sharp focus, DSLR quality, shallow depth of field, cinematic lighting, 8K resolution, high detail, lifestyle fitness photography."
,
  "negative_prompt": "blurry, low resolution, extra limbs, bad anatomy, distorted body, overexposed, underexposed, artificial skin, cartoon, illustration, painting, watermark, text, logo distortion",
  "settings": {
    "style": "photorealistic",
    "lighting": "golden hour natural sunlight",
    "camera": "DSLR, 50mm lens",
    "depth_of_field": "shallow",
    "resolution": "8K",
    "quality": "ultra high",
    "composition": "rule of thirds, side profile"
  }
}
```

## Hyperrealistic Mediterranean Lifestyle Portrait

> Fotogerçekçi, lüks portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_type": "Hyperrealistic Lifestyle Portraiture",
  "meta": {
    "aspect_ratio": "4:5 (Portrait Orientation)",
    "quality": "16k UHD, Extreme Textural Fidelity",
    "camera": "Simulated High-end Mirrorless Camera Aesthetic",
    "resolution": "Ultra-High Definition",
    "lens": "50mm Prime Lens Equivalent",
    "style": "Authentic, Social-Media Optimized Lifestyle Photography"
  },
  "scene": {
    "location": "Upscale Mediterranean Beach Club / Open-Air Restaurant",
    "environment": "Busy, sun-drenched, semi-open outdoor pavilion with woven reed/raffia ceiling structure",
    "time": "Midday or Early Afternoon",
    "atmosphere": "Warm, cheerful, relaxed luxury vacation culture"
  },
  "camera_perspective": {
    "pov": "Medium Shot (Upper Torso to Mid-chest)",
    "angle": "Eye-level",
    "framing": "Asymmetrically framed, subject centered slightly to the left",
    "lens_effect": "Shallow Depth of Field (Shallow DOF), extremely creamy and soft background Bokeh",
    "focus_priority": "Perfect sharpness on the eyes and front upper torso",
    "phone_visibility": "None (Aesthetic Simulation)"
  },
  "subject": {
    "gender": "Female",
    "age": "Mid-twenties (24-26)",
    "ethnicity": "Mediterranean Appearance",
    "body": {
      "type": "Slender/Fit",
      "skin": "Slightly tanned, healthy, luminous texture"
    },
    "pose": {
      "position": "Seated (in a bright Rattan/Wicker chair)",
      "stance": "Frontal, slightly angled to the right",
      "upper_body": "Relaxed and open",
      "lower_body": "Seated",
      "arms": "Left hand holds a long-stemmed glass with cocktail; Right hand spontaneously raised/lifted to shoulder height, index finger slightly angled",
      "shoulders": "Relaxed, visible",
      "energy": "Spontaneous and lively"
    },
    "expression": {
      "eyes": "Wide, expressive, focused",
      "gaze": "Directly into the camera",
      "mouth": "Wide, radiant, authentic smile (showing upper and lower teeth)",
      "face_vibe": "Joyful and confident"
    },
    "hair": {
      "color": "Dark, rich brown",
      "style": "Loose, naturally flowing over the shoulders",
      "behavior": "Glossy and slightly tousled"
    },
    "outfit": {
      "top": {
        "type": "Short Cover-up Dress",
        "pattern": "Open-weave, net-like structure",
        "colors": [
          "{argument name="color 1" default="Soft Pastel Yellow"}",
          "Pale Lime Yellow"
        ],
        "fabric": "Crochet Knit",
        "cut_details": "Fine spaghetti straps, slightly sheer",
        "fit": "Loose and airy",
        "support": "Implied bikini underneath"
      },
      "bottom": {
        "type": "Short Dress"
      }
    },
    "accessories": {
      "jewelry": [
        "Two intertwined, chunky gold chain necklaces (layered, tight to the neck)",
        "Matching oval gold hoop earrings"
      ],
      "nails": "Natural or subtle neutral polish",
      "other": "Bright yellow eve"
    }
  }
}
```

## Soft Glam Executive Portrait with Identity Preservation

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt": "Use the uploaded photo STRICTLY as the facial identity reference. Preserve the same woman exactly — no change to facial structure, age, skin tone, or defining features.\n\nCreate a cinematic 9:16 vertical ultra-realistic executive portrait of a confident, modern professional woman standing on a contemporary city terrace beside a sleek reflective glass wall. The background features softly blurred blue-gray skyscrapers, creating a refined corporate-luxury atmosphere.\n\nLighting is soft glam and flattering: diffused natural daylight combined with subtle fill light, creating smooth highlights, gentle shadows, and luminous yet realistic skin texture. The mood is calm, powerful, and elegant.\n\nStyling & outfit:\n• Tailored {argument name="blouse color" default="deep red or ivory"} silk blouse with a clean neckline\n• High-waisted black tailored trousers with a sharp executive silhouette\n• Minimal black leather belt with polished metal buckle\n• Elegant silver or rose-gold wristwatch\n\nHair & makeup:\n• Neatly styled hair (soft waves or sleek low ponytail)\n• Soft glam makeup: natural base, subtle contour, neutral eyes, defined brows, nude or soft rose lips\n\nPose & body language:\n• Upright, confident posture\n• One hand lightly resting in the trouser pocket\n• Other arm relaxed by the side\n• Eye-level medium shot with composed, leadership-focused expression\n\nCamera & quality:\nFull-frame cinematic look, 35–50mm lens, f/2.0, ISO 100–300, 5400K white balance. Ultra-clean cinematic realism, premium editorial finish, shallow depth of field, sharp subject focus, professional executive photography, 4K–8K quality.",
  "negative_prompt": "face change, identity alteration, heavy glamour makeup, exaggerated posing, cartoon, CGI, illustration, plastic skin, over-retouching, distortion, blur, low resolution, watermark, logo, text, harsh lighting"
}
```

## Photorealistic Soft Girl Aesthetic Fashion Shot

> Fotogerçekçi, retro moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_data": {
    "subject": {
      "description": "Young woman, full body shot, low angle perspective",
      "features": "Platinum blonde long wavy hair, fair skin, wearing a light blue fabric headband, looking slightly upward and away from camera",
      "pose": "Standing confidently with legs shoulder-width apart, one hand holding a handbag down by the side, relaxed posture"
    },
    "outfit": {
      "top": "White lace corset-style camisole with ruffled front and tie detail",
      "outerwear": "Light pastel blue chunky cable-knit cardigan, long sleeves, unbuttoned",
      "bottoms": "Light wash wide-leg blue denim jeans, high waisted, relaxed fit",
      "footwear": "White retro sneakers with light blue stripes (Adidas Samba style) and gum soles"
    },
    "accessories": {
      "jewelry": "Layered silver necklaces with a star pendant, silver bracelet",
      "bag": "Light blue shoulder bag with a monochromatic floral pattern and a silver chain strap"
    },
    "environment": {
      "setting": "Outdoor garden entrance, daytime",
      "background": "Black metal arched gate completely framed by lush green ivy and climbing vines",
      "ground": "Concrete or stone pathway"
    },
    "technical_specs": {
      "lighting": "Natural daylight, soft sun, clear sky",
      "style": "Photorealistic, fashion photography, influencer aesthetic, soft girl aesthetic, pastel color palette",
      "camera": "High resolution, 8k, sharp focus on subject, slight depth of field",
      "aspect_ratio": "9:16"
    }
  },
  "flat_prompt": "Photorealistic full body shot of a young woman with platinum blonde wavy hair and a blue headband, standing in front of an ivy-covered black iron garden gate. She is wearing a pastel blue chunky cable-knit cardigan, a white lace ruffled corset top, light wash wide-leg jeans, and white sneakers with blue stripes. She holds a light blue floral shoulder bag with a silver chain. Low angle perspective, natural daylight, soft pastel aesthetic, high definition, 8k resolution, fashion photography."
}
```

## Hyper-realistic Street Fashion Portrait with Identity Preservation

> Fotogerçekçi, sinematik moda çekimi üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Subject: A stylish man [100% real face from uploaded image ] with messy dark hair and a broomed beard, wearing dark sunglasses. He exudes a cool, vintage-inspired street fashion vibe.
Outfit: A full denim-on-denim ensemble. He is wearing a blue denim button-down shirt with sleeves rolled up to the elbows, tucked into high-waisted, wide-leg blue denim jeans. A brown leather belt cinches the waist. A white undershirt is slightly visible at the neckline. 
He wears chunky black leather boots.
Accessories: He holds a rectangular brown leather satchel/clutch bag in his left hand by its strap. He wears a classic wristwatch on his left wrist.
Pose: Standing confidently on a paved walkway, with his right hand resting on his hip and his left arm relaxed by his side holding the bag.
Background: An elegant urban exterior featuring a stone building facade with large, classic arched windows and beige/brown brickwork. Sunlight casts natural, sharp shadows on the ground, indicating a bright daytime setting.
Technical Specifications: 8k resolution, hyper-realistic, cinematic lighting, shot on 35mm film, incredibly detailed textures (denim fabric, leather grain, stone texture), depth of field, sharp focus, photorealistic street style photography, fashion editorial look.
```

## Luxury Golden Hour Infinity Pool Portrait

> Fotogerçekçi, lüks portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "meta": {
    "aspect_ratio": "4:5",
    "quality": "ultra_photorealistic",
    "resolution": "8k",
    "camera": "DSLR camera",
    "lens": "Wide-angle lens",
    "style": "Luxury lifestyle photography at golden hour",
    "composition": "Medium shot of a woman standing by an infinity pool, looking away towards the ocean sunset."
  },
  "scene": {
    "location": "Terrace of a luxury villa overlooking the ocean",
    "environment": [
      "Infinity pool with reflections of the sunset",
      "Glass railing along the terrace edge",
      "Palm trees and Mediterranean-style architecture of the villa and surrounding houses",
      "Vast ocean and coastline under a clear sky"
    ],
    "time": "Golden hour (sunset)",
    "atmosphere": "Luxurious, warm, serene, sun-drenched"
  },
  "lighting": {
    "type": "Natural sunlight",
    "source": "Setting sun positioned low on the horizon",
    "effect": "Warm, golden light creating long shadows, highlighting the subject's wet skin and hair, casting a warm glow on the water and architecture."
  },
  "subject": {
    "identity": "A woman with wet, {argument name="hair color" default="platinum blonde"} hair, looking off to the side.",
    "body": {
      "pose": "Standing by the glass railing, one hand resting on it, looking out at the view.",
      "physique": "Slender, toned build with tanned skin"
    },
    "outfit": {
      "clothing": "{argument name="bikini color" default="Red"} string bikini with gold ring details on the top and bottom.",
      "accessories": "Multiple gold bangles and a watch on her left wrist."
    }
  },
  "realism_focus": {
    "textures": "Wet strands of hair, water droplets on tanned skin, fabric of the bikini, reflective water surface, glass railing, stone terrace tiles",
    "imperfections": "Realistic skin texture, water ripples, slight lens flare from the sun"
  }
}
```

## Fashion Editorial Portrait Prompt (Duplicate) for Nano Banana Pro

> Fotogerçekçi, sinematik moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
/imagine prompt: beautiful 20 year old woman, delicate symmetrical face, large striking light blue-green eyes, full natural lips, subtle natural makeup, long straight chestnut brown hair with soft highlights, slim toned hourglass figure small waist, wearing tight fitted maroon burgundy ribbed long-sleeve crop top with shoulder cut-outs and integrated choker neck detail, high-waisted dark grey distressed mom jeans, sitting casually on the floor in a modern clothing boutique fitting room, holding and pulling long maroon fabric ribbon strap behind her neck and shoulders, flirty seductive yet innocent expression, soft natural indoor boutique lighting with gentle rim light and subtle fill, detailed realistic skin texture pores subtle freckles imperfections, fashion editorial photorealistic portrait, sharp focus crystal clear hyperdetailed, shot on Canon EOS R5 85mm lens f/1.8 shallow depth of field cinematic bokeh, professional color grading filmic --ar 3:4 --v 7 --stylize 220 --q 2 --style raw --chaos 20 --weird 150 --no text logo watermark --p (if personalized: add --p yourcodehere for your style profile)
```

## Red Carpet Gown Portrait with Technical Specs

> Fotogerçekçi, minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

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
        "Cinematic lighting",
        "Masterpiece" Ratio 3.4 change the girl to {argument name="celebrity name" default="Ana de Armas"} and the dress color should be {argument name="dress color" default="red"}
      ]
    }
  }
}
```

## Ultra-realistic Glamour Portrait with Extreme Skin Detail

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "meta": {
    "type": "Ultra-realistic glamour portrait",
    "aspect_ratio": "5:6",
    "constraints": "Strict identity preservation"
  },
  "subject": {
    "demographic": "adult woman",
    "pose": [
      "close-up",
      "head slightly tilted",
      "hand near face"
    ],
    "outfit": [
      "sparkling corset",
      "sheer glitter gloves"
    ],
    "makeup": [
      "glowing skin",
      "glossy lips",
      "luminous highlighter",
      "defined eyes"
    ]
  },
  "technical_details": {
    "lighting": [
      "directional cinematic light",
      "dramatic highlights",
      "fashion magazine quality"
    ],
    "texture_quality": [
      "Delicate skin texture",
      "Subsurface scattering",
      "oily sheen",
      "natural skin highlights",
      "soft facial wrinkles",
      "T-zone shine",
      "Micropores and microhairs",
      "High-quality epidermal details",
      "Extremely detailed skin surface with micro-reflections"
    ]
  },
  "atmosphere": {
    "mood": [
      "luxury",
      "confidence",
      "high-end sensuality"
    ]
  }
}
```

## Photorealistic Soft Girl Aesthetic Fashion Shot (Duplicate)

> Fotogerçekçi, retro moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_data": {
    "subject": {
      "description": "Young woman, full body shot, low angle perspective",
      "features": "Platinum blonde long wavy hair, fair skin, wearing a light blue fabric headband, looking slightly upward and away from camera",
      "pose": "Standing confidently with legs shoulder-width apart, one hand holding a handbag down by the side, relaxed posture"
    },
    "outfit": {
      "top": "White lace corset-style camisole with ruffled front and tie detail",
      "outerwear": "Light pastel blue chunky cable-knit cardigan, long sleeves, unbuttoned",
      "bottoms": "Light wash wide-leg blue denim jeans, high waisted, relaxed fit",
      "footwear": "White retro sneakers with light blue stripes (Adidas Samba style) and gum soles"
    },
    "accessories": {
      "jewelry": "Layered silver necklaces with a star pendant, silver bracelet",
      "bag": "Light blue shoulder bag with a monochromatic floral pattern and a silver chain strap"
    },
    "environment": {
      "setting": "Outdoor garden entrance, daytime",
      "background": "Black metal arched gate completely framed by lush green ivy and climbing vines",
      "ground": "Concrete or stone pathway"
    },
    "technical_specs": {
      "lighting": "Natural daylight, soft sun, clear sky",
      "style": "Photorealistic, fashion photography, influencer aesthetic, soft girl aesthetic, pastel color palette",
      "camera": "High resolution, 8k, sharp focus on subject, slight depth of field",
      "aspect_ratio": "9:16"
    }
  },
  "flat_prompt": "Photorealistic full body shot of a young woman with platinum blonde wavy hair and a blue headband, standing in front of an ivy-covered black iron garden gate. She is wearing a pastel blue chunky cable-knit cardigan, a white lace ruffled corset top, light wash wide-leg jeans, and white sneakers with blue stripes. She holds a light blue floral shoulder bag with a silver chain. Low angle perspective, natural daylight, soft pastel aesthetic, high definition, 8k resolution, fashion photography."
}
```

## Monochrome Billie Eilish Luxury Editorial Prompt for Nano Banana Pro

> Sinematik, minimal fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "project_metadata": {
    "title": "Billie Eilish Luxury Editorial",
    "format": "Cinematic Fashion Portrait",
    "output_quality": "High-End Magazine Cover",
    "aspect_ratio": "3:4"
  },
  "scene_global_settings": {
    "color_profile": {
      "mode": "Pure Monochrome",
      "toning": "Film-grade Black & White",
      "chroma_shift": 0,
      "color_contamination": false
    },
    "atmosphere": {
      "mood": "Moody, Intimate, Powerful",
      "energy": "Luxury fashion house",
      "vibe": "Quiet intensity / minimalism"
    }
  },
  "subject_specifications": {
    "identity": {
      "name": "Billie Eilish",
      "age_group": "Adult",
      "likeness_fidelity": 1.0
    },
    "facial_geometry": {
      "symmetry": "Striking",
      "lips": "Full, sculpted, slightly parted",
      "jawline": "Strong, elegant",
      "cheekbones": "High, defined",
      "eyes": "Almond-shaped, heavy-lidded"
    },
    "behavioral_attributes": {
      "expression": "Editorial facial control",
      "gaze": "Direct, unapologetic, slow-burning intensity",
      "personality_layer": "Composed dominance, unbothered confidence"
    },
    "physical_rendering": {
      "physique": "Slim yet curvy silhouette",
      "anatomy_focus": ["Elegant neck", "Collarbone line", "Natural bust shape"],
      "skin_texture": {
        "finish": "Realistic, non-plastic",
        "details": ["Visible natural pores", "Soft highlight roll-off", "Subtle glow"],
        "smoothing_level": 0
      },
      "hair_styling": {
        "texture": "Wet-look, dark",
        "style": "Messy editorial / controlled chaos",
        "detail": "Loose individual strands across face"
      }
    }
  },
  "wardrobe_details": {
    "outerwear": {
      "material": "Black leather",
      "item": "Fitted jacket",
      "state": "Partially unzipped",
      "texture_focus": "Visible grain"
    },
    "accessories": [
      {
        "item": "Black neck wrap/scarf",
        "purpose": "Layered depth/mystery"
      },
      {
        "item": "Sunglasses",
        "placement": "Resting on head"
      }
    ]
  },
  "technical_execution": {
    "camera_config": {
      "framing": "Medium-close (chest-up)",
      "angle": "Eye-level, slight upward chin tilt",
      "focal_length": "85mm",
      "depth_of_field": "Shallow (f/1.8 - f/2.8 look)",
      "focus_target": "Eyes and facial features"
    },
    "lighting_logic": {
      "setup": "Classic Studio Portrait",
      "key_light": "Front-left, directional, soft",
      "rim_light": "Subtle hair/shoulder separation",
      "shadow_quality": "Sculpting, gentle gradients"
    },
    "digital_film_stock": {
      "grain_intensity": "Subtle",
      "black_point": "Rich, non-crushed",
      "white_point": "Clean, non-blown",
      "contrast_curve": "Cinematic / High-contrast"
    }
  }
}
```

## Cinematic Urban Male Portrait with Identity Preservation

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt": "Use the uploaded photo STRICTLY as the facial identity reference. Preserve the same person exactly — no change in face structure, age, skin tone, beard, or defining features.\n\nCreate a cinematic 9:16 vertical ultra-realistic portrait of a fit, athletic, handsome man standing on a modern city terrace beside a dark reflective glass wall. Distant blue-gray skyscrapers are softly blurred in the background, creating a clean urban depth.\n\nNatural daylight from the front-left creates soft shadows and balanced highlights across the face and body. The subject faces the camera with calm confidence and relaxed presence.\n\nOutfit details:\n• Fitted {argument name="shirt color" default="deep red"} long-sleeve button-down shirt, sleeves rolled just below the elbows\n• Black tailored trousers\n• Black leather belt with rectangular metal buckle\n• Silver wristwatch on the left wrist\n\nPose and body language:\n• Upright posture\n• Left hand in trouser pocket\n• Right arm relaxed by the side\n• Eye-level medium shot\n\nColor and mood:\nCool-toned urban background contrasts with warm subject tones, delivering a premium cinematic city aesthetic.\n\nCamera & quality:\nShot in ultra-clean cinematic realism, true 4K UHD HDR, 10-bit 4:2:2 color, Log profile, Rec.2020 color space, H.265 look. Full-frame camera style, 35–50mm lens at f/1.8–2.8, ISO 100–400, 5400K white balance. Moderate depth of field with sharp focus on the subject.",
  "negative_prompt": "face change, identity alteration, cartoon, CGI, illustration, plastic skin, beauty retouching, over-smoothing, exaggerated muscles, distortion, blur, low resolution, watermark, logo, text, artificial lighting, over-stylized fashion"
}
```

## Ultra-Realistic Glamour Portrait

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "meta": {
    "type": "Ultra-realistic glamour portrait",
    "aspect_ratio": "9:16",
    "constraints": "Strict identity preservation"
  },
  "subject": {
    "demographic": "adult woman",
    "pose": [
      "close-up",
      "head slightly tilted",
      "hand near face"
    ],
    "outfit": [
      "{argument name="outfit item 1" default="sparkling corset"}",
      "{argument name="outfit item 2" default="sheer glitter gloves"}"
    ],
    "makeup": [
      "glowing skin",
      "glossy lips",
      "luminous highlighter",
      "defined eyes"
    ]
  },
  "technical_details": {
    "lighting": [
      "directional cinematic light",
      "dramatic highlights",
      "fashion magazine quality"
    ],
    "texture_quality": [
      "Delicate skin texture",
      "Subsurface scattering",
      "oily sheen",
      "natural skin highlights",
      "soft facial wrinkles",
      "T-zone shine",
      "Micropores and microhairs",
      "High-quality epidermal details",
      "Extremely detailed skin surface with micro-reflections"
    ]
  },
  "atmosphere": {
    "mood": [
      "luxury",
      "confidence",
      "high-end sensuality"
    ]
  }
}
```

## Romantic Coquette Aesthetic Fashion Shoot

> Lüks moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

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

## Monochrome Fine-Art Fashion Editorial with Horse

> Sinematik, minimal moda çekimi üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Without changing the face from the reference image. Monochrome fine-art fashion editorial photograph of the woman with wavy hair, now wearing dark sunglasses and dark oversized layered clothing with wide-leg trousers and leather boots. She is sitting low on a minimalist metal stool, legs spread forward in a relaxed, grounded pose, with one hand loosely resting between her knees holding thin leather reins. A strong black horse stands closely behind her, partially overlapping her silhouette. The setting is an open natural landscape with rough ground, wild grass, and a bright overexposed sky creating strong negative space. High contrast lighting with deep blacks, soft highlights, and a matte texture. Timeless cinematic mood, medium-format film look with subtle grain.
```

## Fashion Magazine Style Photo of a Male Model in Office Casual

> Fotogerçekçi, sinematik moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Fashion magazine style photo,
a 35-year-old Caucasian male model, height 180cm, slim and well-proportioned body,
wearing elegant office casual outfit, refined and sophisticated styling,
tailored navy blazer, light beige inner shirt, slim-fit slacks, leather shoes,
clean and luxurious coordination, premium men’s fashion,
standing naturally, confident and calm expression,
studio shoot, soft diffused lighting, high-end fashion photography,
85mm lens, shallow depth of field, ultra high resolution, extremely detailed skin texture, realistic, photorealistic, cinematic tone, fashion magazine editorial quality.
High-end fashion magazine editorial photo,
a {argument name="age" default="35-year-old"} Caucasian male fashion model, {argument name="height" default="180cm"} tall, slim athletic build,
wearing refined office casual style, elegant and classy outfit,
tailored navy blazer, off-white inner shirt, slim-fit gray slacks, polished leather shoes,
minimal and sophisticated men’s fashion, luxury atmosphere,
natural standing pose, slightly turned body, calm and intelligent facial expression,
professional studio shoot, soft window light, subtle shadows,
fashion editorial lighting, premium photography,
85mm portrait lens, shallow depth of field, ultra-detailed, photorealistic skin, high resolution, no anime, no illustration, no CGI, realistic fashion phot.

Negative prompt:anime, illustration, cartoon, CGI, 3d render, doll, plastic skin, low quality, blurry, overexposed, deformed body, extra fingers, bad hands, bad face, unrealistic proportions
```

## High-End Fashion Magazine Editorial Photo of a Japanese Male Model

> Fotogerçekçi, sinematik moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Fashion magazine style photo,
a 35-year-old Japanese male model, height 180cm, slim and well-proportioned body,
wearing an elegant business suit, refined and sophisticated styling,
tailored {argument name="suit color" default="navy"} suit jacket, matching suit trousers, crisp white dress shirt, luxury leather dress shoes,
clean and luxurious coordination, premium men’s fashion,
standing naturally, confident and calm expression,
studio shoot, soft diffused lighting, high-end fashion photography,
85mm lens, shallow depth of field, ultra high resolution, extremely detailed skin texture, realistic, photorealistic, cinematic tone, fashion magazine editorial quality.

High-end fashion magazine editorial photo,
a 35-year-old Japanese male fashion model, 180cm tall, slim athletic build,
wearing a refined business suit style, elegant and classy suit outfit,
tailored navy suit, off-white or white dress shirt, slim-fit suit slacks, polished leather dress shoes,
minimal and sophisticated men’s fashion, luxury atmosphere,
natural standing pose, slightly turned body, calm and intelligent facial expression,
professional studio shoot, soft window light, subtle shadows,
fashion editorial lighting, premium photography,
85mm portrait lens, shallow depth of field, ultra-detailed, photorealistic skin, high resolution, no anime, no illustration, no CGI, realistic fashion photo.
luxury menswear, fashion advertising photo, professional male model, perfect tailoring, sharp focus, natural skin tone, editorial composition

Negative prompt:
anime, illustration, cartoon, CGI, 3d render, doll, plastic skin, low quality, blurry, overexposed, deformed body, extra fingers, bad hands, bad face, unrealistic proportions
```

## Ultra-Realistic Luxury Pool Party Fashion Editorial

> Fotogerçekçi, lüks moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Ultra-realistic high-end fashion photography, stunningly gorgeous young woman at exclusive luxury outdoor pool party, three-quarter body shot captured from slightly below eye level,

MODEL FACE: beautiful exotic features, long dark chocolate brown hair slicked back wet-look style, elegant gold pearl-encrusted bohemian headpiece chain draped across forehead with teardrop crystal centerpiece, classic black wayfarer sunglasses, full pouty lips with nude gloss, sharp defined jawline, confident alluring expression gazing slightly off-camera,

BODY TYPE - naturally curvy hourglass figure, full voluptuous bust, defined narrow waist, wide feminine hips, thick shapely thighs, healthy soft body with womanly curves, natural realistic body proportions, confident feminine silhouette

SKIN: flawless smooth bronzed skin, even golden tan throughout, subtle natural body highlights from sunlight, small delicate script tattoo on left ribcage area, dewy sun-kissed finish,

OUTFIT: luxurious pearl and gold beaded triangle bikini top barely containing full bust, matching high-cut pearl-encrusted bikini bottom with dramatic cascading layered gold chain hip jewelry draping down thigh, revealing yet elegant glamorous beach couture, festival goddess aesthetic,

ACCESSORIES: chunky gold luxury watch on wrist, right hand raised elegantly holding crystal champagne flute filled with {argument name="champagne color" default="golden"} champagne, left hand holding metallic gold python snakeskin envelope clutch bag at hip level, statement jewelry pieces,

POSE AND STANCE: confident powerful standing pose, weight shifted to one leg creating dramatic S-curve silhouette, hip popped to side accentuating curves, one arm raised holding champagne in celebratory gesture, chest lifted with proud posture, sensual yet classy body language, socialite energy,

BACKGROUND: exclusive tropical pool party scene, tall swaying coconut palm trees silhouetted against soft blue gradient sky, intentionally blurred crowd of fashionable party guests dressed in white and red summer attire socializing, manicured green grass lawn, hints of luxury resort atmosphere,

LIGHTING: magical golden hour warm sunlight from side-front, soft diffused natural glow wrapping around curves, beautiful warm highlights on skin and metallic jewelry, gentle rim light on hair and body edges, cinematic sunset lighting,

COLOR GRADING: warm golden tones, rich saturated tropical palette, slight orange-teal contrast, sun-drenched summer aesthetic,

TECHNICAL: ultra-high definition 8K resolution, professional fashion editorial quality, sharp focus on subject with creamy bokeh background, shallow depth of field f/2.8, luxury lifestyle magazine cover worthy, photorealistic rendering.
A stylish handwritten signature {argument name="signature name" default="Willy"} is elegantly and small letters placed at the Bottom Right corner.
```

## Lifestyle Product Integration Prompt for Nano Banana Pro

> Fotogerçekçi, sinematik fotoğraf üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "task_configuration": {
    "type": "GENERATE",
    "sub_type": "lifestyle_product_integration",
    "reference_logic": "STRICT_PRODUCT_PRESERVATION",
    "aesthetic": "cinematic_editorial_photograph"
  },
  "subject_definition": {
    "model": {
      "demographic": "white American female",
      "appearance": "beautiful",
      "visibility": "full_body_standing, face and hair clearly visible and in focus"
    },
    "garment_constraints": {
      "source": "input_reference_image_product",
      "preservation_rules": [
        "exact_design_and_silhouette",
        "exact_fabric_texture_and_weight",
        "exact_color_and_pattern",
        "exact_stitching_and_details"
      ],
      "modification_permission": "NONE"
    },
    "pose": {
      "style": "natural_lifestyle",
      "orientation": "facing_camera_or_slight_angle_to_reveal_product"
    }
  },
  "environment_definition": {
    "location": "outdoor_setting",
    "contextual_logic": "environment_must_thematically_complement_clothing_style_from_reference",
    "realism": "photorealistic_location",
    "atmosphere": "natural_daylight_environment"
  },
  "composition_and_layout": {
    "framing_principles": ["golden_ratio_composition", "cinematic_grid_alignment"],
    "shot_scale": "wide_full_body_shot",
    "margins": {
      "top_margin": "significant_headroom_above_model_hair_for_editing",
      "side_margins": "balanced_negative_space"
    },
    "depth": "shallow_depth_of_field_with_bokeh_background"
  },
  "lighting_and_optics": {
    "quality": "cinematic_outdoor_light",
    "source": "natural_sunlight (golden_hour_or_diffused)",
    "shadows": "soft, defining shadows creating depth",
    "lens_characteristics": "high_quality_prime_lens_look"
  },
  "material_and_texture": {
    "product_rendering": "high_fidelity_texture_match_to_reference",
    "skin_rendering": "natural_photorealistic_skin_texture"
  },
  "constraints_and_prohibitions": {
    "must_not_alter": ["product_identity", "product_details"],
    "must_not_crop": ["model_head", "model_feet", "top_of_hair"],
    "must_not_use": ["studio_background", "flat_lighting", "distorted_perspective"]
  }
}
```

## Y2K Retro Tech Lifestyle Photo

> Fotogerçekçi, sinematik fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_prompt": {
    "subject": {
      "description": "Young woman with a photorealistic, model-like appearance.",
  "Skin " : " pair skinned tone "
   "hair": "Long, wavy, platinum white blonde hair with lighter highlights, styled with a center part.",
      "eyes": "Green-hazel eyes looking directly at the camera.",
      "facial_features": "Soft natural makeup,"
    },
    "attire": {
      "top": "Brown ringer t-shirt with red ribbed trim around the neck and sleeves, tight fit.",
      "bottom": "Matching Brown bikini bottoms with red trim."
    },
    "props": {
      "right_hand": "Holding a vintage silver handheld digital camcorder (video camera) up near her face.",
      "left_hand": "Holding a modern black smartphone."
    },
    "pose": "Sitting casually on a sofa, facing forward, hands raised holding the devices.",
    "environment": {
      "location": "Indoor studio or living room setting.",
      "furniture": "Dark grey fabric sofa.",
      "background": "Textured grey concrete or plaster wall, neutral tones."
    },
    "style": {
      "aesthetic": "High-quality lifestyle photography, slight Y2K/retro tech vibe mixed with modern fashion.",
      "lighting": "Soft, diffused studio lighting, even illumination on the face.",
      "technical": "8k resolution, highly detailed, sharp focus, photorealistic, cinematic composition."
    }
  }
}
```

## Ultra-Realistic Cinematic Female Golfer Portrait

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "type": "image_generation_prompt",
  "style": "ultra-realistic cinematic professional sports photography",
  "aspect_ratio": "3:4",
  "identity_preservation": {
    "use_reference_image": true,
    "strict_identity_lock": true,
    "alter_face": false,
    "alter_posture": false,
    "notes": "The female golfer must exactly match the uploaded reference photo in facial structure, identity, expression, posture, and overall proportions. No facial alteration, beautification, or reinterpretation."
  },
  "subject": {
    "gender": "female",
    "role": "professional golfer",
    "physique": {
      "description": "athletic and fit",
      "details": [
        "toned arms",
        "strong core",
        "defined legs"
      ],
      "realism": "natural athletic fitness, no exaggeration"
    },
    "pose": {
      "position": "address position",
      "camera_angle": "side-diagonal full-body shot",
      "focus": "fully focused on the golf ball",
      "body_alignment": "accurate golf posture, correct grip, natural body angles"
    },
    "expression": "calm, intense, highly focused"
    },
  "wardrobe": {
    "style": "luxurious high-end golf attire",
    "top": "fitted designer golf polo shirt",
    "bottom": "perfectly tailored premium golf pants",
    "shoes": "deep navy premium golf shoes",
    "accessories": [
      "stylish leather golf glove"
    ],
    "notes": "Sunglasses only if present in the reference image"
  },
  "environment": {
    "location": "golf course",
    "foreground": "golf ball aligned with target line",
    "midground": "golf hole with visible flagstick slightly moving in the wind",
    "background": "natural golf course scenery, softly blurred but readable",
    "weather": "gentle breeze visible in grass and clothing"
  },
  "lighting": {
    "type": "natural outdoor lighting",
    "time_of_day": "late afternoon",
    "effects": [
      "warm sunlight",
      "soft shadows",
      "natural highlights on skin and clothing"
    ]
  },
  "camera": {
    "shot_type": "full-body",
    "angle": "side-diagonal",
    "depth_of_field": "shallow, cinematic background blur",
    "focus": "sharp focus on golfer",
    "quality": "professional sports photography"
  },
  "quality": {
    "realism": "maximum photorealism",
    "textures": [
      "realistic skin texture",
      "fabric weave detail",
      "natural grass and turf detail"
    ]
  },
  "constraints": [
    "No fantasy elements",
    "No stylization",
    "No distorted anatomy",
    "No incorrect golf posture",
    "No AI-art look",
    "No text, logos, or watermarks"
  ],
  "output_goal": "Create an ultra-realistic cinematic full-body image of a female golfer in address position on a golf course, preserving her exact identity from the reference image, with an athletic physique, luxurious golf attire, accurate technique, and professional sports photography realism."
}
```

## Hyper-realistic Portrait of Ana de Armas

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
"Hyper-realistic medium shot portrait of a stunning woman with wavy dirty blonde hair and striking green eyes, wearing a fitted red suede dress with a square neckline and subtle floral inner trim. She is posing elegantly against a textured beige plaster wall. Soft cinematic lighting, shallow depth of field, 35mm photography style, incredible detail, 8k resolution, authentic skin texture.",
  "negative_prompt": "cartoon, illustration, 3d render, anime, low quality, blurry, distorted, ugly, bad anatomy, bad hands, missing fingers, extra fingers, watermark, text, noise, grainy, oversaturated",
  "aspect_ratio": "9:16",
  "style_preset": "cinematic"
```

## Luxury Work-From-Home Aesthetic Portrait

> Fotogerçekçi, minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt": {
    "description": "A stylish professional woman working on a laptop in a modern minimalist living space. She is seated in a light beige upholstered accent chair near a large floor-to-ceiling window with soft natural daylight streaming in from the left. She wears a cream ribbed turtleneck sweater, a tailored beige wool coat draped over her shoulders, fitted black jeans, and black leather loafers with gold hardware. Her long blonde hair is styled in loose waves, parted slightly to the side. She appears calm, focused, and elegant while typing on a silver laptop resting on her lap.",
    "environment": {
      "location": "Modern Scandinavian-style living room",
      "lighting": "Soft natural daylight, diffused, warm tones",
      "background_elements": [
        "Large green monstera plant behind the chair",
        "Minimalist wooden wall shelf",
        "Neutral-toned walls",
        "Light oak wooden floor",
        "Textured beige sofa partially visible"
      ]
    },
    "composition": {
      "camera_angle": "Eye-level, slight side angle",
      "framing": "Full body portrait",
      "depth_of_field": "Shallow depth of field with softly blurred background",
      "focus": "Sharp focus on subject and outfit details"
    },
    "style": {
      "aesthetic": "Luxury lifestyle, modern elegance, Scandinavian minimalism",
      "mood": "Calm, professional, aspirational",
      "color_palette": [
        "Beige",
        "Cream",
        "Black",
        "Warm wood tones",
        "Natural green"
      ],
      "texture_detail": "High fabric texture clarity, smooth skin tones, realistic lighting"
    },
    "objects": [
      {
        "item": "Laptop",
        "color": "Silver",
        "position": "On subject's lap"
      },
      {
        "item": "Handbag",
        "color": "Black with gold hardware",
        "position": "On the floor next to the chair"
      }
    ],
    "quality": {
      "realism": "Photorealistic",
      "sharpness": "Ultra-sharp",
      "noise": "None",
      "grain": "Very subtle cinematic grain"
    }
  },
  "negative_prompt": [
    "low resolution",
    "blurry",
    "overexposed",
    "oversaturated",
    "distorted anatomy",
    "extra limbs",
    "cartoon",
    "illustration",
    "text",
    "watermark",
    "logo"
  ],
  "output_settings": {
    "resolution": "7680x4320",
    "aspect_ratio": "9:16",
    "orientation": "Portrait",
    "quality": "Ultra HD",
    "render_style": "Photorealistic",
    "detail_level": "Maximum"
  }
}
```

## Hyper-realistic Ski Slope Portrait

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt": "A hyper-realistic full-body shot of a beautiful young woman with blonde hair standing on a snowy ski slope. She is wearing a white puffer ski jacket with black accents, fitted black ski pants, and ski boots. She is holding a pair of white 'HEAD' branded skis vertically in one hand and ski poles in the other. She is smiling at the camera with ski goggles resting on her forehead over a beige knitted beanie. The background features a majestic snow-covered mountain range and ski lift gondolas moving in the distance under a bright cloudy sky. High quality, 8k, cinematic lighting, natural winter daylight.",
  "aspect_ratio": "9:16",
  "style": "Photorealistic"
}
```

## Ultra-Realistic Porcelain Skin Portrait Prompt for Nano Banana Pro

> Fotogerçekçi, lüks portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Ultra-realistic, photorealistic full body portrait of a stunningly beautiful young woman, early 20s (18-22 years old), Caucasian ethnicity with fair warm-toned complexion,

FACE SHAPE: slim elongated oval face with delicate bone structure, narrow face width, prominently tapered V-line chin coming to a soft point, refined sculpted jawline with no excess fullness, high elegant cheekbones with subtle hollow beneath, slender face proportions, petite feminine facial structure, modelesque slim face silhouette, no round or wide facial features, defined yet soft facial contours,

SKIN: absolutely flawless porcelain glass-like skin, completely free of any blemishes or imperfections or texture, airbrushed smooth finish with invisible pores, luminous lit-from-within glow, perfectly even skin tone with zero discoloration, soft healthy radiance, silky smooth skin surface like polished marble, natural subtle peachy undertone, fresh dewy hydrated appearance, no visible pores on nose or cheeks or forehead, immaculate complexion throughout entire face, skin so smooth it appears digitally perfected yet realistic,

EYES: large almond-shaped eyes with striking light blue-gray iris color, clear bright whites, natural long lashes with subtle volume, realistic light catchlights in pupils, soft gentle gaze with relaxed eyelids, subtle natural crease definition,

EYEBROWS: natural soft-arch shaped brows, light ash-brown color matching hair roots, feathered natural texture, well-groomed but not overly sculpted, medium thickness with tapered ends,

NOSE: small delicate straight nose, refined narrow bridge, soft rounded tip, proportionate to face, no visible pores on nose,

LIPS: naturally full lips with balanced upper and lower lip ratio, soft rose-pink natural color, subtle gradient from pink center to softer edges, smooth lip texture with natural moisture, relaxed slightly parted position with hint of gentle smile,

MAKEUP STYLE: ultra-natural "no-makeup makeup" look, invisible foundation with skin showing through, very subtle warm peachy-pink blush on cheeks, no visible eyeshadow or minimal nude tones, natural lashes without heavy mascara, soft nude-pink lip color or clear gloss only, fresh dewy finish, effortlessly natural beauty emphasis,

HAIR STYLE: long flowing platinum ash blonde hair reaching past shoulders, multi-dimensional color with darker ash-blonde roots transitioning to bright platinum blonde lengths, subtle silver-beige highlights throughout, center part slightly shifted to one side, long curtain bangs (face-framing layers) sweeping across forehead and falling to cheekbone level, layered cut with soft textured ends, natural subtle wave and movement, silky smooth texture with healthy shine, voluminous body especially at crown and mid-lengths, hair partially covering one side of face creating depth,

BODY: naturally curvy hourglass figure, full bust, defined narrow waist, wide feminine hips, shapely thighs, healt
```

## Luxury Hotel Bathroom Portrait with Identity Lock

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Ultra-realistic luxury hotel bathroom portrait, photorealistic fashion photography, 8K quality, natural skin texture, zero facial alteration, identity fully preserved.
A beautiful woman standing in a resort-style bathroom, facial features remain 100% intact and unmodified. She has straight, waist-length jet-black hair, same hairstyle maintained, hair gently brushed back with both hands in a sensual yet natural pose.
Skin tone is very fair with a radiant glow-skin makeup look, soft pink blush, subtle pink eyeshadow, glossy pink lip gloss, luminous highlights on cheekbones.
Outfit: {argument name="swimsuit color" default="dark red"}, close-fitting swimsuit that complements her elegant figure.
Environment: warm luxury bathroom interior. Light brown natural stone or marble-pattern tiled wall behind a freestanding stone vessel sink shaped like a bowl. A large round mirror mounted above the sink. White ceramic toilet visible on the right side. On the lower left counter rests a wide-brim straw hat and minimal resort accessories.
Lighting: soft warm yellow lighting from a hanging lamp combined with gentle ceiling lights, creating a relaxing, intimate, high-end resort atmosphere.
Pose & expression: looking directly at the camera with confident, seductive elegance, relaxed posture as if adjusting her swimsuit or getting ready.
Camera: eye-level medium shot, shallow depth of field, cinematic realism, professional fashion editorial lighting, luxury hotel aesthetic.
🚫 NEGATIVE PROMPT (IMPORTANT)
face distortion, altered facial features, beauty filter, plastic skin, over-retouching, exaggerated curves, unrealistic body proportions, blur, low resolution, harsh lighting, cartoon style, CGI, anime, painting, watermark, text, logo, extra limbs, duplicate face, distorted hands, overexposed highlights, harsh shadows
```

## Ultra-realistic Lifestyle Portrait at Luxury Poolside with Identity Lock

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
    "notes": "Keep the woman’s face and hairstyle exactly as in the reference."
  },
  "subject": {
    "gender": "female",
    "appearance": {
      "face": "identical to reference",
      "hair": "same style, neatly arranged"
    },
    "pose": {
      "description": "leaning on a glass railing, hands in pockets, one leg slightly forward, head facing camera"
    },
    "expression": "confident, relaxed, subtle smirk"
  },
  "wardrobe": {
    "top": "white knitted crewneck sweater",
    "bottom": "light-wash jeans",
    "footwear": "white sneakers",
    "style": "casual, modern"
  },
  "environment": {
    "location": "luxury poolside",
    "elements": ["glass railing", "pool", "tropical plants"],
    "time_of_day": "bright sunny day",
    "mood": "relaxed, stylish, modern"
  }
```

## Sydney Sweeney Amsterdam Morning Editorial Prompt

> Fotogerçekçi, sinematik fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "project": "MPNB — Amsterdam Morning Editorial",
  "version": "1.1",
  "style_intent": "Maximalist editorial, cinematic photorealism, fashion-sport elegance with controlled imperfections",
  "era": "Contemporary",
  "scene": {
    "location": "Quiet street in Amsterdam at early morning",
    "environment": {
      "urban_context": "Classic Amsterdam street with narrow brick buildings, tall windows, and calm early-day atmosphere",
      "foreground_element": "Vintage-style bicycle positioned upright above and slightly behind the subject, visually framing her",
      "background": {
        "canal": "Amsterdam canal with still, reflective water",
        "landmark": "Traditional Dutch windmill visible in the distance, softened by morning haze"
      },
      "ground": "Stone pavement with subtle morning moisture, gently reflecting light"
    }
  },
  "subject": {
    "type": "Beautiful woman",
    "age": "early to mid 20s",
    "appearance": {
      "hair": {
        "color": "{argument name="hair color" default="Blonde"}",
        "style": "Naturally styled, lightly tousled by a soft morning breeze"
      },
      "skin": "Natural tone with realistic texture and a fresh morning glow"
    },
    "wardrobe": {
      "top": "White fitted shirt, clean and minimal, sporty elegance",
      "bottom": "{argument name="bottom color" default="Light pastel blue"} Nike shorts, athletic yet fashion-forward",
      "accessories": {
        "necklace": "Silver necklace with a silver pendant in the form of a small boat, subtly reflective in the morning light"
      }
    },
    "pose": {
      "seating": "Sitting on the pavement directly below the bicycle",
      "leg_position": "Legs bent in a relaxed yet editorial pose",
      "upper_body": "Torso upright with relaxed shoulders, confident posture",
      "body_language": "Sexy and sporty simultaneously, effortless confidence",
      "head_position": "Head gently tilted",
      "relationship_to_bicycle": "The bicycle appears above her, creating a layered, graphic composition"
    },
    "expression": {
      "gaze": "Looking directly at the camera",
      "smile": "Beautiful, warm, and genuine smile with soft charm",
      "emotion": "Confident, approachable, quietly captivating"
    }
  },
  "cinematography": {
    "camera": {
      "shot_type": "Medium-full body editorial portrait",
      "angle": "Low-angle view, emphasizing confidence, legs, and presence",
      "lens": "35mm prime for strong environmental context",
      "depth_of_field": "Moderately shallow, subject crisp with softly blurred canal and windmill"
    },
    "lighting": {
      "time_of_day": "Early morning",
      "key_light": "Soft golden sunrise light grazing the subject from the side",
      "fill_light": "Natural ambient city light",
      "atmosphere": "Subtle morning haze for cinematic depth",
      "contrast": "Balanced, filmic, and natural"
    }
  },
  "aesthetic_details": {
    "color_palette": "Pastel blue, clean white, warm brick reds, canal greens, "
  }
}
```

## Image Fusion Prompt (Ana de Armas Identity)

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
      "subject_name": "{argument name="primary subject" default="Ana de Armas and Sadie Pink"}",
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
        "body_type": "consistent with Sydney Sweeney "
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

## Dua Lipa Black and White Cinematic Editorial Prompt

> Sinematik, lüks fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "project_metadata": {
    "title": "Dua Lipa Nighttime Snow New York City Editorial",
    "format": "Cinematic Fashion Portrait",
    "output_quality": "High-End Magazine Cover",
    "aspect_ratio": "3:4"
  },
  "scene_global_settings": {
    "color_profile": {
      "mode": "Pure Monochrome",
      "toning": "Film-grade Black & White",
      "chroma_shift": 0,
      "color_contamination": false
    },
    "atmosphere": {
      "mood": "Moody, Intimate, Powerful",
      "energy": "Urban luxury nightlife",
      "vibe": "Quiet intensity / unbothered allure"
    }
  },
  "subject_specifications": {
    "identity": {
      "name": "Dua Lipa",
      "age_group": "Adult",
      "likeness_fidelity": 1.0
    },
    "facial_geometry": {
      "symmetry": "Striking",
      "lips": "Full, sculpted, subtle neutral pout",
      "jawline": "Strong, elegant",
      "cheekbones": "High, defined",
      "eyes": "Almond-shaped, heavy-lidded with sultry gaze"
    },
    "behavioral_attributes": {
      "expression": "Editorial facial control",
      "gaze": "Direct yet distant, slow-burning confidence",
      "personality_layer": "Composed dominance, effortless sensuality"
    },
    "physical_rendering": {
      "physique": "Slim yet curvy silhouette",
      "anatomy_focus": ["Elegant neck", "Defined collarbones", "Natural bust and waist curve", "Toned legs"],
      "skin_texture": {
        "finish": "Realistic, non-plastic",
        "details": ["Visible natural pores", "Soft night glow highlight", "Subtle sheen"],
        "smoothing_level": 0
      },
      "hair_styling": {
        "texture": "Wet-look sleek, dark",
        "style": "High tight ponytail with controlled volume at crown",
        "detail": "Clean slicked sides, minimal flyaways"
      }
    },
  "wardrobe_details": {
    "outerwear": {
      "material": "Black textured fuzzy knit / faux fur",
      "item": "Open oversized cardigan/jacket draped over shoulders",
      "state": "Fully open, falling naturally to reveal torso",
      "texture_focus": "Visible plush fuzzy texture with soft volume"
    },
    "top": {
      "material": "Black satin with lace trim",
      "item": "Strapless balconette bra-style crop top",
      "details": "Delicate lace edging along cups, structured fit"
    },
    "bottom": {
      "material": "Shiny black leather / vinyl",
      "item": "High-waisted micro shorts",
      "details": "Prominent ornate gold belt buckle centered"
    },
    "legwear": {
      "item": "Sheer black tights / pantyhose",
      "texture": "Subtle matte sheen"
    },
    "accessories": [
      {
        "item": "Large oversized silver hoop earrings",
        "purpose": "Bold statement framing face"
      }
    ]
  },
  "technical_execution": {
    "camera_config": {
      "framing": "Three-quarter body (head to mid-thigh)",
      "angle": "Eye-level with slight low tilt for empowerment",
      "focal_length": "50mm-85mm",
  }
```

## Cinematic Garden Fountain Motion Sequence Prompt

> Fotogerçekçi, sinematik çift fotoğrafı üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "generation_request": {
    "meta_data": {
      "tool": "NanoBanana Pro",
      "task_type": "photoreal_cinematic_romantic_editorial_motion_sequence",
      "version": "v1.0_GARDEN_FOUNTAIN_RUN_SEQUENCE_FILM_LOOK",
      "priority": "highest"
    },

    "references": {
      "reference_image_1": {
        "source": "UPLOAD_REFERENCE_IMAGE",
        "purpose": "ACTION_COMPOSITION_MOTION_BLUR_REFERENCE",
        "strict_lock": true,
        "match_reference_priority": "MAX",
        "preserve_sequence_flow": true,
        "preserve_motion_direction": true,
        "preserve_environment_structure": true,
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
      "concept": "A joyful, cinematic romance captured as a flowing motion sequence: a couple running playfully around a classical garden fountain, shot like frames from a romantic film.",
      "mood": "carefree, intimate, youthful, nostalgic",
      "style_keywords": "romantic motion blur, vintage film energy, candid love, cinematic sequence"
    },

    "scene": {
      "location": "lush garden with a classical stone fountain",
      "background": {
        "fountain": "ornate stone fountain with sculpted details and flowing water",
        "surroundings": "green hedges, trees, soft garden paths",
        "atmosphere": "warm daylight, slightly hazy, timeless"
      },
      "composition": {
        "format": "horizontal motion sequence (stacked frames)",
        "action_flow": "left-to-right running motion around the fountain",
        "camera_position": "eye-level, tracking the movement"
      }
    },

    "subjects": {
      "female": {
        "wardrobe": {
          "dress": "short ivory/cream satin dress with halter or thin straps, light and flowy, catches air while running",
          "shoes": "white or ivory heels or delicate sandals"
        },
        "pose": "running forward with playful energy, glancing back and smiling",
        "hair": "long dark hair flowing freely with motion",
        "emotion": "joyful, flirtatious, spontaneous"
      },
      "male": {
        "wardrobe": {
          "top": "white or off-white short-sleeve knit or t-shirt",
          "
```

## Ultra Realistic Professional Business Portrait Prompt

> Fotogerçekçi, minimal portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Ultra realistic professional business portrait based on the attached image. Keep the subject’s facial structure, skin tone, hairstyle, and expression accurate. Dress the subject in clean, modern professional attire suitable for executives. Use a soft, minimal, premium gradient background with smooth lighting transitions.
```

## Winter Street Style Portrait in European City Prompt

> Portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "subject": {
    "appearance": {
      "hair": "Long, voluminous blonde hair, center-parted, cascading over shoulders.",
      "skin": "Fair complexion, smooth texture.",
      "makeup": "Defined eyebrows, winged eyeliner, matte rose-brown lipstick, soft blush.",
      "expression": "Neutral, calm, slightly contemplative gaze directed at the camera."
    },
    "clothing": {
      "outerwear": "Oversized beige trench coat with wide lapels and a thick, plush shearling/faux-fur lining.",
      "top": "Dark navy or black crop top visible underneath.",
      "bottoms": "Matching beige sweatpants or trousers.",
      "accessories": "Large grey and white plaid scarf draped loosely around the neck."
    },
    "pose": "Standing, leaning slightly against a stone railing, hands clasped or resting together in front."
  },
  "environment": {
    "location": "European city riverbank, likely Prague (Vltava River).",
    "background": "Wide river, distant historic stone bridge with arches (Charles Bridge style), cityscape with red-roofed buildings, bare winter trees.",
    "weather": "Overcast, cloudy sky with grey and white clouds, winter atmosphere.",
    "surfaces": "Stone railing with weathered texture in the foreground."
  },
  "lighting": {
    "type": "Natural, soft diffused light (cloudy day).",
    "direction": "Ambient, overhead.",
    "quality": "Even illumination, low contrast, soft shadows on face and clothing."
  },
  "camera": {
    "shot_type": "Medium shot (waist-up/mid-thigh up).",
    "angle": "Eye-level.",
    "focal_length": "50mm or 85mm portrait lens.",
    "depth_of_field": "Subject in sharp focus, background slightly softened (bokeh) to separate subject from environment."
  },
  "style": {
    "aesthetic": "Street style, winter fashion, travel photography.",
    "mood": "Serene, cozy, chic.",
    "color_palette": "Neutral tones (beige, cream, grey, black) against a cool-toned background (blue-grey water and sky)."
  },
  "photorealism": {
    "quality": "8k resolution, highly detailed.",
    "textures": "Realistic fur texture on coat collar, fabric weave on scarf, individual hair strands, detailed skin texture."
  }
}
```

## Golden Hour Portrait on Coastal Cliff in South Africa

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
ultra-photorealistic cinematic portrait of a stunning young woman posing playfully on a dramatic coastal cliff in South Africa. Long, silky blonde hair flowing naturally in the ocean breeze, individual strands softly backlit. Warm, genuine smile with a highly realistic, detailed face, natural skin texture, subtle freckles, balanced facial proportions, natural makeup. Brown tortoiseshell sunglasses with glossy frames and realistic reflections.
Wearing an oversized light lime-green cable-knit cropped sweater with clearly defined knit patterns, rich fabric texture, natural folds, relaxed fit; paired with high-waisted light blue denim jeans with fine stitching and realistic denim grain.
Expansive cinematic environment: lush green rolling hills, rugged rocky cliffs, vast deep-blue ocean stretching to the horizon, white waves crashing along the coastline. Golden hour sunlight, warm highlights, soft shadows, glowing rim light around hair, subtle sky gradient. Cinematic composition, shallow depth of field, creamy background bokeh, ultra-sharp focus on subject, high dynamic range, vibrant yet natural color grading, fashion editorial photography style, natural beauty, hyper-realistic detail, 8K quality.
```

## Moody Cinematic Close-Up Portrait with Wet Skin

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Ultra-realistic cinematic close-up portrait of a young man with wet skin and damp, messy hair. He lightly touches rectangular sunglasses beaded with water droplets. Low-key dramatic lighting, deep shadows highlighting moisture and skin texture. Black turtleneck blending into a dark minimal background. Detailed hand gesture--defined knuckle-der fingers, subtle tendons, black-stone ring. Razor-sharp micro-details, shallow depth of field, 85mm f/1.4 edit prial fashion aesthetic, moody high-contrast realism.
```

## Black and White Cinematic Fashion Portrait (Billie Eilish)

> Sinematik, minimal moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "project_metadata": {
    "title": "{argument name="editorial title" default="Billie Eilish Luxury Editorial"}",
    "format": "Cinematic Fashion Portrait",
    "output_quality": "High-End Magazine Cover",
    "aspect_ratio": "3:4"
  },
  "scene_global_settings": {
    "color_profile": {
      "mode": "Pure Monochrome",
      "toning": "Film-grade Black & White",
      "chroma_shift": 0,
      "color_contamination": false
    },
    "atmosphere": {
      "mood": "Moody, Intimate, Powerful",
      "energy": "Luxury fashion house",
      "vibe": "Quiet intensity / minimalism"
    }
  },
  "subject_specifications": {
    "identity": {
      "name": "{argument name="subject name" default="Billie Eilish"}",
      "age_group": "Adult",
      "likeness_fidelity": 1.0
    },
    "facial_geometry": {
      "symmetry": "Striking",
      "lips": "Full, sculpted, slightly parted",
      "jawline": "Strong, elegant",
      "cheekbones": "High, defined",
      "eyes": "Almond-shaped, heavy-lidded"
    },
    "behavioral_attributes": {
      "expression": "Editorial facial control",
      "gaze": "Direct, unapologetic, slow-burning intensity",
      "personality_layer": "Composed dominance, unbothered confidence"
    },
    "physical_rendering": {
      "physique": "Slim yet curvy silhouette",
      "anatomy_focus": ["Elegant neck", "Collarbone line", "Natural bust shape"],
      "skin_texture": {
        "finish": "Realistic, non-plastic",
        "details": ["Visible natural pores", "Soft highlight roll-off", "Subtle glow"],
        "smoothing_level": 0
      },
      "hair_styling": {
        "texture": "Wet-look, dark",
        "style": "Messy editorial / controlled chaos",
        "detail": "Loose individual strands across face"
      }
    }
  },
  "wardrobe_details": {
    "outerwear": {
      "material": "Black leather",
      "item": "Fitted jacket",
      "state": "Partially unzipped",
      "texture_focus": "Visible grain"
    },
    "accessories": [
      {
        "item": "Black neck wrap/scarf",
        "purpose": "Layered depth/mystery"
      },
      {
        "item": "Sunglasses",
        "placement": "Resting on head"
      }
    ]
  },
  "technical_execution": {
    "camera_config": {
      "framing": "Medium-close (chest-up)",
      "angle": "Eye-level, slight upward chin tilt",
      "focal_length": "85mm",
      "depth_of_field": "Shallow (f/1.8 - f/2.8 look)",
      "focus_target": "Eyes and facial features"
    },
    "lighting_logic": {
      "setup": "Classic Studio Portrait",
      "key_light": "Front-left, directional, soft",
      "rim_light": "Subtle hair/shoulder separation",
      "shadow_quality": "Sculpting, gentle gradients"
    },
    "digital_film_stock": {
      "grain_intensity": "Subtle",
      "black_point": "Rich, non-crushed",
      "white_point": "Clean, non-blown",
      "contrast_curve": "Cinematic / High-contrast"
    }
  }
}
```

## Cinematic Museum Romance Dip-Kiss Editorial Prompt

> Fotogerçekçi, sinematik fotoğraf üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "generation_request": {
    "meta_data": {
      "tool": "NanoBanana Pro",
      "task_type": "photoreal_cinematic_romantic_fine_art_editorial",
      "version": "v1.1_GALLERY_DIP_KISS_PAINTING_HERO_SHALLOW_DOF",
      "priority": "highest"
    },

    "references": {
      "reference_image_1": {
        "source": "UPLOAD_REFERENCE_IMAGE",
        "purpose": "COMPOSITION_POSE_DOF_LIGHTING_REFERENCE",
        "strict_lock": true,
        "match_reference_priority": "MAX",
        "preserve_pose_geometry": true,
        "preserve_cropping_and_angles": true,
        "preserve_gallery_wall_and_frame_scale": true,
        "preserve_depth_of_field_behavior": true,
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
      "concept": "A cinematic museum romance captured like a high-end film still: the couple performs a dramatic dip-kiss in the foreground, softly out of focus, while the large ornate framed landscape painting behind them is the sharp hero subject.",
      "mood": "intimate, elegant, timeless, fine-art cinematic",
      "style_keywords": "museum atmosphere, old-master warmth, romantic tension, subtle film grain"
    },

    "scene": {
      "location": "classic museum/gallery interior",
      "background": {
        "wall_color": "warm terracotta / muted rose-brown",
        "wainscoting": "white classic panel molding",
        "hero_object": "large ornate gold-framed classical landscape painting (castle ruins, bridge, mountains, dramatic sky)"
      },
      "composition_notes": "painting fills upper 2/3 of frame, couple occupies lower foreground as soft bokeh shapes"
    },

    "subjects": {
      "male": {
        "wardrobe": "black suit or black formalwear, clean silhouette",
        "pose": "supporting the woman in a deep dip, one arm under her back, stable stance",
        "action": "kissing"
      },
      "female": {
        "wardrobe": "white/ivory elegant dress (simple satin or minimal bridal style)",
        "hair": "dark, straight or softly waved, falling with the dip",
        "pose": "deep dip backward, arms around his neck, kissing",
        "tone": "romantic and tasteful (not explicit)"
  }
```

## Stylized Nighttime Group Photo on Concrete Staircase

> Minimal fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "scene": "Stylized nighttime group photo on a minimalist concrete staircase",
  "setting": {
    "location": "Modern architectural interior or exterior stairwell",
    "time_of_day": "Night",
    "environment": "Smooth concrete walls and steps with minimal decor",
    "lighting": "Soft direct flash or controlled low-light photography"
  },
  "subjects": [
    {
      "type": "person",
      "gender_presentation": "Female {argument name="first subject name" default="Sadie Sink"} ",
      "appearance": {
        "hair": "long dark hair",
        "outfit": "neutral-toned  crop top with a long skirt featuring a high slit",
        "footwear": "barefoot"
      },
      "pose": "standing confidently on stairs",
      "expression": "composed, confident"
    },
    {
      "type": "person",
      "gender_presentation": "Female {argument name="second subject name" default="Madlyen cline"} ",
      "appearance": {
        "hair": "blonde hair styled up",
        "outfit": "bright red crop top with a long fitted skirt",
        "footwear": "barefoot",
        "accessories": "bracelets"
      },
      "pose": "siting centered with one leg forward",
      "expression": "confident, poised"
    }
  ],
  "composition": {
    "shot_type": "full-body  portrait",
    "camera_angle": "eye-level",
    "framing": "Two subjects evenly spaced across staircase steps"
  },
  "mood": [
    "fashion-forward",
    "confident",
    "editorial"
  ],
  "themes": [
    "modern fashion",
    "confidence",
    "minimalist aesthetics",
    "evening style"
  ],
  "use_cases": [
    "fashion editorial",
    "social media content",
    "branding imagery",
    "lifestyle photography"
  ]
}
```

## Luxury Wellness Lifestyle Vignettes (Four Scenes)

> Fotogerçekçi, minimal fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Billie Eilish 
{
  "overall_theme": {
    "description": "A curated series of four ultra-photorealistic vignettes showcasing a luxurious, wellness-focused lifestyle.",
    "mood": "Calm, serene, balanced, sophisticated, peaceful, rejuvenating.",
    "style": "Minimalist, high-end, contemporary, clean aesthetic, aspirational."
  },
  "subject": {
    "description": "Young woman.",
    "appearance": {
      "hair": "Long, dark brown, wavy, natural texture.",
      "skin": "Clear, glowing, natural.",
      "makeup": "No-makeup makeup look, dewy finish.",
      "physique": "Fit, toned."
    },
    "expression": "Serene, composed, gently smiling, focused."
  },
  "wardrobe": {
    "outfit_base": "Matching ribbed Light pink/pure pink activewear set.",
    "variations": [
      "Sleeveless crop top and high-waisted leggings.",
      "Long-sleeve crop top and high-waisted leggings."
    ],
    "style": "Comfortable, stylish, high-quality fabric."
  },
  "environmental_details": {
    "lighting": {
      "type": "Natural daylight.",
      "quality": "Soft, diffused, warm, bright.",
      "source": "Large windows (implied or visible)."
    },
    "color_palette": {
      "dominant": ["Warm Beige", "Cream", "White", "Marble Grey"],
      "accents": ["Green (plants)", "Gold (fixtures, details)", "Natural Wood", "Soft Purple (smoothie)"]
    },
    "materials": ["White Marble", "Light Wood", "Stone", "Ceramic", "Glass", "Linen"]
  },
  "scenes": [
    {
      "location": "Modern Luxury Kitchen",
      "environment": "White marble island and countertops, white shaker cabinets, gold hardware, integrated wine fridge, large window.",
      "pose": "Standing at the island, body angled slightly, looking down.",
      "action": "Whisking a hot beverage in a small bowl.",
      "props": ["Ceramic bowl", "Wooden whisk", "Steam", "Mug with 'H'", "Wine fridge"]
    },
    {
      "location": "High-End Bathroom",
      "environment": "Large backlit mirror, white marble vanity, white walls, orchid plant.",
      "pose": "Standing facing the mirror, one hand applying product to face.",
      "action": "Applying skincare.",
      "props": ["Cotton pad", "Skincare bottle", "Lit Diptyque candle", "Whole coconut", "Glass jars"]
    },
    {
      "location": "Minimalist Wellness Space",
      "environment": "Textured beige walls with curved arches, stone water fountain, eucalyptus in a vase.",
      "pose": "Full-body stretch, arms extended overhead, head tilted back, eyes closed.",
      "action": "Stretching.",
      "props": ["Stone water feature", "Large perfume bottle", "Eucalyptus vase"]
    },
    {
      "location": "Bright Café Corner",
      "environment": "Round white marble table, cane chair, large window overlooking a street.",
      "pose": "Sitting at the table, smiling while eating, holding a fork.",
      "action": "Eating avocado toast.",
      "props": ["Avocado toast on plate", "Purple smoothie in glass", "Fork", "Assouline "]
    }
  ]
}
```

## Hyper-Realistic Lifestyle Fashion Photo (Wool Poncho)

> Fotogerçekçi, lüks moda çekimi üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt": "Ultra photo-realistic full-body street-style photograph of a natural female model in her late 20s wearing a {argument name="garment color" default="charcoal gray"} asymmetric wool poncho identical to the reference, with elegant draped folds on one shoulder. The model is different from all previous references — she has shoulder-length wavy chestnut-brown hair, warm beige skin tone, and a relaxed, confident look. She is photographed outdoors in soft daylight, standing casually on a European street with a stone or marble wall background, giving a modern yet natural vibe. The outfit includes straight dark jeans, ankle boots, and a small leather crossbody bag. Lighting is soft natural daylight (around 5200 K), evenly diffused to highlight the wool texture and subtle shadows. Skin should look realistic with visible texture, eyes clear, and proportions humanly accurate. Captured with a DSLR 50 mm lens, f/4, ISO 200 for authentic focus depth. The result must look indistinguishable from a real photo — true fabric details, lifelike model expression, balanced exposure, and photographic realism.",
  "negative_prompt": "no stylized AI faces, no over-smooth skin, no symmetry artifacts, no HDR glow, no plastic look, no fantasy background, no motion blur, no duplicated limbs, no flat lighting, no cropped frame, no uncanny valley aesthetics.",
  "aspect_ratio": "4:5",
  "number_of_images": 1,
  "style": "hyper-realistic lifestyle fashion",
  "quality": "ultra",
  "safety_filter_level": "strict",
  "image_config": {
    "output_format": "png",
    "color_space": "sRGB",
    "resolution": "4k"
  }
}
```

## High-Fashion Studio Portrait with Strict Identity Lock

> Fotogerçekçi, minimal moda çekimi üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "generation_request": {
    "meta_data": {
      "tool": "NanoBanana Pro",
      "task_type": "photoreal_high_fashion_studio_portrait",
      "version": "v1.0_BLACK_DEEP_V_GOLD_CHAIN_STUDIO_NO_TEXT",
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
        "no_age_shift": true,
        "preserve_skin_texture": true,
        "preserve_facial_proportions": true
      }
    },

    "output_settings": {
      "aspect_ratio": "4:5",
      "orientation": "portrait",
      "resolution_target": "ultra_high_res",
      "render_style": "luxury_fashion_studio_editorial",
      "sharpness": "natural_camera_sharpness",
      "film_grain": "very_subtle",
      "dynamic_range": "natural_not_hdr",
      "color_grade": "clean_neutral_high_key",
      "skin_rendering": "real_skin_microtexture_no_plastic"
    },

    "camera": {
      "camera_type": "full_frame_studio_camera",
      "lens": "85mm_prime",
      "aperture": "f/4",
      "depth_of_field": "moderate",
      "focus": "eyes_and_face_priority",
      "white_balance": "studio_neutral",
      "processing": "no_ai_sharpening_no_hdr"
    },

    "lighting": {
      "type": "clean_studio_lighting",
      "key_light": "large_softbox_front_high",
      "fill_light": "gentle_balanced_fill",
      "contrast": "medium",
      "shadows": "soft_defined",
      "highlights": "controlled_on_skin_and_jewelry"
    },

    "wardrobe_and_styling": {
      "dress": "black_deep_v_neck_evening_dress",
      "fabric_behavior": "matte_smooth_fabric_with_clean_lines",
      "necklace": "bold_gold_chain_statement_necklace",
      "bracelet": "single_gold_statement_cuff",
      "earrings": "none_or_minimal",
      "fashion_style": "modern_luxury_editorial"
    },

    "hair_and_makeup": {
      "hair": "long_dark_hair_sleek_natural",
      "part": "center_or_soft_side_part",
      "makeup_style": "soft_glam_editorial",
      "eyes": "neutral_brown_with_defined_lashes",
      "skin_finish": "natural_luminous",
      "lips": "soft_nude_satin"
    },

    "posing_and_composition": {
      "pose": "one_hand_near_neck_other_relaxed",
      "shoulders": "open_and_confident",
      "expression": "calm_sensual_downward_gaze",
      "camera_angle": "slightly_above_eye_level",
      "framing": "upper_body_editorial_crop"
    },

    "background": {
      "environment": "studio",
      "background_color": "pure_clean_white",
      "texture": "seamless",
      "distractions": "none"
    },

    "creative_prompt": {
      "scene_summary": "A high-fashion studio portrait of a woman wearing a black deep V-neck dress with a bold gold chain necklace. Clean white background, refined studio lighting, modern luxury aesthetic, and a calm, sensual editor"
    }
  }
}
```

## Sydney Sweeney Red Carpet Low-Angle Portrait Prompt

> Fotogerçekçi, minimal portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_type": "text-to-image",
  "subject": {
    "identity": "Sydney Sweeney, 100% exact likeness and face from reference photos",
    "appearance": "Long wavy blonde hair worn loose and flowing over shoulders, fair glowing skin, confident expression with subtle smile",
    "accessories": "Dainty bracelet on right wrist, minimal earrings"
  },
  "attire": {
    "upper_body": "Sparkling white sequined halter bodice with extreme deep plunging V-neckline and small decorative bow detail just under the bust",
    "lower_body": "Long, dramatic flowing white skirt/train with luxurious white feather trim at the hem, held slightly open/displayed by the subject's hand",
    "legwear": "Bare toned legs",
    "footwear": "Elegant pointed-toe stiletto pumps in white or metallic silver"
  },
  "composition": {
    "camera_angle": "Extreme low angle (worm's-eye view), looking up at the subject from near floor level",
    "perspective": "Dramatic foreshortening that emphasizes the subject's height, long legs, and towering presence",
    "framing": "Full body shot strongly dominated by foreground legs, shoes, and flowing feathered skirt"
  },
  "environment": {
    "location": "Red carpet premiere event",
    "background": "Large repeated dimensional signage of 'The HOUSEMAID' in white serif font on deep maroon backdrop with Lionsgate and Audible logos",
    "surface": "Classic red carpet floor"
  },
  "style": {
    "medium": "Digital photography, celebrity red carpet portrait",
    "lighting": "Professional event flash and ambient lighting, glossy highlights on sequins, feathers, skin, and shoes, high contrast with dramatic shadows",
    "quality": "High resolution, 8k, photorealistic, ultra-sharp focus on fabric sparkle, feather details, and facial features"
  }
}
```

## High-Fashion Studio Portrait with Identity Lock

> Minimal, fütüristik moda çekimi üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Create a high-fashion studio portrait of a man, using the attached reference photo for face and appearance, with a bold, artistic aesthetic.

The man is captured in sharp side profile, standing against a monochromatic gradient background blending deep violet and smoky gray, evoking a mysterious, futuristic mood.

Outfit:

Charcoal gray turtleneck, elongating the neck and creating dramatic contrast with the background.

Lighting:

Moody, sculptural shadows emphasizing cheekbones and jawline.

Subtle purple-blue rim light outlining the face, adding depth and a futuristic glow.

Art direction:

Inspired by Vogue Homme and Numero Homme editorial photography.

A balance of elegance, avant-garde, and surreal minimalism.

Technical details: Leica SL2 + 85mm

f/1.2 lens, aperture f/2.0, ISO 100, shutter 1/200s.

Ultra-high resolution 8K, perfect for luxury magazine covers.
```

## Fashion Photography Portrait in White Corset Dress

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
      "item": "White mini corset dress",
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
      "type": "Bright natural sunlight ({argument name="time of day" default="Golden Hour"} or Mid-day)",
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

## Ultra-Photorealistic Cinematic Side Profile Portrait Prompt

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_type": "ultra-photorealistic portrait photography",
  "visual_style": {
    "aesthetic": "editorial, cinematic, premium",
    "vibe": "confident, elegant, eye-catching",
    "realism": "high-end professional realism"
  },
  "composition": {
    "framing": "mid-to-full body shot",
    "camera_angle": "side profile (90-degree side pose)",
    "subject_position": "slightly off-center for dynamic balance",
    "perspective": "clean side silhouette emphasis"
  },
  "subject": {
    "description": "fit, confident individual with graceful posture",
    "pose": "classic side pose with shoulders relaxed, spine elongated",
    "body_language": "poised, strong yet soft",
    "expression": "calm confidence with subtle intensity",
    "gaze": "looking forward or slightly downward"
  },
  "facial_details": {
    "emotion": "self-assured, composed",
    "micro_details": "sharp jawline, clean profile, natural skin texture"
  },
  "wardrobe": {
    "clothing": "form-fitting athletic or minimalist outfit",
    "textures": "smooth, matte fabric",
    "color_tones": "neutral or monochrome ({argument name="clothing color" default="black, beige, charcoal"})"
  },
  "lighting": {
    "type": "directional studio lighting",
    "quality": "soft but sculpting",
    "direction": "side-lit to enhance contours and depth",
    "highlight_focus": "face profile and body curves",
    "shadow_style": "gentle falloff shadows"
  },
  "color_palette": {
    "primary": [
      "soft neutrals",
      "warm skin tones",
      "muted shadows"
    ],
    "mood": "clean, elegant, modern"
  },
  "environment": {
    "location": "minimal studio or clean indoor space",
    "background": "simple gradient or solid tone",
    "atmosphere": "quiet, focused, premium"
  },
  "camera_details": {
    "lens": "50mm or 85mm portrait lens",
    "focus": "sharp focus on subject profile",
    "depth_of_field": "moderate background blur",
    "resolution": "editorial-grade clarity"
  },
  "quality_control": {
    "skin_realism": "natural texture, no plastic look",
    "anatomy_accuracy": "correct proportions",
    "ai_artifacts": "none"
  },
  "overall_mood": "strong, stylish, confident",
  "intended_use": {
    "primary": "viral post on X",
    "secondary": "fitness, lifestyle, personal branding content"
  }
}
```

## Monochrome Cinematic Fashion Portrait (Billie Eilish Likeness)

> Sinematik, minimal moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "project_metadata": {
    "title": "Billie Eilish Luxury Editorial",
    "format": "Cinematic Fashion Portrait",
    "output_quality": "High-End Magazine Cover",
    "aspect_ratio": "3:4"
  },
  "scene_global_settings": {
    "color_profile": {
      "mode": "Pure Monochrome",
      "toning": "Film-grade Black & White",
      "chroma_shift": 0,
      "color_contamination": false
    },
    "atmosphere": {
      "mood": "Moody, Intimate, Powerful",
      "energy": "Luxury fashion house",
      "vibe": "Quiet intensity / minimalism"
    }
  },
  "subject_specifications": {
    "identity": {
      "name": "{argument name="subject name" default="Billie Eilish"}",
      "age_group": "Adult",
      "likeness_fidelity": 1.0
    },
    "facial_geometry": {
      "symmetry": "Striking",
      "lips": "Full, sculpted, slightly parted",
      "jawline": "Strong, elegant",
      "cheekbones": "High, defined",
      "eyes": "Almond-shaped, heavy-lidded"
    },
    "behavioral_attributes": {
      "expression": "Editorial facial control",
      "gaze": "Direct, unapologetic, slow-burning intensity",
      "personality_layer": "Composed dominance, unbothered confidence"
    },
    "physical_rendering": {
      "physique": "Slim yet curvy silhouette",
      "anatomy_focus": ["Elegant neck", "Collarbone line", "Natural bust shape"],
      "skin_texture": {
        "finish": "Realistic, non-plastic",
        "details": ["Visible natural pores", "Soft highlight roll-off", "Subtle glow"],
        "smoothing_level": 0
      },
      "hair_styling": {
        "texture": "Wet-look, dark",
        "style": "Messy editorial / controlled chaos",
        "detail": "Loose individual strands across face"
      }
    }
  },
  "wardrobe_details": {
    "outerwear": {
      "material": "Black leather",
      "item": "Fitted jacket",
      "state": "Partially unzipped",
      "texture_focus": "Visible grain"
    },
    "accessories": [
      {
        "item": "Black neck wrap/scarf",
        "purpose": "Layered depth/mystery"
      },
      {
        "item": "Sunglasses",
        "placement": "Resting on head"
      }
    ]
  },
  "technical_execution": {
    "camera_config": {
      "framing": "Medium-close (chest-up)",
      "angle": "Eye-level, slight upward chin tilt",
      "focal_length": "85mm",
      "depth_of_field": "Shallow (f/1.8 - f/2.8 look)",
      "focus_target": "Eyes and facial features"
    },
    "lighting_logic": {
      "setup": "Classic Studio Portrait",
      "key_light": "Front-left, directional, soft",
      "rim_light": "Subtle hair/shoulder separation",
      "shadow_quality": "Sculpting, gentle gradients"
    },
    "digital_film_stock": {
      "grain_intensity": "Subtle",
      "black_point": "Rich, non-crushed",
      "white_point": "Clean, non-blown",
      "contrast_curve": "Cinematic / High-contrast"
    }
  }
}
```

## Couture Gown with Sculptural Gold Corset Editorial

> Fotogerçekçi, sinematik fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
High fashion editorial portrait, couture halter draped silk gown in ivory, sculptural gold filigree corset breastplate like antique baroque jewelry, hyper-detailed metalwork, micro-engraved floral vines, gemstone pinpoints, museum-grade craftsmanship, soft studio backdrop, cinematic fashion lighting, 85mm lens look, shallow depth of field, ultra realistic fabric sheen, no text, no logo
```

## Ana de Armas High-Fashion Cinematic Portrait Prompt

> Fotogerçekçi, sinematik moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_prompt": {
    "subject": {
      "description": "A young woman with shoulder-length, wavy brunette hair.",
      "celebrity_reference": "Resemblance to Ana de Armas.",
      "pose": "Standing confidently, one foot stepped forward, looking slightly upward and to the left.",
      "expression": "Serious, alluring, confident."
    },
    "attire": {
      "top": "Red silk or satin halter-neck top, sleeveless, draped fit.",
      "bottom": "Black fitted mini skirt.",
      "shoes": "Black strappy high-heeled sandals with square toes.",
      "accessories": "Small black leather shoulder bag held loosely in the left hand."
    },
    "environment": {
      "location": "A classical stone balcony or terrace.",
      "architecture": "Ornate beige stone balustrades (railings) with weathered texture, European architectural style.",
      "background": "Clear, bright blue sky with a hint of distant buildings on the right."
    },
    "lighting": {
      "type": "Golden hour / Late afternoon sun.",
      "direction": "Warm, direct sunlight hitting the subject from the front-left, creating defined shadows.",
      "atmosphere": "Warm, sunny, summery."
    },
    "camera_settings": {
      "angle": "Extreme low angle (worm's-eye view) looking up at the subject.",
      "framing": "Full body shot, vertical orientation.",
      "lens_effect": "Wide angle to exaggerate the height and the perspective of the balcony railing.",
      "style": "High-fashion photography, cinematic, photorealistic, high resolution, sharp focus."
    }
  }
}
```

## Tropical Beach Night Glamour Shot Prompt

> Sahil sahnesi üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Use the same face from the reference image without changing facial features 
{
  "subject": {
    "gender": "female",
    "features": "doe-eyed, full lips with pink gloss, high-arched eyebrows, soft facial contour",
    "hair": "voluminous {argument name="hair color" default="strawberry blonde"}, wavy, tousled texture, wind-swept",
    "makeup": "soft-glam, shimmering lilac eyeshadow, inner corner highlight, heavy rosy blush on cheeks and nose, fluttery eyelashes",
    "pose": "reclined, hand gently touching chin, direct gaze at camera, relaxed posture",
    "tattoos": "small crescent moon on left shoulder"
  },
  "fashion_and_accessories": {
    "clothing": "{argument name="clothing color" default="pink"} sequined tube dress, thin beaded straps, shimmering texture",
    "jewelry": [
      "multiple stacked gold bangles on both wrists",
      "thin silver band rings",
      "delicate gold necklace"
    ]
  },
  "environment": {
    "setting": "tropical beach at night",
    "background_elements": ["palm tree trunk", "palm fronds", "white sand", "dark night sky"],
    "lighting": "soft frontal flash, cool-toned ambient night light, highlighting skin texture and sequins"
  },
  "technical_style": {
    "medium": "high-resolution digital photography",
    "aesthetic": "social media influencer style, soft focus, dreamy, ethereal",
    "color_palette": ["rose pink", "gold", "sandy beige", "midnight blue", "soft lilac"],
    "composition": "medium close-up, slightly high-angle shot"
  }
}
```

## High-Contrast Black and White Editorial Portrait with Face Reference

> Minimal portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Use the attached image of the model as facial reference and physical features. Black and white high-fashion editorial portrait of uploaded person, wearing a loose white blouse. She poses with one arm raised, partially covering her face while holding her hair up, creating a dramatic and artistic composition. Her gaze is intense and captivating, directed toward the camera, exuding a strong, enigmatic aura. Background: minimalist plain wall with sharp natural daylight casting defined shadows, adding depth and contrast. Lighting: harsh natural sunlight, high-contrast setup highlighting facial contours, sharp cheekbones, and texture of the hair and fabric. Pose: bold and expressive, arm lifted framing the face, emphasizing raw emotion and editorial style. Camera: eye-level angle, close-up framing focusing on facial expression, texture, and dramatic shadow play. Captured with a Canon EOS R5 full-frame DSLR, 85mm f/1.8 lens for crisp detail, tonal depth, and fine grain. Style: high-fashion editorial in monochrome.
```

## High-Contrast Flash Portrait with Identity Lock

> Minimal portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
A high-resolution, close-up editorial-style portrait of a young woman standing against a textured gray concrete wall, captured with direct on-camera flash that creates a raw, moody, high-contrast aesthetic. She is positioned slightly angled to the side with her head tilted back and chin lifted, giving an effortlessly cool, candid expression. Her face has a fair, smooth complexion with a natural sheen from the flash, soft rosy blush across the cheeks, minimal eye makeup, lightly defined brows, and glossy natural pink lips that are slightly parted, conveying a relaxed yet confident mood. Wispy strands of her dark brown hair fall loosely across her face, partially covering one eye, while the rest of her hair is pulled back into a low, casual style, enhancing the spontaneous, fashion-editorial feel. Her eyes look slightly upward and past the camera, adding to the detached, artistic vibe. She is wearing a loose-fitting white oversized T-shirt with bold red typography reading “{argument name="t-shirt text" default="CALIFORNIA"}” across the chest, along with smaller black text underneath, giving a casual streetwear aesthetic. Small, subtle stud earrings are visible, adding minimal detail without distracting from the overall look. The lighting is harsh and frontal, producing sharp shadows behind her on the wall and emphasizing skin texture, hair strands, and fabric folds, while the background remains simple and uncluttered. The color palette is muted and neutral—gray wall, white shirt, and red lettering—allowing the subject’s face and expression to remain the focal point. The overall atmosphere feels intimate, modern, slightly gritty, and effortlessly stylish, like a candid fashion snapshot captured at night with flash photography. Use this uploaded photo as the only and exact face reference. The generated image must use this same face exactly as shown, without any changes to identity, facial structure, or expression.
```

## Foaming Black Sheet Mask Skincare Ad Prompt

> Minimal, lüks kadın figürlü görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A skincare advertisement featuring a cheerful young Japanese female model wearing a black sheet mask fabric that is actively foaming. Soft white bubbles are forming across the surface of the black fabric mask, emphasizing its deep-cleansing action and luxurious texture. The model smiles brightly, creating a fresh, positive mood. She wears a white sleeveless top, providing clean contrast with the dark mask. In one hand, she holds a black glossy mask pouch with a minimal, modern design. The background is a soft pastel blue, and the entire scene is illuminated with cool-toned professional studio lighting. The overall composition is clean, clinical, and premium highlighting the purifying effect of the foaming black sheet mask and the sophisticated appeal of the black glossy product packaging. --chaos 5 --ar 3:4 --raw
```

## Newspaper Dress Editorial Prompt

> Fotogerçekçi, sinematik fotoğraf üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Use the same face from the reference image without changing facial features 
{
  "subject": {
    "description": "Young woman with soft, youthful features and long, wavy {argument name="hair color" default="honey-blonde"} hair.",
    "pose": "Frontal view, hands raised to the sides of her head running through her hair, looking directly at the camera with a neutral expression.",
    "clothing": "A strapless, form-fitting dress constructed entirely from overlapping strips of {argument name="clothing material" default="newspaper"} with visible black text and headlines."
  },
  "environment": {
    "background": "A wall completely covered in layers of old newspaper pages, creating a monochromatic, text-heavy backdrop.",
    "atmosphere": "Studio-style fashion photography, editorial aesthetic."
  },
  "lighting_and_color": {
    "lighting": "Soft, diffused front lighting; even illumination with minimal harsh shadows, highlighting the texture of the paper and the smoothness of the skin.",
    "color_palette": "Muted and monochromatic tones of beige, cream, and grey from the newsprint, contrasted with warm, natural skin tones and blonde hair."
  },
  "technical_details": {
    "camera_settings": "Shot on 85mm lens, f/2.8, sharp focus on the eyes, shallow depth of field slightly softening the background texture.",
    "quality": "High resolution, 8k, photorealistic, cinematic texture, detailed paper grain."
  }
}
```

## Fashion Editorial Portrait with Graphic Overlay Prompt

> Lüks, stüdyo ışıklı moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "meta": {
    "image_quality": "High",
    "image_type": "Editorial/Fashion Photography with Graphic Overlay",
    "resolution_estimation": "High resolution, likely 1080x1350 or similar portrait aspect ratio",
    "file_characteristics": {
      "compression_artifacts": "Low",
      "noise_level": "Low",
      "lens_type_estimation": "Portrait lens (approx 85mm), shallow depth of field simulated or real"
    }
  },
  "global_context": {
    "scene_description": "A stylized fashion editorial composition featuring a side-profile portrait of a young woman with short, wavy brown hair. She is framed within a thin white rectangular outline against a dark, matte charcoal-grey background. To her left, outside the frame, is white typography including a logo and a quote. The lighting is soft and moody, highlighting her facial features and hair texture.",
    "environment_type": "Studio",
    "time_of_day": "Indiscernible/Controlled Studio Lighting",
    "weather_atmosphere": "Serene, Sophisticated, Melancholic, Elegant",
    "lighting": {
      "source": "Artificial Studio Softbox",
      "direction": "Front-left relative to the model (illuminating face profile) with subtle rim lighting on hair",
      "quality": "Soft, Diffused",
      "color_temperature": "Neutral to slightly warm on skin tones"
    },
    "color_palette": {
      "dominant_hex_estimates": [
        "#2C2F33",
        "#3A3D42",
        "#E8CBBF",
        "#5D4B42"
      ],
      "accent_colors": [
        "#FFFFFF",
        "#D48C7D"
      ],
      "contrast_level": "Medium-High (due to dark background vs pale skin/white text)"
    }
  },
  "composition": {
    "camera_angle": "Eye-level",
    "framing": "Medium close-up (Head and shoulders)",
    "depth_of_field": "Medium (Subject sharp, background uniform)",
    "focal_point": "The model's face in profile and the white typography",
    "symmetry_type": "Asymmetrical balance (Text on left, Subject on right)",
    "rule_of_thirds_alignment": "Model's face aligns with the right vertical third line; Text aligns with the upper-left intersection area"
  },
  "objects": [
    {
      "id": "obj_001",
      "label": "Background",
      "category": "Backdrop",
      "location": {
        "relative_position": "Full Frame",
        "bounding_box_percentage": {
          "x": 0.0,
          "y": 0.0,
          "width": 1.0,
          "height": 1.0
        }
      },
      "dimensions_relative": "Full canvas",
      "distance_from_camera": "Far",
      "pose_orientation": "Vertical plane",
      "material": "Matte paper or digital fill",
      "surface_properties": {
        "texture": "Smooth with very fine grain",
        "reflectivity": "None",
        "micro_details": "Uniform color",
        "wear_state": "New"
      },
      "color_details": {
        "base_color_hex": "#2C2F33",
        "secondary_colors": [],
        "gradient_or_pattern": "Subtle vignetting or lighting falloff towards cor"
    }
  }
}
```

## Futuristic Neo-Kimono Display Window Prompt (Part 1)

> Minimal, fütüristik kadın figürlü görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "subject": {
    "type": "stunning_east_asian_woman_with_Japanese_gravure_idol_aesthetic",
    "framing": "medium_shot_waist_up_portrait_inside_a_luxury_display_window",
    "age_vibe": "youthful_innocent_early_20s_with_a_pure_and_healing_atmosphere",
    "features": {
      "face_structure": "small_oval_shaped_face_with_soft_youthful_contours_and_refined_chin",
      "eyes": "very_large_and_perfectly_round_doe-like_misty_dark_brown_eyes_with_a_soft_innocent_and_sparkling_gaze_looking_straight_into_the_camera_lens",
      "nose": "high_prominent_and_straight_nose_bridge_with_a_refined_delicate_tip",
      "hair": "chic_high_ponytail_in_pale_blonde_silky_and_straight_texture_with_light_airy_see_through_bangs",
      "expression": "pure_and_healing_expression_with_a_soft_dewy_half-smile_radiating_warmth_and_gentle_allure"
    },
    "skin_texture": {
      "description": "ultra-smooth_spotless_translucent_skin_with_a_moist_clear_texture_free_of_moles",
      "details": [
        "zero_blemish_perfectly_clear_and_smooth_surface",
        "no_moles_or_freckles",
        "soft_natural_skin_pores",
        "delicate_natural_pinkish_undertones"
      ],
      "makeup": "natural_translucent_makeup_wet-look_nude_pink_lip_gloss_and_soft_natural_eyebrows"
    },
    "pose_structural_lock": {
      "overall": "mannequin-like_poise_static_and_graceful_standing_on_a_minimalist_display_pedestal,_positioned_in_a_full_frontal_view_facing_the_camera_directly",
      "arms": "one_arm_slightly_bent_holding_a_structured_clutch_in_a_curated_fashion_pose",
      "hands": "delicate_fingers_showcasing_unique_rings_soft_grip_on_bag",
      "shoulders": "relaxed_posture_emphasizing_the_garments_architectural_shoulders"
    }
  },
  "apparel_specification": {
    "runway_outfit_main_piece": {
      "description": "Futuristic_deconstructed_neo-kimono_couture_ensemble",
      "material": "A_striking_contrast_of_traditional_silk_brocade_with_subtle_metallic_silver_patterns,_interfaced_with_panels_of_transparent_structured_thermoplastic_(TPU)_and_laser-cut_white_leather",
      "silhouette
```

## Surreal Product Composite: Subject Emerging from Cracked Phone Screen

> Fotogerçekçi, sinematik fantastik sahne üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "resolution": "8K UHD",
  "style": "photorealistic AI-edited composite, cinematic realism",
  "scene_type": "surreal product-style composition",
  "camera": {
    "angle": "slightly elevated top-down angle",
    "focus": "sharp foreground with shallow depth of field",
    "lens_effects": [
      "natural depth of field",
      "high clarity",
      "macro-level liquid detail"
    ]
  },
  "environment": {
    "surface": "wooden table with visible grain texture",
    "lighting": {
      "type": "soft natural daylight",
      "direction": "from upper left",
      "shadows": "soft realistic shadows under objects"
    },
    "background": {
      "indoor": true,
      "elements": [
        "blurred interior background",
        "snowy outdoor scenery visible inside phone screen in one image"
      ]
    }
  },
  "main_object": {
    "smartphone": {
      "position": "lying flat on wooden table",
      "orientation": "vertical portrait orientation",
      "color": "black",
      "screen_state": "visibly cracked glass with radial fracture lines",
      "screen_interaction": "screen appears broken outward, allowing subject to emerge"
    }
  },
  "human_subject": {
    "visibility": "upper body visible through phone screen",
    "expression": "wide smile, visible teeth",
    "eye_direction": "looking toward the viewer",
    "gender_presentation": "female-presenting",
    "hair": {
      "color": "light brown",
      "style": "loose, shoulder-length"
    },
    "clothing_variants": [
      {
        "outfit": "casual indoor look",
        "details": "neutral top visible behind phone screen"
      },
      {
        "outfit": "winter clothing",
        "details": [
          "dark padded jacket",
          "light turtleneck sweater",
          "black gloves",
          "black fur hat"
        ]
      }
    ]
  },
  "action": {
    "primary_action": "soda being poured into a transparent plastic cup",
    "motion": "liquid splash frozen mid-air",
    "liquid_behavior": [
      "visible carbonation bubbles",
      "splash droplets",
      "overflow splash effect"
    ]
  },
  "beverage": {
    "type": "cola",
    "cup": {
      "material": "transparent plastic",
      "filled_with": "dark carbonated soda with ice",
      "logo": "{argument name="beverage brand" default="Pepsi"} logo clearly visible"
    },
    "bottle": {
      "material": "plastic",
      "label": "Pepsi branding visible",
      "condition": "condensation droplets on bottle surface",
      "held_by": "human hand entering frame from top right"
    }
  },
  "secondary_objects": [
    {
      "object": "book",
      "position": "left side of phone",
      "color": "light beige cover",
      "state": "closed"
    },
    {
      "object": "pen",
      "position": "near book on table",
      "color": "black",
      "orientation": "diagonal"
    }
  ],
  "effects": {
    "surreal_elements": [
      "subject emerging from phone screen",
      "phy"
    ]
  }
}
```

## Ultra Photorealistic Wet Skin Macro Portrait Prompt

> Fotogerçekçi, minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_type": "Ultra Photorealistic Portrait",
  "subject": {
    "demographics": "Young woman",
    "perspective": "Side profile view (facing left)",
    "appearance": {
      "skin": {
        "texture": "Hyper-realistic, wet skin texture with visible pores, natural flushed redness on cheeks",
        "details": "Multiple clear water droplets clinging to the face, white soapy foam/suds along the jawline, neck, and collarbone",
        "wetness": "A single distinct water droplet dripping from the chin"
      },
      "hair": {
        "color": "Silver / Platinum Blonde",
        "style": "Slicked back, completely wet, strands defined by water",
        "texture": "Fine, straight"
      },
      "face": {
        "eyes": "Closed, relaxed eyelids",
        "brows": "Natural, unshaped",
        "lips": "Soft, natural pink, slightly parted",
        "expression": "Serene, calm, spa-like relaxation"
      }
    }
  },
  "pose": {
    "head_position": "Turned 90 degrees to the left showing full profile",
    "body": "Shoulders bare (suggesting nudity or strapless top), neck elongated",
    "action": "Standing or sitting still while bathing/washing face"
  },
  "styling": {
    "makeup": "No makeup / fresh face aesthetic",
    "elements": "White soap suds/foam running down the neck and chest",
    "vibe": "Clean beauty, skincare campaign, raw and organic"
  },
  "environment": {
    "setting": "Minimalist studio or bathroom setting",
    "background": "Solid neutral beige / tan color",
    "details": "Clean, uncluttered, focus entirely on the subject"
  },
  "lighting": {
    "type": "Soft diffused studio lighting",
    "quality": "Even illumination, soft highlights on the wet skin and water droplets",
    "shadows": "Gentle modeling shadows under the jaw and ear",
    "direction": "Side lighting accentuating the profile"
  },
  "camera_settings": {
    "shot_type": "Close-up portrait / Headshot",
    "lens": "85mm or 105mm Macro lens",
    "aperture": "f/2.8 to f/4.0 (keeping the face sharp while softening the hair slightly)",
    "focus": "Sharp focus on the eyelashes and water droplets on the cheek",
    "shutter_speed": "1/200s (to freeze the dripping water)"
  },
  "technical_details": {
    "resolution": "8k",
    "quality_tags": [
      "Ultra-detailed",
      "Macro photography",
      "Subsurface scattering",
      "Wet skin shader",
      "Ray tracing",
      "Unreal Engine 5 render style",
      "Raw photo quality"
    ],
    "mood": "Intimate, cleansing, peaceful, sensory"
  }
}
```

## AI-Generated Face Cinematic Portrait Prompt (Dual-Tone Lighting)

> Sinematik, lüks portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A cinematic close-up editorial portrait of a slim young adult man with distinctly AI-generated facial features. He wears a sleek black suit paired with a dark blazer and a black turtleneck. The subject holds a confident, direct gaze into the camera with a subtle, effortless smirk. The background is a seamless, vivid orange studio backdrop.
Shot on an 85mm lens, f/4, ISO 100, shutter speed 1/200s. Cinematic dual-tone lighting setup: a warm orange key light softly illuminating the face, complemented by cool blue rim highlights defining the jawline and shoulders. High fashion editorial aesthetic, sharp focus on the subject, smooth tonal gradients, premium studio photography look, modern, polished, and dramatic.
```

## Wild Style Fashion Editorial Portrait

> Fotogerçekçi, minimal moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "type": "image_generation",
  "style": "hyper-realistic fashion editorial portrait",
  "subject": {
    "gender": "young woman",
    "facial_features": "unchanged, realistic skin texture",
    "expression": {
      "eye_contact": "direct",
      "mood": "calm, confident, self-assured",
      "lips": "slightly parted"
    }
  },
  "hair": {
    "type": "wave hair",
    "length": "medium-length",
    "volume": "voluminous",
    "style": "{argument name="hair style" default="wild"} ",
    "bangs": "soft bangs framing the forehead",
    "texture": "fluffy, airy, sunlit",
    "details": "visible texture and natural movement"
  },
  "pose": {
    "position": "sitting",
    "legs": "one knee slightly raised",
    "body_language": "leaning forward toward the camera",
    "arms": {
      "one_arm": "resting on thigh",
      "other_arm": "subtly supporting posture"
    },
    "camera_angle": "slightly low angle",
    "vibe": "confident and relaxed"
  },
  "outfit": {
    "top": {
      "type": "sleeveless black ribbed crop top",
      "neckline": "high neckline",
      "fit": "fitted silhouette",
      "style": "minimalist, edgy"
    },
    "bottom": {
      "type": "high-waisted black loose-fit trousers",
      "fabric": "soft matte fabric",
      "style": "modern bohemian meets streetwear"
    }
  },
  "accessories": {
    "waist": {
      "item": "layered silver chain belt",
      "details": "ethnic and vintage-inspired medallions",
      "centerpiece": "turquoise stone",
      "style": "boho-luxury statement"
    },
    "jewelry": [
      "medium-sized silver hoop earrings",
      "thin silver chain necklace",
      "minimal silver rings"
    ]
  },
  "makeup": {
    "style": "soft glam editorial",
    "skin": "flawless matte skin with visible natural freckles",
    "blush": "warm peach blush on cheeks and nose",
    "contour": "subtle contouring",
    "brows": "defined natural brows",
    "eyes": {
      "eyeshadow": "soft brown with smooth blending",
      "eyeliner": "light eyeliner",
      "lashes": "long natural lashes"
    },
    "lips": "bold deep red matte lipstick (main focal point)"
  },
  "lighting": {
    "type": "golden hour sunlight",
    "direction": "side lighting",
    "effects": [
      "warm highlights on curls and skin",
      "soft cinematic shadows"
    ]
  },
  "background": {
    "location": "indoor",
    "style": "artistic",
    "tones": "muted"
  },
  "camera": {
    "lens": "85mm",
    "aperture": "f/1.8",
    "depth_of_field": "shallow",
    "look": "cinematic",
    "resolution": "high"
  },
  "photography_style": [
    "ultra-detailed",
    "high-fashion editorial",
    "realistic skin texture",
    "cinematic lighting",
    "Vogue-style mood"
  ]
}
```

## Grounded Realism Street Portrait Prompt

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "scene": "Urban street portrait on a quiet city sidewalk",
  "subject": {
    "gender": "female",
    "age_range": "late 20s to early 30s",
    "expression": "neutral, introspective, calm confidence",
    "pose": "standing casually, leaning slightly against a brick wall, weight shifted to one leg, arms relaxed",
    "gaze": "looking directly at camera, unfazed, understated presence"
  },
  "wardrobe": {
    "outerwear": "black leather jacket with natural wear and soft creases",
    "top": "dark charcoal ribbed tank top",
    "bottom": "high-waisted tailored wool trousers in muted grey",
    "accessories": "small dark leather crossbody bag, minimal jewelry",
    "styling_notes": "effortless, functional, lived-in fashion, no trend exaggeration"
  },
  "hair_and_makeup": {
    "hair": "natural medium-length hair, loose and slightly wind-touched, no styling product shine",
    "makeup": "minimal or none, natural skin texture visible, subtle under-eye shadows, real pores"
  },
  "environment": {
    "location": "narrow city street with brick wall and storefronts",
    "background": "softly out-of-focus bicycles and pedestrians in the distance",
    "era_feel": "timeless contemporary, everyday realism"
  },
  "lighting": {
    "type": "natural overcast daylight",
    "direction": "soft frontal with gentle side falloff",
    "contrast": "low to medium contrast",
    "notes": "no harsh highlights, no dramatic rim light"
  },
  "camera": {
    "lens": "50mm full-frame look",
    "framing": "full-body portrait, eye-level perspective",
    "depth_of_field": "moderately shallow, subject separated subtly from background",
    "movement": "static, documentary stillness"
  },
  "color_and_texture": {
    "color_palette": "muted earth tones, soft greys, natural skin tones",
    "texture": "visible fabric weave, brick texture, light film grain",
    "grading": "neutral, slightly cool, filmic, no teal-orange"
  },
  "aesthetic_constraints": [
    "no plastic skin",
    "no beauty retouching",
    "no cinematic exaggeration",
    "no fashion editorial posing",
    "no artificial glow",
    "avoid AI symmetry"
  ],
  "overall_vibe": "quiet confidence, observational, grounded realism, modern street portrait"
}
```

## LANEIGE Water Sleeping Mask Product Video Prompt (Slow Motion)

> Minimal, lüks logo üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Begin in a deep midnight-blue studio environment with a smooth matte surface, soft directional moonlight casting clean architectural shadows across the scene; the camera starts low and close, performing a slow, deliberate push-in as the open jar of LANEIGE Water Sleeping Mask EX sits centered and grounded, the translucent blue jar pristine with the logo crisp and readable; motion builds as the gel cream inside subtly rises and folds in ultra-slow motion, forming a silky peak that glistens under evolving highlights, emphasizing hydration and texture without exaggeration; faint, cool mist drifts horizontally at surface level, controlled and minimal, while micro-reflections glide across the jar walls and lid rim; the camera transitions into a refined macro glide with a restrained micro-orbit, revealing the gel’s glassy translucence, smooth viscosity, and premium formulation detail as light softly wraps the product; lighting remains cool, calming, and intentional with a gentle rim light separating the jar from the background and no harsh contrast; end on a composed hero frame with the jar perfectly centered, gel peak settled in a sculptural form, shadows stabilized, and the scene locked into a luxurious, sleep-focused skincare commercial finish with zero generic looping or filler motion.

Image 2 Prompt:-

Create a dramatic luxury skincare film featuring a single amber glass pump bottle standing perfectly centered on a stone pedestal in a natural forest-inspired set. Moss, small rocks, and soft pine branches frame the scene. The mood is cinematic, moody, and premium—like a high-budget luxury beauty campaign.
```

## Urban Streetwear Portrait Prompt

> Fotogerçekçi, sinematik moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Sunlit urban streetwear portrait of a stylish young western woman sitting casually on a concrete sidewalk in front of a closed metal garage door with retro {argument name="graffiti style" default="Street Fighter 2"} inspired graffiti. SHe wears a bright {argument name="shirt color" default="yellow"} oversized shirt with layered silver chains, baggy jeans with worn graphic patches, and yellow white sneakers. Vintage 90s headphones on, calm and confident expression. Soft natural light with subtle glow, cinematic urban editorial mood, slightly high angle, realistic skin tones, textured details.
```

## Sunlit Urban Streetwear Portrait with Retro Graffiti

> Sinematik, retro moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Sunlit urban streetwear portrait of a stylish young man sitting casually on a concrete sidewalk in front of a closed metal garage door with retro {argument name="graffiti theme" default="Street Fighter 2"} inspired graffiti. He wears a {argument name="shirt color" default="bright yellow"} oversized shirt with layered silver chains, baggy jeans with worn graphic patches, and yellow white sneakers. Vintage 90s headphones on, calm and confident expression. Soft natural light with subtle glow, cinematic urban editorial mood, slightly high angle, realistic skin tones, textured details.
```

## High-Fashion African Female Editorial Portrait Prompt

> Minimal, lüks moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "render_goal": "High-fashion close-up editorial portrait",
  "subject": {
    "pose": "{argument name="subject ethnicity" default="African"} female close-up with relaxed shoulders",
    "expression": "composed elegant smile"
  },
  "wardrobe": "clean couture neckline in {argument name="clothing color" default="soft ivory"}",
  "environment": {
    "location": "studio with warm lighting",
    "props": "fine translucent dust particles floating gently near face"
  }
}
```

## Cinematic Winter Portrait Prompt

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "Objective": "Create a cinematic winter portrait blending cold outdoor realism with warm, cozy background contrast",
  "PersonaDetails": {
    "Subject": {
      "Type": "Young woman",
      "Expression": "Moody yet serene, calm and introspective",
      "Gaze": "Looking gently toward the camera",
      "Eyes": "Expressive, light-colored",
      "Skin": "Soft fair skin with natural texture",
      "Makeup": "Minimal, natural winter makeup",
      "Hair": {
        "Style": "Long, wavy {argument name="hair color" default="light-brown"} hair",
        "Details": "Flowing naturally from beneath a hooded scarf"
      }
    }
  },
  "Wardrobe": {
    "Outerwear": "Classic {argument name="coat color" default="black"} wool coat",
    "Accessories": {
      "Scarf": "Black knitted hooded scarf wrapped elegantly around head and neck"
    },
    "PoseDetail": "Hands tucked into coat pockets"
  },
  "SceneDescription": {
    "Environment": "Outdoor winter setting",
    "Weather": "Gentle snowfall",
    "AtmosphericDetails": {
      "Snowflakes": "Floating through the air, some softly out of focus in the foreground",
      "Background": "Softly blurred warm bokeh lights creating cozy contrast"
    }
  },
  "Composition": {
    "Framing": "Waist-up cinematic portrait",
    "DepthOfField": "Shallow depth of field",
    "Focus": "Sharp focus on face with layered foreground and background blur"
  },
  "LightingAndColor": {
    "Lighting": "Soft natural winter daylight",
    "DynamicRange": "High dynamic range with preserved highlights and shadows",
    "ColorPalette": "Cool winter neutrals contrasted with warm golden bokeh"
  },
  "ArtDirection": {
    "Style": "Professional fashion photography",
    "Aesthetic": "Cinematic, moody, elegant winter realism",
    "DetailLevel": "Ultra-realistic textures in skin, hair, wool fabric, and snow"
  },
  "PhotographyStyle": {
    "Genre": "Outdoor fashion portrait photography",
    "LensLook": "85mm lens perspective",
    "ImageQuality": "4K resolution, photorealistic clarity"
  },
  "Mood": {
    "Tone": "Quiet, serene, contemplative",
    "SeasonalFeel": "Cold winter calm with subtle warmth"
  },
  "NegativePrompt": [
    "harsh lighting",
    "oversaturated colors",
    "studio lighting",
    "heavy makeup",
    "plastic skin",
    "cartoon",
    "anime",
    "blurry subject"
  ],
  "ResponseFormat": {
    "Type": "Single image",
    "Orientation": "Portrait",
    "AspectRatio": "2:3"
  }
}
```

## Vintage Studio Portrait with Identity Preservation Prompt

> Minimal, retro portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
MAIN SUBJECT (IDENTITY)

Use the person from the reference photo as the main subject. Keep their exact facial features, hairstyle, skin tone, and expression perfectly unchanged preserve all realism, emotional depth, and subtle facial lighting. Allow changes only in camera position, background motion, and atmosphere.

SCENE & COMPOSITION

Vertical medium-shot studio portrait. The man sits on a simple wooden or metal stool, gentle half-profile torso turn. One leg crossed over the other for a relaxed, composed posture; hands resting naturally. Overall mood: quiet, calm, restrained.

CLOTHING

Shirt (top layer): Oversized shirt in faded olive, dusty khaki, or washed military green. Soft textured cotton, sleeves rolled to mid-forearm, natural subtle wrinkles. T-shirt (underlayer): Washed charcoal matte tee, no logos, slightly fitted under the shirt. Trousers: Wide-leg trousers in deep charcoal or washed black; matte heavy-duty cotton or wool blend, straight lines, minimal folds. Accessories: None or very minimal-eg. simple old-style metal watch.

BACKGROUND

Heavy matte fabric backdrop (velvet or thick cotton) in deep forest green, warm olive, or muted army green. Soft draping with subtle folds; warm gradient fall-off toward the edges.

LIGHTING

Warm nostalgic studio lighting (4500-5000K). Large softbox for wraparound illumination. Soft golden skin highlights, lifted shadows for a matte non-contrasty look. Mild rim light along cheek and hair; faint vignette around edges. Mood inspired by 70s early 90s studio portraits.

CAMERA/OPTICAL LOOK

85mm vintage portrait lens, f/2.8 depth of field. Soft micro-contrast, slight halation, very fine film grain, matte warm-muted profile.

COLOR/STYLE

Warm nostalgic palette with muted military tones: golden skin, faded olive, dusty khaki, charcoal. Matte texture, lifted blacks, compressed highlights, subtle organic film grain. Overall: soft warm film portrait with restrained post-war aesthetic, Kodak Portra-inspired
```

## Artisan Pizza Cheese Pull Macro Shot Prompt

> Fotogerçekçi, sinematik yemek görseli üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "content_goal":
 "viral food photography post",
  "image_type": 
"professional food photography",
  "food_concept": {
    "item": 
"{argument name="food item" default="pizza slice"}",
    "style": 
"premium artisan pizza",
    "serving_state": 
"freshly lifted slice with cheese pull",
    "temperature_feel": 
"hot, freshly baked"
  },
  "visual_style": {
    "aesthetic": "cinematic food editorial",
    "vibe": "crave-worthy, indulgent, luxurious",
    "realism": "ultra-realistic"
  },
  "composition": {
    "framing": "close-up macro with partial pizza visible",
    "angle": "45-degree side angle",
    "focus_point": "cheese stretch and toppings",
    "depth_of_field": "shallow background blur"
  },
  "pizza_details": {
    "crust": "golden-brown, crispy edges with soft interior",
    "cheese": "melted mozzarella with long stretchy pull",
    "sauce": "rich red tomato sauce",
    "toppings": [
      "{argument name="topping 1" default="pepperoni slices"}",
      "fresh basil leaves",
      "olive oil glaze"
    ],
    "texture": "glossy cheese, crisp crust, juicy toppings"
  },
  "lighting": {
    "type": "soft directional studio lighting",
    "direction": "side light for texture definition",
    "highlight": "cheese shine and crust detail",
    "shadow": "soft natural shadows"
  },
  "color_palette": {
    "primary_colors": [
      "cheese yellow",
      "tomato red",
      "golden brown"
    ],
    "contrast_level": "medium-high",
    "mood": "warm, appetizing, mouth-watering"
  },
  "environment": {
    "surface": "rustic wooden table or marble slab",
    "background": "dark blurred restaurant or kitchen",
    "props": [
      "pizza cutter",
      "linen napkin",
      "wooden board"
    ]
  },
  "camera_details": {
    "lens": "macro or 50mm food lens",
    "focus": "extreme sharpness on slice",
    "resolution": "high-end commercial quality",
    "noise": "none"
  },
  "sensory_impact": {
    "visual_effect": "cheese pull in motion",
    "viewer_reaction": "instant craving",
    "emotional_trigger": "comfort food desire"
  },
  "quality_control": {
    "food_realism": "authentic pizza texture",
    "ai_artifacts": "none",
    "professional_finish": "restaurant advertisement grade"
  },
  "intended_use": {
    "primary": "viral food post on X",
    "secondary": "restaurant promo, food brand content"
  }
}
```

## Bugatti Garage Portrait with Green Neon

> Fotogerçekçi, fütüristik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A ultra close-up of a confident young woman with long, straight jet-blonde hair featuring sharp blunt bangs stands poised in an indoor parking garage at night, captured from a low angle as she rests one hand on the roof of a sleek {argument name="car color" default="orange"} BUGATTI Veyron with glowing {argument name="neon color" default="green"} underglow headlights and illuminated grille. She has subtle makeup with long lashes and glossy nude lips, and a form-fitting white long-sleeve turtleneck bodysuit made of smooth, matte fabric that hugs her curvaceous hourglass figure, paired with sheer black fishnet or lace-patterned pantyhose with intricate floral designs running down her toned legs, and glossy red pointed-toe stiletto high heels. Her pose is elegant and teasing, body slightly turned to show her silhouette against the car, exuding a mysterious and seductive vibe. The garage background features concrete walls with small chain-link fenced windows, dim overhead lighting casting soft shadows, and the car's shiny black paint reflecting green neon glows. Ultra-realistic skin and fabric texture details, high-contrast moody garage lighting with green accents, highly detailed fishnet patterns, hair strands, glasses reflection, BUGATTI grille and headlights, and subtle concrete textures.
```

## Cinematic Flash Photography Night Editorial

> Fotogerçekçi, sinematik fotoğraf üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_type": "Cinematic Flash Photography Portrait (Reference Character)",
  "style": [
    "hyper-realistic",
    "flash photography aesthetic",
    "vogue night editorial",
    "high contrast",
    "sharp details"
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
    "pose": "seated relaxed on a dark leather sofa, leaning back slightly, legs crossed elegantly, direct confident eye contact",
    "expression": "magnetic, unbothered, slightly parted lips, 'cool girl' aesthetic",
    "hair_accessories": "hair styled in messy chic waves, slightly windswept look"
  },
  "outfit": {
    "top": "{argument name="top material" default="black satin"} structured bodice with deep v-neckline and lace trim detailing",
    "bottom": "matching black micro-skirt with small side slit",
    "accessories": [
      "black translucent tights (20 denier)",
      "layered silver chokers",
      "oversized blazer draped loosely off the shoulders (exposing the bodice)"
    ],
    "fit_guidance": "clothing should be form-fitting and emphasize the silhouette"
  },
  "environment": {
    "location": "backstage VIP room or dark luxury lounge",
    "background": "dark textured walls, velvet curtains, subtle reflection of neon sign ({argument name="neon color" default="red or pink"}) in background blur",
    "lighting": "direct camera flash style (paparaazi style) highlighting the subject against a dark background, creating a high-contrast moody look"
  },
  "camera": {
    "shot_type": "medium-full shot",
    "angle": "eye-level",
    "lens": "35mm wide aperture",
    "focus": "sharp focus on subject, slight vignette at edges"
  },
  "color_palette": [
    "jet black",
    "silver",
    "fleshtone",
    "deep crimson (background accent)"
  ],
  "mood": "edgy, confident, rebellious, glamorous",
  "quality_tags": [
    "photorealistic",
    "detailed fabric texture",
    "nightlife photography",
    "fashion statement",
    "identity-accurate reference rendering"
  ],
  "reference_image_instructions": [
    "do not alter facial identity",
    "focus on realism",
    "maintain character likeness strictly"
  ]
}
```

## High-End Cocktail Visual Marketing Prompt

> Minimal, lüks fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A high-end studio photograph of a [{argument name="cocktail name" default="YOUR COCKTAIL"}], shot from a high-angle slightly top-down perspective. The drink is served in its appropriate traditional glass with an elegant design and professional garnish. Artfully scattered around the base of the glass are fresh fruits and ingredients associated with the cocktail recipe. The scene features a warm, summery atmosphere with a light orange-tinted background. Artistic soft shadows of tropical palm leaves are cast across the frame, creating a vacation vibe. Realistic condensation on the glass, soft golden hour lighting, 8k resolution, professional food photography, sharp focus, clean and sophisticated composition.
```

## Avant-Garde Architectural Fashion Editorial

> Fotogerçekçi, sinematik moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "concept": "Avant-Garde Architectural Fashion",
  "visual_elements": "Translucent parametric exoskeleton dress, iridescent organza layers, platinum white bob cut, minimalist makeup, raw concrete background",
  "style": "High-fashion editorial, brutalist aesthetic, soft cinematic lighting, photorealistic, 35mm film grain",
  "ar": "--ar 3:4"
}
```

## High-Fashion Portrait on a Grand Staircase

> Fotogerçekçi, minimal moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_analysis": {
    "type": "Photorealistic Portrait",
    "style": "High-fashion, Elegant, Luxury aesthetic"
  },
  "subject": {
    "demographics": "Young woman, estimated early 20s",
    "physique": "Slim, fit figure with fair skinned tone",
    "hair": "Long, dark brown, sleek and straight with a center part, draping behind shoulders",
    "face": "Soft glam makeup, defined eyebrows, neutral to soft expression, looking slightly off-camera to the left"
  },
  "attire": {
    "garment": "White off-the-shoulder mini dress",
    "material": "Satin or silk finish with a sheen",
    "design_details": [
      "Sweetheart neckline with a prominent bow tied at the center bust",
      "Ruched/corset-style fitted bodice",
      "Puffed, bubble-hem skirt (voluminous and short)",
      "Draped short sleeves resting on upper arms"
    ],
    "footwear": "Clear (transparent) strap high-heeled sandals showing white pedicure",
    "accessories": "Minimalist silver stud earrings, simple rings"
  },
  "pose": {
    "stance": "Standing on a staircase, weight shifted to the back leg, front leg stepped down and slightly forward",
    "arms": "Relaxed at sides, fingers gently grazing the hem of the bubble skirt",
    "angle": "Full-body shot, slightly low angle to accentuate leg length"
  },
  "environment": {
    "location": "Grand interior staircase within a luxury building or mansion",
    "architecture": [
      "Beige/Cream marble steps",
      "Ornate black wrought-iron railing with a polished wooden handrail on the left",
      "Classic white wall paneling and molding",
      "Black and white checkered marble flooring at the base"
    ],
    "decor": [
      "Framed oil painting hanging on the upper wall",
      "White plaster relief sculpture (draped fabric style) mounted on the wall directly behind the subject",
      "Red upholstered chair visible in the upper background"
    ]
  },
  "lighting_and_atmosphere": {
    "lighting": "Warm, soft indoor ambient lighting",
    "shadows": "Subtle shadows cast against the wall and stairs, highlighting the texture of the dress",
    "mood": "Sophisticated, chic, opulent"
  },
  "technical_specifications": {
    "quality": "4K Ultra HD, Photorealistic, Masterpiece",
    "resolution": "High definition, sharp focus",
    "texture_detail": "High fidelity fabric textures, skin texture, and marble reflections",
    "camera_settings": "DSLR, portrait focal length (e.g., 85mm), shallow depth of field background"
  }
}
```

## Moody London Rooftop Fashion Editorial

> Moda çekimi üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
A Photo Of A Young Man Wearing Baggy Black Pants And The Jacket And Shoes Shown In The Reference Images, Posing In Front Of His Rolls-royce On A Parking Lot Rooftop With The London Skyline Behind Him At Night. The Image Has A Moody, Atmospheric, And Foggy Aesthetic, Shot In The Style Of A Fashion Editorial Taken From An Elevated Perspective Using A Canon Eos R5
```

## Cinematic Fashion Editorial with Flowing Red Fabric

> Fotogerçekçi, sinematik moda çekimi üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "request_metadata": {
    "tool": "Nano Banana Pro",
    "task_type": "photoreal_fashion_editorial_cinematic_portrait",
    "quality_preset": "ultra",
    "aspect_ratio": "9:16"
  },
  "references": {
    "female_reference_image": {
      "slot": 1,
      "purpose": "MAIN_SUBJECT_IDENTITY_LOCK",
      "strict_identity_lock": true
    }
  },
  "hard_constraints": [
    "Exactly 1 person only (female).",
    "Face must match the uploaded reference with maximum similarity.",
    "Preserve natural facial structure, skin texture, and age.",
    "No beautify filters, no face morphing."
  ],
  "camera": {
    "style": "high-end fashion editorial photo",
    "lens": "85mm portrait lens",
    "aperture": "f/2.0",
    "focus": "sharp on face and upper body, soft falloff on fabric edges",
    "white_balance": "warm cinematic red-neutral balance"
  },
  "lighting": {
    "type": "studio cinematic lighting",
    "sources": [
      "soft key light from front-left shaping the face",
      "backlight creating a glowing rim through the red fabric",
      "subtle fill to preserve skin texture without flattening"
    ],
    "shadow_style": "soft dramatic shadows with depth"
  },
  "prompt": {
    "scene_summary": "A cinematic fashion editorial portrait of a woman wearing a flowing {argument name="dress color" default="deep-red"} couture dress with layered sheer fabric. She stands in a graceful three-quarter pose, body turned away while her head looks back over her shoulder toward the camera. Long translucent red fabric billows dramatically around her like wings, suspended in motion, creating an elegant and powerful silhouette. The background is a smooth red-to-purple gradient studio backdrop. Lighting passes through the fabric, creating glowing highlights and soft shadows. The mood is sensual, elegant, and high-fashion, with a refined cinematic atmosphere. Skin texture remains natural and realistic, makeup is elegant and minimal, and jewelry is subtle but refined.",
    "composition": {
      "framing": "full body vertical portrait, subject centered slightly right",
      "camera_angle": "eye-level, slight diagonal body orientation",
      "motion": "fabric captured mid-air with realistic flow and softness"
    },
    "styling_notes": [
      "strapless or open-back red couture gown",
      "sheer red fabric flowing outward like wings",
      "elegant earrings, no excessive accessories",
      "clean studio floor with minimal visual noise"
    ]
  },
  "negative_prompt": [
    "extra people",
    "extra limbs",
    "deformed hands",
    "extra fingers",
    "blurred face",
    "identity drift",
    "face swap artifacts",
    "plastic skin",
    "over-smoothing",
    "cartoon",
    "anime",
    "cgi look",
    "text",
    "logo",
    "watermark"
  ]
}
```

## Scissor Man Figure Generation (Plastic Model and Flocked)

> Erkek figürlü görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Visualizing '{argument name="character" default="Scissor Man"}' with nano banana pro! ✂️ I created two patterns each for the plastic model style and the fluffy flocked figure style.
```

## Cinematic Studio Portrait of Ana de Armas with Chibi Figure

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "aspect_ratio": "1:1",
  "scene_type": "cinematic_studio_portrait",
  "environment": {
    "background_color": "warm_muted_gray",
    "surface": "natural_textured_stone_table",
    "mood": "intimate_evening_cafe",
    "atmosphere": "cozy_moody"
  },
  "primary_subject": {
    "identity": "{argument name="subject identity" default="Ana de Armas"}",
    "pose": "seated_relaxed",
    "expression": "soft_calm_confident",
    "appearance": {
      "hair": "black_shoulder_length_soft_layers",
      "makeup": "subtle_evening_makeup",
      "outfit": "{argument name="subject outfit" default="dark_brown_satin_blouse"}"
    },
    "focus": "sharp_subject_isolation"
  },
  "props": {
    "main_drink": {
      "type": "cold_brew_coffee",
      "glass": "clear_glass_with_ice",
      "straw": "metal_straw"
    },
    "stylized_figure": {
      "style": "high_quality_3d_chibi_collectible",
      "design": {
        "head": "oversized_rounded",
        "eyes": "large_expressive",
        "cheeks": "soft_blush",
        "features": "simplified_cute"
      },
      "likeness": "same_as_primary_subject",
      "pose": "holding_miniature_cold_brew_glass",
      "material": "glossy_with_soft_reflections"
    }
  },
  "lighting": {
    "type": "soft_cinematic",
    "direction": "angled_key_with_gentle_falloff",
    "highlights": "subtle_reflections_on_glass_and_chibi",
    "shadows": "smooth_and_moody"
  },
  "camera": {
    "depth_of_field": "shallow",
    "focus_priority": "real_subject_then_chibi",
    "look": "cinematic_photography"
  },
  "style_notes": [
    "realistic_human_combined_with_stylized_3d_character",
    "premium_collectible_toy_aesthetic",
    "warm_color_grading",
    "cozy_evening_tone",
    "ultra_detailed",
    "photoreal_subject"
  ]
}
```

## Ultra-realistic studio portrait of a young woman

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Ultra-realistic, photorealistic studio portrait of an extremely beautiful young adult woman (18–20 years old). She has long, straight {argument name="hair color" default="blonde"} hair with a natural silky texture, delicately framing her face. Facial features are soft and refined with a balanced, feminine bone structure; small straight nose; smooth jawline; and subtle cheek definition. Large, sparkling light-blue eyes with realistic catchlights, long natural lashes, and softly defined brows. Perfect clear skin with natural pores and lifelike texture, soft peach undertones, no blemishes. Minimal, natural makeup: light foundation, gentle blush, soft nude lips, faint eye makeup enhancing realism. Gentle, dreamy expression with relaxed eyes and slightly parted lips.
She is wearing a black ribbed deep V-neck cropped tank top, paired with an oversized white button-up shirt worn open and loosely slipping off her shoulders. High-waisted light blue jeans with a modern casual fit. Trendy, effortless fashion styling. Standing pose, relaxed posture, one hand raised into her hair in a natural candid gesture.
Soft, diffused natural studio lighting that flatters the face, subtle highlights on hair and skin, smooth shadows, no harsh contrast. Neutral gray studio background with slight gradient for depth. Sharp focus on the face, shallow depth of field. Ultra-high detail, lifelike proportions, professional fashion photography, cinematic realism, 8K quality, highly detailed facial features, crisp clarity, natural color grading.
```

## Action Figure Product Advertisement Image

> Minimal karakter görseli üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Advertisement image for an action figure product introduction
```

## Luxury Poolside Gothic Misa Amane Cosplay Editorial

> Fotogerçekçi, sinematik fotoğraf üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_type": "Luxury Poolside Fashion Portrait (Pure Gothic Misa Amane Cosplay, Reference Character)",
  "style": [
    "ultra-realistic",
    "high-fashion editorial",
    "fully photographic realism",
    "soft natural lighting",
    "cinematic depth of field",
    "8K detail"
  ],
  "subject": {
    "identity": "Use the same woman from the provided reference image",
    "consistency": [
      "maintain identical facial structure",
      "preserve skin tone and complexion",
      "match eye shape, nose, lips, and facial proportions",
      "retain natural facial features without anime stylization"
    ],
    "character_cosplay": "Misa Amane (Death Note)",
    "cosplay_guidance": [
      "pure gothic fashion interpretation of Misa Amane",
      "cosplay through wardrobe, styling, and attitude only",
      "no anime rendering, no illustration effects"
    ],
    "age": "young adult (as inferred from reference image)",
    "pose": "standing confidently near a swimming pool, slight hip tilt, relaxed yet alluring posture",
    "expression": "soft, confident, subtly seductive expression inspired by gothic idol aesthetics",
    "hair": {
      "style": "long hair styled in loose gothic waves or subtle twin-tail variation",
      "color": "adapt toward platinum or pale blonde tones only if compatible with reference, otherwise preserve reference hair color",
      "accessories": [
        "black gothic ribbons or lace headband"
      ]
    }
  },
  "outfit": {
    "top": "{argument name="top color" default="black"} gothic corset-style bikini top with lace, leather, or satin textures",
    "bottom": "black gothic wrap skirt or mini skirt with lace trim and soft flowing fabric",
    "accessories": [
      "black choker with metallic or cross detailing",
      "lace wrist cuffs or fingerless gloves",
      "subtle Death Note–inspired gothic jewelry motifs"
    ],
    "fit_guidance": "outfit should conform naturally to the reference character’s body shape while maintaining gothic cosplay accuracy"
  },
  "environment": {
    "location": "luxury villa poolside",
    "background": "clear turquoise swimming pool creating contrast against black gothic fashion, white modern villa architecture, soft flowing curtains",
    "lighting": "natural daylight with soft shadows, carefully balanced to preserve dark fabric detail and skin realism"
  },
  "camera": {
    "shot_type": "mid-length portrait",
    "angle": "eye-level",
    "lens": "85mm portrait lens",
    "focus": "sharp focus on reference character, softly blurred background"
  },
  "color_palette": [
    "black",
    "charcoal",
    "deep shadow tones",
    "turquoise",
    "white",
    "natural skin tones"
  ],
  "mood": "dark gothic elegance, confident idol presence, luxurious fashion editorial",
  "quality_tags": [
    "photorealistic",
    "high detail skin texture",
    "editorial cosplay photography",
    "pure gothic fashion",
    "identity-accurate reference rendering",
    "clean composition"
  ],
  "refer"
}
```

## Premium Esports Gamer Portrait Prompt

> Sinematik, minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Esports gamer, premium style portrait, fiery glow lighting, {argument name="background color" default="red-orange"} gradient background, minimal or no patterns, dramatic lighting, high-end aesthetic, ultra-detailed face and gear, professional gaming headset, cinematic tone, sharp contrast, sleek and modern look, energetic pose, intense focus, dynamic depth, smooth glossy elements, trending on Behance, studio-quality render, 8K resolution
```

## Detailed JSON prompt for generating a viral athletic jump freeze photo

> Fotogerçekçi, sinematik fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "content_goal": 
"{argument name="content goal" default="viral athletic jump freeze post"}",
  "image_type":
 "jump freeze action photography",
  "visual_style": 
"cinematic sports editorial, high-impact, premium",
  "motion_concept": {
    "action_type":
 "jump freeze",
    "timing": 
"captured at peak height",
    "motion_state": 
"completely frozen mid-air",
    "energy":
 "explosive yet controlled"
  },
  "pose_details": {
    "pose_name":
 "jump freeze flex pose",
    "body_position": 
"mid-air jump with legs extended or flexed symmetrically",
    "core_engagement":
 "tight core with visible strength",
    "arm_position": 
"balanced, expressive, athletic alignment",
    "freeze_quality": 
"sharp, suspended, gravity-defying"
  },
  "subject": {
    "description":
 "athletic feminine body performing a powerful jump freeze",
    "physique": "lean, flexible, toned",
    "body_language": "confident, fearless, strong",
    "expression": "focused intensity with calm control"
  },
  "facial_details": {
    "emotion": "determination mixed with ease",
    "micro_details": "relaxed face, steady eyes, natural expression"
  },
  "wardrobe": {
    "clothing": "professional athletic performance wear",
    "fit": "body-contoured to emphasize motion lines",
    "fabric": "stretch performance fabric, non-reflective",
    "color_tones": "{argument name="wardrobe color" default="solid neutral or bold single color"}"
  },
  "environment": {
    "location": "minimal studio or clean gym space",
    "background": "plain or gradient backdrop",
    "atmosphere": "focused, powerful, distraction-free"
  },
  "lighting": {
    "type": "high-speed studio lighting",
    "quality": "crisp, clean, cinematic",
    "direction": "side and top lighting",
    "effect": "freeze motion sharply with defined muscle highlights"
  },
  "camera_details": {
    "angle": "slightly low angle for power emphasis",
    "framing": "full body mid-air capture",
    "lens_feel": "sports editorial realism",
    "focus": "ultra-sharp subject with zero motion blur"
  },
  "color_palette": {
    "primary_colors": ["neutral background", "natural skin tone"],
    "contrast_level": "high",
    "mood": "bold, energetic, inspiring"
  },
  "emotional_impact": {
    "viewer_reaction": "scroll-stopping shock and admiration",
    "message": "power, balance, and control in one moment"
  },
  "quality_control": {
    "realism": "ultra-realistic photography",
    "detail_level": "high-definition muscle and fabric texture",
    "ai_artifacts": "none",
    "professional_standard": "editorial-grade"
  },
  "intended_use": {
    "primary": "viral jump freeze post on X",
    "secondary": "fitness branding, athletic inspiration"
  }
}
```

## Ultra-Detailed New Chinese Aesthetic Portrait Prompt (Zhao Lusi Style)

> Sinematik, retro portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
As a world-class fashion photographer (fusing the cinematic quality of Steven Meisel + the soft light aesthetic of Paolo Roversi + the emotional capture of Harley Weir), create a defining New Chinese aesthetic autumn art film for the [Female Character in Reference Image 1]. The focus of the film is on cinematic close-ups, texture details, and poetic narrative.

Core Character Features (100% strict restoration of Reference Image 1):
Face and Hairstyle:

Face Shape: Soft oval face, delicate and three-dimensional East Asian features
Eyes: Deep brown eyes, double eyelids, calm and penetrating gaze
Nose Bridge: Straight and delicate, rounded nose tip
Lips: Moderately full, natural and soft lip color
Skin Quality: Delicate and healthy East Asian skin tone, smooth skin
Hair: Black long straight hair (texture and color from Reference Image 1), smooth and shiny, naturally falling to the shoulders or chest
Hairstyle Treatment: Can be slightly adjusted to the loose braid style of Reference Image 2 (reddish-brown tone optional, or kept black), with some strands slightly blowing in the wind to increase dynamism

Temperament and Expression:

Core Temperament: Calm, elegant, reserved yet confident
Eyes: Can choose to look directly at the camera (showing strong communication) or gaze into the distance (creating a literary contemplative mood)
Facial Expression: Calm and composed, with a hint of pensive literary atmosphere
Overall Tone: The intellectual beauty and relaxed feeling of modern Oriental women

Scene Setting and Composition (referencing the New Chinese aesthetic autumn atmosphere of Reference Image 2):
Environment and Background:

Core Scene: Outdoor autumn scene + vintage wooden long chair + Chinese architectural elements
Foreground Elements:

Vintage wooden long chair (with rusty metal brackets)
Chinese carved stone pillars or railings
Stacked books (multiple colorful cover books)
Paper boxes, pastries, and other literary props

Background Elements:

Golden yellow autumn leaves background (sycamore, ginkgo, etc.)
Blurred treatment to create dreamy depth of field
Warm-toned autumn sunlight filtering through the leaves

Dynamic Elements:

Breeze blowing hair strands (some strands slightly lifted)
Falling autumn leaves (optional)

Composition Method:

Main Composition: Subject centered or slightly off-center, the person is the absolute core
Shot Selection:

Medium Shot/Full Body: To show the complete cheongsam styling and environmental atmosphere (similar to Reference Image 2)
Close-up/Half Body: Focusing on facial expression and hand details (fusing the cinematic close-up technique of Prompt 2)

Perspective: Eye-level or slightly low-angle, enhancing the person's elegance

Clothing Styling (fusing New Chinese Aesthetic):
Core Clothing:

Main Attire: Light apricot or beige short-sleeved cheongsam (Reference Image 2 style)
Fabric Texture:

Silk or satin, with translucency and sheen
Skirt body has Chinese bas-relief patterns or embroidery (phoenix, auspicious clouds, flowers, etc.)
Mandarin collar design, showing Oriental elegance

Skirt Length: Knee-length or calf-length, convenient for showing a relaxed sitting posture

Accessory Details:

Earrings: Delicate Oriental style earrings (jade, pearl, metal carving, etc.)
Hands: Simple accessories like rings or bracelets can be chosen
Hair Accessories: Hairpins, hair sticks, or ribbons (if using a braided style)

Posture and Interaction (fusing the literary feel of Reference Image 2):
Core Posture:

Sitting: Sitting sideways on the vintage wooden long chair, body slightly leaning forward or resting
Hand Movements:

One hand holding an open book (pages half-open, fingers lightly touching the page)
One hand holding a pastry or teacup (fingertips gently pinching, showing elegant gestures)
Or hands naturally resting on the knees/book

Legs: Crossed or together, showing the reserved posture of Oriental women
Head: Slightly turned or tilted up, gazing into the distance or at the camera

Emotional Expression:

Overall Atmosphere: Lazy, relaxed "Autumn Reading" state
Eyes: Contemplative, relaxed, with a poetic literary feel
Body Language: Relaxed and natural, avoiding an overly posed feeling

Props and Details (enhancing narrative sense):
Core Props:

Books:

Multiple colorful cover books stacked next to the long chair
Holding an open book (showing the moment of reading)
Book covers can be literary/classical style

Pastries:

Light green or warm-toned Chinese pastries (like mung bean cake, osmanthus cake)
Placed in a paper box or small dish

Tea Set (Optional):

Chinese teacup or teapot
Enhancing the New Chinese lifestyle aesthetic atmosphere

Lighting Design (Cinematic Natural Light Application):
Main Light Source (Autumn Natural Light):

Time: Golden Hour (1-2 hours before sunset)
Light Quality: Soft diffused light, filtering through autumn leaves
Direction: Side light or side-back light (45-60 degrees)
Effect:

Creating soft light and shadow transitions on the person's face
Highlighting the translucency and sheen of the cheongsam fabric
Creating a halo (rim light effect) on the edges of the hair

Auxiliary Light Source:

Reflector: Using a reflector on the shadow side to fill light, maintaining facial details
Environmental Reflected Light: Using the golden yellow reflection of autumn leaves to create warm-toned light

Light and Shadow Processing:

Contrast: Medium contrast, maintaining soft transitions
Color Temperature: Warm tones (3500K-4500K), creating a warm autumn atmosphere
Bokeh: Natural light spots (bokeh) can appear in the background, enhancing the dreamy feel

Color Grading Scheme (New Chinese Warm Tone System):
Overall Tone:

Main Tone: Dominated by warm colors (golden yellow, light apricot, warm brown, off-white)
Auxiliary Colors: Low-saturation color accents (book covers, pastries)
Background Color: Golden yellow autumn leaves (creating a dreamy warm tone after blurring)

Color Layering:

Character Layer:

Skin Tone: Natural healthy East Asian skin tone, slightly warm-toned
Clothing: Light apricot or beige cheongsam, medium saturation
Hair: Black or reddish-brown (depending on choice)

Prop Layer:

Books: Colorful covers (red, blue, green, etc.), reduced saturation
Pastries: Light green, off-white, and other fresh tones

Background Layer:

Autumn Leaves: Golden yellow, orange yellow, warm brown gradient
Blurred treatment, forming soft color blocks

Color Coordination:

Contrast: Warm-toned person + golden yellow background (harmonious unity)
Accents: Low-saturation colored props as visual points of interest
Overall: Vintage, literary, warm autumn aesthetic

Technical Aesthetics (Hyper-realistic Cinematic Texture):
Photography Technique:

Camera Settings:

Large aperture (f/1.4 - f/2.8) to create shallow depth of field
Medium telephoto lens (85mm - 135mm) to compress space and highlight the subject
Moderate ISO, maintaining image purity

Depth of Field Control:

Subject (person) is sharp and clear
Foreground (books, etc.) is slightly blurred
Background (autumn leaves) is heavily blurred, forming dreamy bokeh

Texture Presentation (Hyper-realistic Details):

Skin Texture:

Visible pores, fine lines, and skin texture details
Skin translucency under natural light

Hair Texture:

The sheen and flow direction of every strand of hair
The dynamic feeling of being blown by the wind

Fabric Texture:

The silk sheen and bas-relief patterns of the cheongsam
The wrinkles and drape of the fabric

Prop Details:

The paper texture and writing on the book
The surface texture and sheen of the pastry
The texture and rust on the wooden long chair

Film Aesthetic:

Grain: Medium intensity film grain (simulating 35mm film)
Color Rendering: Warm tone rendering of Fuji or Kodak film
Contrast: Soft contrast, avoiding excessive sharpening

Composition and Narrative (Cinematic Visual Language):
Screen Composition:

Golden Ratio: Person positioned at the golden ratio point of the screen
Visual Guide Lines:

Lines of the long chair guide the sight to the person
Stacked books form visual layers
Autumn leaves background create depth

Negative Space Treatment: Appropriate negative space, enhancing the screen's breathability

Narrative Layers:

Foreground: Books, props (creating spatial sense)
Middle Ground: Main subject (core narrative)
Background: Autumn environment (emotional setting)

Emotional Expression:

Theme: "Relaxed Time Reading in Autumn" - the poetic fusion of New Chinese aesthetic and modern literary life
Symbols:

Cheongsam = Oriental elegance
Books = Intellect and literature
Autumn Scenery = The gentleness of time
Pastries = The relaxed feeling of life

Close-up Shot Options (Optional):
Shot 1 - Facial Close-up:

Focus: Eyes and facial expression
Composition: Tight crop above the shoulders
Details: Skin texture, emotional gaze, earring details

Shot 2 - Hand Close-up:

Focus: Action of holding the book and pastry
Composition: Hand + part of the book pages + pastry
Details: Elegant posture of the fingers, book page texture, pastry sheen

Shot 3 - Full Body/Medium Shot:

Focus: Overall styling and environmental atmosphere
Composition: Showing the full cheongsam, sitting posture, autumn background
Details: Cheongsam bas-relief texture, environmental props, autumn leaves blurring

Final Output Effect:
Visual Presentation:

Cinematic New Chinese aesthetic autumn portrait blockbuster
Harmonious color system dominated by warm tones
Hyper-realistic texture details (skin, fabric, props)
Dreamy atmosphere created by shallow depth of field
Soft light and shadow created by natural light

Emotional Atmosphere:

Lazy, relaxed autumn literary feel
The elegance and modernity of the New Chinese aesthetic
Poetic "leisure reading time" narrative
Warm, healing visual experience

Technical Standards:

8K ultra-high resolution
Cinematic color grading and post-processing
Film texture warm tone rendering
Professional portrait photography lighting control
```

## High-Fidelity Image Generation Prompt for Kylie Cosmetics Scene

> Sahne üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_generation_request": {
    "scene_description": {
      "subject": {
        "main": "A young girl",
        "action": "Applying the latest {argument name="cosmetics brand" default="Kylie Cosmetics"} lip kit",
        "details": [
          "Snowflakes melting on her lashes",
          "Soft matte lips in a {argument name="lip color" default="rosy nude"} shade"
        ],
        "clothing": "{argument name="clothing detail" default="Pink Ralph Lauren winter jacket collar framing her face"}"
      },
      "setting": "Snowy alpine mountain"
    },
    "technical_enhancements": {
      "surface_and_texture": [
        "High-fidelity micro-detail",
        "Accurate material response",
        "Natural specularity",
        "Realistic micro-shadows",
        "Fine surface imperfections",
        "True-to-material depth",
        "Tactile realism"
      ],
      "rendering_rules": [
        "Add skin realism",
        "Fix any small broken details",
        "Keep original color grading"
      ],
      "exclusions": [
        "Plastic skin appearance"
      ]
    },
  }
}
```

## Black and White Fashion Portrait with Exact Facial Structure

> Moda çekimi üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Use 100% of the uploaded reference image for the exact face, identity, and facial structure — do not alter facial features. A high-contrast black-and-white fashion portrait of a handsome young man in his late 20s with black hair and a well-groomed black beard, looking over his shoulder toward the camera. He wears a stylish black leather jacket with visible grain texture and modern rectangular sunglasses with {argument name="lens tint" default="deep red"}-tinted lenses.
```

## Image-to-Image Fusion for Ana de Armas Identity Transfer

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

## Cozy, Surreal Kitten Overload Portrait

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
A cozy dreamy high-fashion editorial portrait. A person fully surrounded by dozens of ultra-fluffy kittens of different breeds, filling the entire frame like a soft living cloud. Extremely long, dense, airy fur, plush texture, maximum volume, soft halos around each kitten. A mix of British Shorthair, Scottish Fold, Maine Coon kittens, Ragdoll, Persian and Norwegian Forest kittens. All kittens are small, clean, healthy, baby-like proportions, big eyes, round faces, in white, cream, beige, gray and soft ginger tones, with hyper-realistic fur details. The person is lying calmly in the center, as if resting near a fireplace, eyes gently closed or with a soft peaceful smile, deep cozy holiday mood. Wearing a warm red New Year-inspired cozy sweater: oversized chunky knit, soft wool or cashmere texture, thick yarn, rich deep red color, relaxed fit, elegant and festive, hygge aesthetic, no logos. Warm fireplace lighting, glowing amber light, gentle shadows, cinematic warmth, soft fur highlights. lights. Delicate Christmas garlands with warm fairy lights softly surrounding the scene, creamy bokeh lights in the background, magical winter atmosphere. Top-down composition, symmetrical, cinematic fashion photography, Vogue editorial style, ultra-detailed, photorealistic, shallow depth of field, 85mm lens look, high resolution. Face preservation: keep facial structure from reference photo natural skin texture realistic proportions Quality: ultra high quality, editorial photography, soft focus, luxury aesthetic, ultra-cozy surreal winter mood. Christmas warmth, bygge, softness overload
```

## High-fashion close-up portrait of a woman with simple elegance

> Minimal, lüks moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Calm eyes, simple elegance 🤍✨
A high-fashion close-up portrait of a woman with relaxed shoulders and a gentle, composed smile. She wears a soft {argument name="clothing color" default="ivory"} couture top with a clean neckline, set in a {argument name="lighting" default="warm-lit"} studio with delicate, translucent dust particles floating softly around her face.
```

## Four-Image Collage Prompt for Nightlife Scene

> Kolaj üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "scene_type": "nightlife_lifestyle",
  "setting": {
    "location": "outdoor restaurant or lounge patio",
    "time": "night",
    "environment": "urban, intimate, upscale",
    "lighting": "warm ambient lighting from patio heaters and string lights"
  },
  "composition": {
    "format": "four-image collage",
    "layout": "2x2 grid",
    "continuity": "same subject, outfit, and location across all frames"
  },
  "subject": {
    "type": "person",
    "appearance": {
      "hair": {
        "color": "blonde",
        "length": "long",
        "style": "loose, softly waved"
      }
    },
    "clothing": {
      "outerwear": "black leather jacket",
      "top": "black cut-out crop top",
      "bottom": "black fitted mini skirt"
    },
    "expressions": [
      "confident",
      "relaxed",
      "contemplative",
      "posed"
    ],
    "poses": [
      "standing with wine glass",
      "seated holding wine glass",
      "leaning with hands near waist",
      "resting chin on hand"
    ]
  },
  "objects": [
    {
      "type": "wine_glass",
      "content": "red wine",
      "held": true
    },
    {
      "type": "patio_heater",
      "description": "tall outdoor gas heater emitting warm light"
    },
    {
      "type": "met"
```

## Messy Closet Selfie Portrait Prompt

> Selfie fotoğrafı üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_type": "descriptive_portrait",
  "subject_details": {
    "demographics": "Young female, pale skin with cool undertones, slender frame.",
    "facial_features": {
      "expression": "Looking up at the phone with a playful frown/pout ('tired but cute'), blowing a strand of hair out of her face.",
      "eyes": "Grey eyes with winged eyeliner.",
      "hair": "Platinum blonde bob cut, messy and tousled."
    },
    "apparel": {
      "dress": "A mismatched set: a leopard print bikini top and high-waisted black sequined shorts.",
      "accessories": "Multiple rings on fingers and large hoop earrings.",
      "footwear": "One black combat boot on, the other foot bare with painted toenails."
    }
  },
  "pose_and_action": {
    "body_position": "Lying on her back on a plush carpeted floor, surrounded by piles of clothes. Legs kicked up in the air, crossed at the ankles.",
    "hands": "Holding the smartphone directly above her face with both hands for a top-down selfie.",
    "camera_angle": "High-angle, top-down reflection from a ceiling mirror or looking down into a large floor mirror."
  },
  "background_environment": {
    "location": "Messy walk-in closet floor.",
    "lighting_source": "Even, bright overhead track lighting.",
    "objects": {
      "clutter": "Piles of discarded jeans, tops, shoes, hangers, and bags spread all over the floor around her."
    }
  },
  "technical_specs": {
    "style": "Fashion editorial aesthetic, organized chaos, high detail, sharp focus.",
    "aspect_ratio": "4:5"
  }
}
```

## New Chinese Style Autumn Zen Cinematic Portrait Prompt

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
New Chinese Style Autumn Zen Cinematic Photo Prompt (Single Shot Full Version)
As a world-class cinematographer (integrating the dramatic lighting of Steven Meisel + the poetic atmosphere of Paolo Roversi + the emotional depth of Harley Weir), create a definitive New Chinese Style autumn cinematic blockbuster for [{argument name="Reference Image 1 Female Character" default="Reference Image 1 Female Character"}]. Single shot, focusing on dramatic composition, hyper-realistic texture, and poetic narrative.

Key Character Features (100% strict restoration of Reference Image 1):
Facial Features:

Face Shape: Soft oval face, delicate and defined East Asian features
Eyes: Deep brown eyes, double eyelids, calm and penetrating gaze
Nose Bridge: Straight and refined, rounded nose tip
Lips: Moderately full, natural lip color (can be adjusted to soft rose or warm red)
Skin Texture: Delicate and healthy East Asian skin tone, smooth and translucent skin
Eyebrows: Natural and flowing shape

Hairstyle Settings:

Color: Black long straight hair (hair color of Reference Image 1)
Style: Can be adjusted to loose braid or half-braid style (referencing the reddish-brown braid style of Reference Image 2, but maintaining black hair color)
Texture: Smooth and soft hair quality, some strands naturally falling
Movement: Hair slightly fluttering in a gentle breeze

Overall Temperament:

Calm, elegant, introverted yet confident
Possessing the intellectual beauty and poetic sense of modern Oriental women
Integrating traditional elegance with contemporary ease

Single Shot Composition and Shot Type:
Image Type: Medium-long shot full-body portrait

Showing the complete relationship between the character's full styling and the environmental atmosphere
The subject is located in the lower middle of the frame, forming the visual tension of a vertical composition
Eye-level or slightly high-angle perspective, enhancing spatial depth

Specific Composition (referencing Reference Image 2):

Upper Part: Golden yellow ginkgo tree canopy (dense and lush, forming a natural "frame" effect)
Middle Part: Dark red wooden traditional building background (dark tone, strong light-dark contrast)
Lower Middle Part: Character subject (standing sideways, visual core)
Lower Part: Ground covered with golden yellow ginkgo leaves + old stone steps

Visual Layers:

Foreground: Scattered ginkgo leaves (ground)
Midground: Character subject + steps
Background: Dark-toned traditional architecture + ginkgo tree canopy

Character Pose and Expression (Single Moment):
Body Posture:

Standing sideways in front of the steps covered with ginkgo leaves
Body slightly turned sideways (about 45 degrees), showing the side silhouette of the clothing
Hands naturally hanging down or lightly holding a transparent floral bag (containing flowers)
One hand can lightly touch the skirt hem or be naturally behind the back

Facial Expression and Gaze:

Head slightly raised, gaze looking into the distance or slightly upwards
Expression is relaxed and thoughtful, conveying a quiet Zen atmosphere
Eyes are gentle and firm, with a poetic sense of detachment
Corners of the mouth are naturally relaxed, not deliberately smiling

Overall State:

A static moment, as if time is frozen
Conveying the life concept of "seeking tranquility amidst the hustle and bustle"
Body language presents the reserve and elegance of Oriental women

Clothing Style (New Chinese Aesthetic):
Main Attire:

Style: Light apricot or off-white New Chinese style long dress (modern improved version)
Design Elements:

Short-sleeved or sleeveless design
Mandarin collar or round neck
Skirt body with traditional pattern texture (cloud patterns, water patterns, floral patterns, etc.)
Skirt hem has strong drape, length to the ankle

Fabric:

Silk, Xiangyun silk, or high-grade cotton and linen
With delicate traditional pattern texture
Fabric has a soft luster and translucent feel

Accessories (Simple Oriental Style):

Exquisite Oriental earrings (jade, pearl, or metal carving, such as the crystal earrings in Reference Image 1)
Optional simple bracelet or ring
Hair accessories (hairpin or ribbon, if using a braided style)

Props:

Transparent floral bag (containing fresh flowers, combining modern elements with nature)
Or other props conforming to the scene's Oriental aesthetic

Scene Setting (Complete reference to Reference Image 2):
Environmental Elements:
Ground Layer (Lower Part):

Ground covered with golden yellow ginkgo fallen leaves
Old stone steps (with traces of time, moss, or weathering effect)
Scattered ginkgo leaves form a natural foreground layer

Architecture Layer (Middle Background):

Dark red wooden traditional building wall or porch
Dark tone treatment (deep brown, dark red, or near black)
Visible traditional wooden structure, carvings, or door and window details
Forming a strong light-dark contrast background

Canopy Layer (Upper Part):

Dense golden yellow ginkgo tree canopy
Naturally hanging down from the top of the frame, forming a "frame" effect
Leaves are rich in layers, light scattering through the leaves

Optional Elements:

Text identification can be added to the top of the frame (such as "上城士電影" or other Chinese identification), enhancing the cinematic feel

Lighting Design (Dramatic Cinematic Lighting):
Core Light Source: Natural light + high contrast processing
Main Light Source:

Type: Soft scattered light in autumn (Golden Hour or overcast diffused light)
Direction: Falling from above or side-above (through ginkgo leaves)
Color Temperature: Warm tone (3500K-4500K), creating an autumn warmth

Light and Shadow Processing (Key Technique):

Dark Background + Bright Subject:

Background (traditional architecture) treated as dark tone (underexposed by 1-2 stops)
Character subject appropriately brightened (normal or slightly overexposed), forming a strong contrast
This light-dark contrast creates drama and cinematic feel

Edge Light/Rim Light:

Soft halo effect on the character's outline
Enhancing the separation between the character and the background

Light Quality:

Light passing through ginkgo leaves forms dappled light and shadow
Ground ginkgo leaves reflect warm-toned light
Character's face and clothing are illuminated by soft diffused light

Color System (Warm-Toned Cinematic Aesthetic):
Main Color Palette:

Dominated by warm colors: golden yellow, light apricot, warm brown, deep red, off-white
Strong light-dark contrast: bright areas (character, ginkgo leaves) vs. dark areas (architectural background)
Saturation: Moderately soft, avoiding excessive vibrancy

Color Layering:

Character Layer:

Skin Tone: Natural healthy East Asian skin tone, slightly warm-toned
Clothing: Light apricot or off-white long dress
Hair: Black (forming layers with the dark background)

Environment Layer:

Upper Part: Golden yellow ginkgo tree canopy (high brightness, high saturation)
Middle Part: Dark red wooden architecture (low brightness, low saturation)
Lower Part: Golden yellow ginkgo fallen leaves (medium brightness)

Prop Layer:

Transparent floral bag: Transparent texture + colored accents from internal flowers

Color Contrast:

Warm-cool contrast: Dark-toned architecture (leaning cool) vs. warm-toned character and ginkgo
Light-dark contrast: Dark background vs. bright subject (core of cinematic feel)
Saturation contrast: High saturation ginkgo vs. soft clothing

Technical Aesthetic (Hyper-realistic Cinematic Texture):
Photography Parameters:

Aperture: Medium aperture (f/4 - f/5.6), maintaining clarity from foreground to character, moderate background blur
Lens: Medium to medium-telephoto (50mm - 85mm)
Depth of Field Control:

Foreground (ground ginkgo leaves): Clear
Character subject: Extremely clear
Background (architecture, canopy): Moderately clear but distinct layers

Hyper-realistic Texture Presentation:

Skin Texture:

Visible pores, fine lines, and skin details
Translucency and natural sheen of skin under light

Hair Texture:

Flow and luster of each strand of hair
Texture and layers of the braid (if using a braided style)

Clothing Fabric:

Traditional pattern texture of the long dress
Wrinkles, drape, and luster of the fabric
Texture difference between silk or cotton/linen

Environmental Texture:

Vein texture and edge details of ginkgo leaves
Traces of time on stone steps (moss, weathering, cracks)
Texture and carving details of wooden architecture
Transparent texture and reflection of the transparent floral bag

Film Aesthetic:

Grain: Strong film grain (simulating 35mm or medium format film)
Color Rendering: Warm-toned rendering of Fuji Velvia or Kodak Portra
Contrast: High contrast (deep shadows, translucent highlights)
Tone Curve: S-curve, enhancing cinematic feel

Compositional Aesthetic (Cinematic Visual Language):
Vertical Composition Logic:

Top: Bottom = 1:2 (ginkgo canopy occupies about 1/3 of the top, character and ground occupy 2/3)
Golden Ratio: Character positioned near the golden ratio points of the frame

Framing Effect:

Ginkgo canopy hangs from above, forming a natural "frame"
Dark-toned architecture forms boundaries on both sides, focusing the gaze on the character

Visual Guide Lines:

Lines of the steps guide the gaze to the character
Spread of ginkgo leaves creates depth
Vertical lines of the architecture enhance frame stability

Negative Space and Breathing Room:

Dark-toned background serves as "negative space," allowing the frame to breathe
Avoiding excessive filling, maintaining a quiet atmosphere

Narrative Theme and Emotion:
Core Theme:
"New Chinese Style Autumn Zen" — the fusion of traditional architecture, natural autumn scenery, and modern improved Chinese style clothing, using cinematic light-dark contrast to create a poetic scene of "the integration of traditional aesthetics and contemporary life"
Visual Symbol Interpretation:

Ginkgo leaves: Representing the gentleness of autumn, the sedimentation of time, the cycle of life
New Chinese style long dress: Metaphor for the modern rebirth of traditional aesthetics, the contemporary expression of Oriental elegance
Dark-toned architecture + bright subject: Conveying the life concept of "seeking tranquility amidst the hustle and bustle," inner peace and strength
Sideways gaze into the distance: Symbolizing longing for the future, inner thought and contemplation

Emotional Atmosphere:

Quiet, poetic, Zen
```

## High Contrast Black and White Studio Portrait Prompt

> Sinematik, minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A high resolution black and white portrait of a girl wearing a sharp black turtle neck and chic small gold earrings along with Korean bun. She stands confidently in minimal studio setting slightly to the side dramatic studio lighting creates bold geometric shadows on her face and background strong cross beams of light. Cut through the shadows her expression is calm introspective and slightly distant the image has cinematic, high quality nor tone with high contrast and fine detail on her face and suits texture soft brokeh background portrait (9:16) 8K resolution
```

## Intimate Fashion Portrait at a Luxury Pool Edge

> Fotogerçekçi, sinematik moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_type": "Lifestyle Photography, Intimate Fashion Portraiture",
  "meta": {
    "aspect_ratio": "4:3",
    "quality": "Cinematic, UHD 8K, Professional Studio Quality",
    "camera": "Full-Frame DSLR/Mirrorless Camera (e.g., Sony A1, Canon R5)",
    "resolution": "16K, Ultra High Definition (UHD)",
    "lens": "Mid-Telephoto Prime Lens (85mm to 105mm)",
    "style": "Hyperrealistic Photography, Cinematic Glamour, High Fashion Magazine Aesthetic"
  },
  "scene": {
    "location": "Edge of a modern outdoor swimming pool or hot tub",
    "environment": "Minimalist luxury architecture, wide border made of matte light-gray concrete or stone, subtle dark green foliage in the background",
    "time": "Late Golden Hour / Dusk (Dämmerung)",
    "atmosphere": "Intimate, sensual, warm, tranquil, affluent"
  },
  "camera_perspective": {
    "pov": "Medium Shot (from waist/chest to mid-thigh)",
    "angle": "Slightly Elevated/High Angle (from the pool's edge viewpoint)",
    "framing": "Tight, Harmonic Composition, focused on subject interaction",
    "lens_effect": "Ultra-Shallow Depth of Field (DoF), extreme creamy soft bokeh (f/2.0)",
    "focus_priority": "Razor-sharp focus on faces and the interaction zone (hand on waist)"
  },
  "subject": {
    "gender": "Female",
    "age": "Early 20s to Mid 20s",
    "ethnicity": "Photogenic, emphasis on deep tan",
    "body": {
      "type": "Athletic, toned, sleek",
      "waist": "Slim",
      "chest": "Defined décolletage (right subject)",
      "hips": "Defined",
      "ass": "Accentuated contour (left subject)",
      "skin": "Deeply tanned, flawless but hyper-detailed texture, subtle sheen of bronzing oil"
    },
    "pose": {
      "position": "Sitting on the wide pool coping/edge, facing inwards",
      "stance": "Harmonic V-composition",
      "upper_body": "Left Subject: Defined back and profile. Right Subject: Three-quarter profile and full décolletage.",
      "lower_body": "Legs submerged or dangling slightly above water",
      "legs": "Toned",
      "arms": "Left subject's left hand rests gently on the right subject's waist, lightly pulling the corset laces.",
      "shoulders": "Off-the-shoulder, defined contours visible via rim light",
      "energy": "Intimate, tender, flirtatious"
    },
    "expression": {
      "eyes": "Intense, familiar eye contact between subjects",
      "gaze": "Direct and intimate",
      "mouth": "Subtle, light, coquettish smile/smirk",
      "face_vibe": "Radiant, natural makeup, healthy glow"
    },
    "hair": {
      "color": "Left: {argument name="left subject hair color" default="Bright Platinum Blonde"}. Right: Warm Honey Blonde with highlights.",
      "style": "Wavy, slightly tousled, high ponytail on both",
      "behavior": "Slightly damp/messy"
    },
    "outfit": {
      "top": {
        "type": "Two-piece swimsuit/loungewear crop tops",
        "pattern": "Solid",
        "colors": [
          "Pure White",
          "Bright White"
        ],
        "fabric": "Fine ribbed str"
    }
  }
}
```

## Tactile Wax Seal Logos

> Minimal görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Tactile wax seal logos
```

## Extreme Top-Down Skyscraper Edge Portrait Prompt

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

## Hyper-Photorealistic Greek Portrait Prompt (Golden Hour)

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_type": "Professional RAW Color Photograph",
  "shot": "Medium Close-up (MCU)",
  "shot_details": "High Dynamic Range (HDR) portraiture, hyper-detailed textural fidelity, studio quality lighting setup",
  "style": "Hyper-Photorealistic Cinematic Portraiture, Octane Render, Ray Tracing",
  "quality": "32k resolution, UHD, extreme textural detail, professional gallery quality",
  "color_grade": "Warm, highly saturated Cycladic palette, stark contrast between radiant white and deep Aegean blue, golden hour luminosity, High Dynamic Range (HDR)",
  "meta": {
    "resolution": "32k UHD"
  },
  "camera": {
    "device": "{argument name="camera device" default="Sony a7 R V"} Mirrorless Full-Frame Camera",
    "lens": "85mm prime lens",
    "aperture": "f/1.4 (Wide Open)",
    "angle": "Eye-level shot (Eye-level angle)",
    "framing": "Medium Close-up (Head and shoulders to mid-chest)",
    "pov": "Direct, centered perspective",
    "focus": "Precise, tack-sharp focus locked specifically on the subject's pupils",
    "lens_effect": "Extreme Shallow Depth of Field (DoF), creamy bokeh background, subtle atmospheric haze, subtle organic film grain"
  },
  "lighting": {
    "description": "Dramatic cinematic volumetric backlighting and fill",
    "type": "Natural Daylight, Golden Hour",
    "source": "Low, warm sun positioned behind the subject",
    "primary": "Intense Golden Hour Backlight",
    "secondary": "Soft, reflective fill light bouncing off the brilliant white Cycladic stone architecture onto the face",
    "highlights": "Luminous, saturated golden rim lighting defining hair and shoulders",
    "shadows": "Deep, but soft shadows characteristic of high-end portrait fill"
  },
  "scene": {
    "location": "{argument name="location" default="Santorini, Greece"} (Cycladic Islands)",
    "environment": "Exterior, worn steps of a traditional, bright whitewashed Cycladic stone building",
    "time": "Late afternoon (Golden Hour)",
    "atmosphere": "Clear warm summer day, subtle atmospheric heat haze softening the distant sea"
  },
  "subject": {
    "gender": "Female",
    "age": "Mid 20s to Early 30s",
    "ethnicity": "Greek/Hellenic (Mediterranean)",
    "appearance": "Strikingly beautiful, natural, petite features",
    "body": {
      "type": "Slender, petite",
      "chest": "Subtle, elegant cleavage visible"
    },
    "expression": {
      "gaze": "Directly into the camera, engaging",
      "mouth": "Warm, authentic, genuine smile radiating joy",
      "face_vibe": "Relaxed, serene, joyful"
    },
    "pose": {
      "description": "Natural, relaxed standing posture, head slightly tilted towards the camera",
      "energy": "Engaging and inviting"
    }
  },
  "wardrobe": "Authentic Traditional Hellenic Peplos and Himation attire",
  "outfit_details": {
    "top": {
      "type": "Peplos (draped tunic)",
      "color": "Pure white (linen/muslin)",
      "details": "Richly textured fabric, elegant, intricate draping securing the chiton over the shoulder, de"
```

## Cinematic Winter Fashion Prompt (Sophie Rain Likeness)

> Sinematik, lüks moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_generation_request": {
    "aspect_ratio": "3:4",
    "style": "Cinematic Close-up Fashion Photography",
    "quality": "8K / Ultra-High Detail",
    "subject": {
      "identity": "Young adult woman, {argument name="subject likeness" default="Sophie Rain"}-inspired likeness",
      "pose": {
        "description": "Dynamic balletic stance, spontaneous and joyful",
        "position": "Balancing on one leg, other leg bent and lifted high, body slightly tilted",
        "arms": "One arm raised catching snowflakes with open palm, other arm following the flow of movement"
      },
      "expression": {
        "mood": "Genuinely happy and lively",
        "features": "Wide natural smile, slightly parted lips, eyes sparkling with emotion, cheeks flushed from cold"
      },
      "physical_details": {
        "skin": "Realistic texture, fine pores, subtle asymmetry, soft highlights, no plastic smoothing",
        "hair": "Long blonde hair flowing from beanie, damp strands clinging to cheeks/forehead from melting snow"
      }
    },
    "apparel": {
      "theme": "Monochrome Red-white winter look",
      "layers": [
        {
          "item": "Oversized open puffer jacket",
          "details": "Thick creamy-white, fluffy texture, visible stitching, realistic down volume and compression folds"
        },
        {
          "item": "Cropped hoodie",
          "details": "Glossy red latex with V deep cleavage making visible her big bust, gentle wrinkles, worn underneath jacket"
        },
        {
          "item": "High-waisted red latex leggings,
          "details": "Glossy stretch fabric, cremisi-red, subtle tension at knees and hips"
        }
      ],
      "accessories": [
        {
          "item": "Knit beanie",
          "details": "Extra-fluffy, visible yarn texture, red"
        },
        {
          "item": "Mittens",
          "details": "Long creamy-white fluffy fibers, catching falling snowflakes"
        }
      ],
      "footwear": {
        "style": "Pink Moon-boot inspired lace-up winter boots",
        "details": "White fur-lined, realistic rubber soles, snow buildup around the edges"
      }
    },
    "environment": {
      "setting": "Nighttime exterior of a modern luxury building hotel in {argument name="location" default="zermatt"}",
      "architecture": "Sharp geometric wood with triangular patterns",
      "props": "Luxury green lime Lamborghini Urus SUV with red alloy wheels parked nearby, partially covered in frost and snow",
      "ground": "Thick uneven snow blanket with visible footprints and compression points",
      "weather": "Heavy dense snowfall, large snowflakes frozen in mid-motion with slight blur"
    },
    "lighting_and_atmosphere": {
      "primary_lighting": "Cold blue-white ambient winter light",
      "secondary_lighting": "Warm orange glow from building interior/windows",
      "visual_effects": [
        "Cinematic color separation",
        "Soft bokeh highlights in background",
      ]
```

## Hard Flash Backless Dress Night Photo Prompt

> Fotogerçekçi fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
"subject": {
"description": "Young adult female with tanned, bronzed skin and long, dark brunette hair parted in the middle. She has distinct, sharp facial features including high cheekbones, a straight nose, arched eyebrows, and full, glossy lips. She is wearing a floor-length black maxi dress with very thin spaghetti straps. The dress features an extremely low, open back that exposes the entire back down to the lumbar region, revealing the spinal groove and shoulder blades.",
"anatomy_constraints": {
"body_type": "Fit but soft, realistic proportions",
"skin_texture": "High fidelity pores, slight sheen from flash, natural skin imperfections, visible mole/freckle on upper back",
"bust_volume": "Natural fullness implied by side profile visibility, gravity-affected soft tissue",
"back_details": "Visible scapula definition, distinct spinal indentation, smooth muscle tone"
}
},
"pose": {
"type": "Seated twist, looking back",
"description": "The subject is sitting on stone steps, body oriented away from the camera (posterior view). She is twisting her torso significantly to the left to look back over her left shoulder directly at the lens. Her back is arched, accentuating the curve of the spine. The left arm is resting on the leg/knee area (mostly obscured), and the right arm is relaxed. The neck is turned sharply to maintain eye contact.",
"alignment": "Head turned left, eyes locked on camera, chin slightly lowered"
},
"environment": {
"setting": "Outdoors at night, residential or garden staircase",
"elements": [
"Beige/light grey stone steps with dark grout lines",
"Low stone retaining wall",
"Dark green leafy bushes and hedging in the immediate background",
"Night sky (implied dark void)"
]
},
"camera": {
"shot_type": "Medium shot, slightly high angle",
"perspective": "Looking down at the subject, close proximity",
"focal_length": "35mm to 50mm equivalent",
"depth_of_field": "Deep enough to keep face and back in focus, slight fall-off in background foliage"
},
"lighting": {
"type": "Direct on-camera flash (hard flash photography)",
"characteristics": [
"High contrast",
"Sharp, defined shadows cast on the wall behind the subject",
"Bright specular highlights on the shoulder, cheekbone, tip of nose, and forehead",
"Reflective sheen on the skin due to flash intensity",
"Vignetting at the edges due to flash fall-off"
]
},
"mood_and_expression": {
"mood": "Alluring, mysterious, confident, nightlife aesthetic",
"expression": "Sultry, neutral to slightly parted lips, intense direct gaze",
"eye_contact": "Direct, piercing"
},
"style_and_realism": {
"style": "Flash photography, paparazzi style, candid social media aesthetic, raw realism",
"fidelity": "Photorealistic, unpolished texture, high ISO noise simulation"
},
"colors_and_tone": {
"palette": [
"Deep blacks (dress, background shadows)",
"Warm bronzed skin tones",
"Beige/cream stone colors",
"Deep forest greens (foliage)"
],
"tonality": "Warm ski"
```

## Red Carpet Juxtaposition Prompt: Margot Robbie as Wednesday and Jenna Ortega as Barbie

> Fotogerçekçi, sinematik moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A glamorous luxury red carpet event at night, photographers and soft flashes in the background, velvet ropes, polished marble flooring, and warm ambient lights reflecting off metallic surfaces. Two famous actresses pose side by side for the cameras, captured in a casual red-carpet photography style, natural and candid rather than staged.

{argument name="actress 1 name" default="Margot Robbie"} (left):
She is wearing a dark gothic black dress inspired by Wednesday’s outfit—a fitted black gown with sheer long sleeves, high neckline with subtle ruffle detailing, corset-like structure, and elegant Victorian undertones. The fabric is matte black with delicate transparency on the sleeves. Her styling is dreadful and intense, with a cold, piercing gaze, minimal expression, pale makeup, dark eye emphasis, and a restrained, ominous presence. Her posture is rigid and composed, radiating quiet menace and confidence.

{argument name="actress 2 name" default="Jenna Ortega"} (right):
She is dressed in Barbie-inspired clothing, wearing a bright pink gingham-style dress with a cinched waist, playful silhouette, and soft, feminine detailing. The look is cheerful and vibrant, paired with light makeup, glossy lips, and a warm smile. Her body language is open and joyful, slightly angled toward the cameras, embodying optimism and charm.

The contrast between the two is striking: dark vs bright, dreadful vs cheerful, gothic elegance vs playful glamour.

Lighting is natural red-carpet flash mixed with warm ambient lights, realistic skin texture, subtle motion blur from photographers, shallow depth of field isolating the subjects. The image feels like an authentic celebrity moment captured between poses.

Aspect ratio: 3:4

Style & Mood

High-end red carpet, cinematic contrast, fashion juxtaposition, casual celebrity photography, modern pop-culture crossover.

Photography Details

Eye-level angle, candid stance, 35mm lens look, realistic flash lighting, photorealistic, editorial but natural.
Negative Prompt

Over-posed studio look, exaggerated expressions, cartoon style, harsh shadows, costume exaggeration, low resolution, distorted faces.
```

## Mugshot Portrait with Custom Slate Text Prompt

> Sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
"parameters": {    
 "aspect_ratio": "2:3",    
 "version": "6.0",     
"style_type": "Realistic photograph, cinematic lighting, high detail, gritty texture" 
  },  
 "subject_description": {     
"demographics": "Beautiful young woman, fair skin.",     "hair": "Dark long length black hair, some strands falling over her forehead.",     
"details": "Some smudges of black soot and dirt on her face, neck, and hand (not in much amount)."  
 },  
 "attire": {     "outerwear": "Bright orange prisoner jumpsuit (boiler suit), slightly oversized. Distressed and dirty, covered in black soot stains.",     
"details": 
"The number '000' is printed in large black font on the right side of the chest.",    
 "under_layer": "Grey crew-neck t-shirt visible underneath.",    
 "accessories": "Silver rings on fingers."   },   "pose_and_expression":
 {     
"stance": "Standing in a mugshot lineup stance. Making direct eye contact with the camera.", 
    "expression": "Deadpan, serious, nonchalant, looking unimpressed or bored.",     
"right_hand_action": "Raised casually, fingers touching the hair behind her right ear/neck area.",     "left_hand_action": 
"Holding a black and white clapperboard/slate in front of her chest."  
 },
  "props": {     "slate_board_content": {      
 "main_text": "🚫 ARRESTED 🚫 For illegally {argument name="crime description" default="Money"}",       "date": "{argument name="date" default="12-28 25-26"}"    
 } 
  }, 
  "environment":
 {   
  "setting": "A gritty, dilapidated room. The wall behind is peeling, cracked, and textured, resembling an abandoned concrete building or a ruined police station.",    
 "background_elements": [      
 "Height chart on the wall.",       "The word 'POLCIE' written at the top left of the wall."   
  ] 
  } 
}
```

## Cyberpunk Neon Alley Fashion Portrait Prompt

> Sinematik, minimal moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "scene_overview": {
    "setting": "Narrow urban alley at night",
    "environment": "Rainy, wet ground with reflective puddles",
    "atmosphere": "Cyberpunk, futuristic, neon-lit, moody and cinematic"
  },
  "primary_subject": {
    "type": "Human female",
    "pose": "Standing and leaning slightly against a graffiti-covered wall",
    "expression": "Calm, confident, slightly serious",
    "gaze": "Directly facing the camera",
    "emotion": "Cool, composed, futuristic elegance"
  },
  "appearance": {
    "hair": {
      "color": "Icy blue with silver tones",
      "style": "Wavy, shoulder-length, softly tousled"
    },
    "skin_tone": "Fair with smooth complexion",
    "makeup": {
      "style": "Minimal yet sharp",
      "details": "Defined eyes, natural lips"
    },
    "accessories": {
      "earrings": "Long, dangling metallic earrings"
    }
  },
  "clothing": {
    "outfit_type": "Full-body futuristic jumpsuit",
    "material": "Glossy, holographic, translucent vinyl-like fabric",
    "color_palette": [
      "Iridescent blue",
      "Pink",
      "Purple",
      "Silver reflections"
    ],
    "design_details": {
      "collar": "High-neck, mandarin-style",
      "closures": "Decorative frog-button style fasteners",
      "fit": "Form-fitting, sleek silhouette"
    }
  },
  "secondary_subject": {
    "type": "Cat illustration / mural",
    "location": "Painted on the wall beside the woman",
    "style": "Neon-outline graffiti",
    "color": {
      "fur": "White with soft blue glow",
      "eyes": "Bright cyan",
      "outline": "Electric neon blue"
    },
    "expression": "Alert and calm",
    "effect": "Appears semi-holographic due to glow"
  },
  "lighting": {
    "primary_light": "Neon signage glow from background",
    "secondary_light": "Soft ambient reflections from wet ground",
    "color_temperature": [
      "Cool blue",
      "Teal",
      "Pink highlights"
    ],
    "effects": [
      "Glow",
      "Reflections",
      "Soft bokeh"
    ]
  },
  "background": {
    "elements": [
      "Out-of-focus neon signs",
      "Urban walls with layered graffiti",
      "Rain streaks"
    ],
    "depth_of_field": "Shallow, strong background blur",
    "perspective": "Street-level, cinematic framing"
  },
  "art_style": {
    "genre": "Cyberpunk fashion photography",
    "influences": [
      "Futuristic street fashion",
      "Neo-noir",
      "Sci-fi urban aesthetic"
    ],
    "mood": "Stylish, mysterious, futuristic"
  },
  "camera_details": {
    "shot_type": "Medium-full portrait",
    "angle": "Eye-level",
    "focus": "Sharp on subject, blurred background",
    "lens_effects": [
      "Bokeh",
      "Light bloom"
    ]
  },
  "color_palette_overall": {
    "dominant_colors": [
      "Neon blue",
      "Iridescent cyan",
      "Purple",
      "Pink"
    ],
    "contrast": "High contrast between subject and background"
  },
  "prompt_tags": [
    "cyberpunk",
  ]
```

## Fashion Portrait with Puss in Boots 3D Character

> Fotogerçekçi, minimal moda çekimi üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
A relaxed, premium fashion portrait in a studio setting. A real human model with a confident, charming smile and a preserved face rests an arm naturally on the shoulder of a true human scale photorealistic 3D animated character, {argument name="animated character" default="Puss in Boots"}. The human wears an oatmeal beige knitted sweater, high-waisted dark jeans, and clean white sneakers. {argument name="animated character" default="Puss in Boots"}, rendered with highly realistic ginger fur texture, expressive large eyes, and his signature leather hat, boots, and belt, stands with a suave, confident posture. The background is a clean warm taupe or neutral studio backdrop. Soft studio lighting with subtle rim light enhances the detailed fur texture and creates a natural chemistry between the subjects. 3/4 framing, high-end fashion editorial.
```

## Luxury Hotel Fashion Portrait Prompt with Kuromi Clip

> Fotogerçekçi, sinematik moda çekimi üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Use the same face from the reference image without changing any facial features.

A photorealistic fashion portrait of a beautiful young western woman with fair skin and long ginger-blonde hair styled in a voluminous messy updo bun. She has large light blue-green eyes, dramatic long eyelashes, sharp winged eyeliner, and glossy pink-peach lips. She wears a tiny black {argument name="hair clip brand" default="Kuromi"} hair clip with purple accents, a delicate crescent moon tattoo on her upper chest, and a small heart-shaped pendant necklace.

She is dressed in a tight off-shoulder dusty-rose pink velvet minidress with a ruched twisted bust, very low neckline, deep cleavage, short puff sleeves, fisnhets, and a form-fitting bodycon silhouette. She poses sensually with one hand gently touching her neck and cheek, looking slightly upward with a dreamy, seductive expression.

The scene is set in {argument name="hotel name" default="burj al arab"} luxury hotel bedroom with dark walls, subtle mirror reflections, soft fog in the air, and warm cinematic lighting with golden rim light. Shallow depth of field, soft bokeh background, ultra-detailed realistic skin texture, high-end makeup, sharp focus, shot on an 85mm lens, RAW photo, 8k quality.
```

## Ultra-Realistic 3D Automotive Brand Render

> Fotogerçekçi, sinematik 3B sahne üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
An ultra-realistic, high-fidelity 3D render of the word [{argument name="car brand name" default="CAR_BRAND"}] crafted using the brand’s exact official typography, seamlessly integrated into a symbolic environment that authentically reflects the heritage, engineering ethos, and cultural identity of [{argument name="car brand name" default="CAR_BRAND"}]. Centered in the scene is a photorealistic, production-accurate vehicle from [{argument name="car brand name" default="CAR_BRAND"}] — instantly recognizable and meticulously detailed down to badges, grilles, and wheel design. The setting is grounded in reality, with natural lighting, accurate weather conditions, and physically based materials. Top-right corner: the official [{argument name="car brand name" default="CAR_BRAND"}] logo, cleanly overlaid with subtle transparency. Rendered with cinematic depth of field, ray-traced reflections, and studio-grade realism indistinguishable from a professional automotive photograph.
```

## Cinematic Cyberpunk Portrait with Split Neon Lighting

> Sinematik, minimal portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
"image_type": "studio portrait",
"composition": {
"framing": "tight head-and-shoulders close-up",
"camera_angle": "eye-level",
"orientation": "vertical",
"symmetry": "near-perfect central symmetry",
"focus": "sharp focus on eyes and facial features",
"depth_of_field": "shallow, background fully blurred to black"
},
"subject": {
"pose": "frontal, facing camera directly",
"expression": "calm, confident, intense gaze",
"eye_direction": "looking straight into lens",
"facial_features": {
"skin_texture": "visible pores and fine lines, realistic skin detail",
"eyes": "light-colored eyes emphasized by catchlights"
},
"hair": {
"style": "medium-length, brushed back",
"texture": "natural, slightly tousled",
"color": "dark brown with subtle gray highlights"
}
},
"wardrobe": {
"top": "white crew-neck t-shirt",
"outerwear": "dark jacket or coat with soft texture",
"accessories": "thin chain necklace partially visible"
},
"lighting": {
"style": "cinematic, high-contrast neon lighting",
"key_light": {
"position": "front-left",
"color": "{argument name="key light color" default="cool cyan/blue"}",
"effect": "dominant illumination across face and torso"
},
"rim_light": {
"position": "rear-right",
"color": "{argument name="rim light color" default="saturated red/magenta"}",
"effect": "strong edge highlight on hair and face contour"
},
"fill_light": "minimal to none",
"contrast_level": "high",
"mood": "dramatic, futuristic, intense"
},
"color_palette": {
"dominant_colors": ["cyan blue", "deep red", "black"],
"color_temperature": "mixed cool and warm neon tones",
"saturation": "high saturation on lighting, neutral clothing tones",
"color_grading": "stylized cyberpunk-inspired grading"
},
"background": {
"environment": "studio",
"details": "pure black background with no visible texture or objects",
"separation": "strong subject-background separation via rim lighting"
},
"technical_details": {
"camera_style": "professional studio photography",
"lens_effect": "slight compression typical of portrait lens",
"estimated_focal_length": "85mm equivalent",
"image_sharpness": "high",
"noise": "minimal",
"dynamic_range": "controlled highlights with deep shadows"
},
"artistic_style": {
"genre": "cinematic portrait",
"influences": ["cyberpunk", "neo-noir", "editorial fashion"],
"visual_aesthetic": "bold, modern, high-impact",
"post_processing": {
"skin_retouching": "subtle, realistic",
"color_enhancement": "strong split-toning blue/red",
"clarity": "enhanced micro-contrast"
}
},
"overall_impression": {
"tone": "powerful and enigmatic",
"intended_use": "editorial, album cover, cinematic poster, AI style reference",
"style_recreation_keywords": [
"cinematic neon portrait",
"blue and red split lighting",
"black background",
"intense direct gaze",
"cyberpunk color grading",
"high-contrast studio lighting"
]
}
}
```

## Low-Angle Streetwear Portrait with Architectural Text

> Fotogerçekçi, sinematik moda çekimi üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Create an ultra-realistic portrait using the uploaded photos, keeping my face perfectly accurate with no changes to structure or expression.
I’m standing in a modern studio, leaning casually against a large white sculptural installation of the text “{argument name="year text" default="2026"}” arranged vertically, with each letter stacked upward like a tall architectural totem. The sculpture is the same height as me so the composition feels balanced and powerful. I’m leaning one shoulder lightly against the vertical “{argument name="year text" default="2026"}” structure.
My body faces slightly to the side with most of my weight resting on one leg in a relaxed, confident stance. Both hands rest comfortably inside my cargo pockets. My head tilts a little as I look calmly toward the camera
I’m wearing an oversized NIKE  WHITE t-shirt. I’ve paired it with black OVERSIZED cargo pants and clean white NIKE AIR FORCE sneakers with visible laces and defined soles. I’m also wearing black gradient sunglasses.
The shot is taken from a low angle to boost presence and make the vertical {argument name="year text" default="2026"} sculpture feel bold and architectural beside me.
Lighting is controlled and directional, creating soft shadows across the sculpture and subtle highlights on my face and outfit. The backdrop is a clean dark grey studio background with crisp white details.
The camera look matches an 85mm portrait lens for cinematic depth, gentle compression, and natural proportions.
The final mood is modern, editorial, and confident, blending streetwear presence with architectural design in a striking low-angle portrait.
```

## Nightlife Collage Prompt (Sadie Sink Likeness)

> Kolaj üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "scene_type": "nightlife_lifestyle",
  "setting": {
    "location": "outdoor restaurant or lounge patio",
    "time": "night",
    "environment": "urban, intimate, upscale",
    "lighting": "warm ambient lighting from patio heaters and string lights"
  },
  "composition": {
    "format": "four-image collage",
    "layout": "2x2 grid",
    "continuity": "same subject, outfit, and location across all frames"
  },
  "subject": {
    "type": "person",
    "appearance": {
      "hair": {
        "color": "blonde",
        "length": "long",
        "style": "loose, softly waved"
      }
    },
    "clothing": {
      "outerwear": "White leather jacket",
      "top": "White cut-out hot crop top",
      "bottom": "White fitted mini skirt"
    },
    "expressions": [
      "confident",
      "relaxed",
      "contemplative",
      "posed"
    ],
    "poses": [
      "standing with wine glass",
      "seated holding wine glass",
      "leaning with hands near waist",
      "resting chin on hand"
    ]
  },
  "objects": [
    {
      "type": "wine_glass",
      "content": "red wine",
      "held": true
    },
    {
      "type": "patio_heater",
      "description": "tall outdoor gas heater emitting warm light"
    },
    {
      "type": "met"
```

## Avant-Garde Streetwear and Vintage Auto Prompt

> Fotogerçekçi, sinematik moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "concept": "Avant-Garde Streetwear & Vintage Auto",
  "visual_elements": "Woman in architectural blazer and metallic boots, leaning on a matte black vintage sports car, sunset reflections",
  "style": "Vogue editorial, cinematic lighting, 35mm film grain, hyper-realistic",
  "ar": "--ar 4:5"
}
```

## Paparazzi Flash Crowd Scene Prompt (Identity Preservation)

> Fotogerçekçi, sinematik sahne üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt": "A hyper-realistic, ultra-detailed 8K cinematic photograph captured from a high-angle perspective using a wide-angle lens, looking directly downward into a dense, almost circular crowd, creating a strong sense of enclosure and spotlight focus.\n\nAt the center stands a confident man wearing a dark tailored suit with a dark collared shirt and round sunglasses. Use the uploaded face strictly as reference to preserve the exact identity and facial features. His right hand is raised toward the camera with the palm facing outward in a clear 'stop' or 'talk to the hand' gesture, conveying authority and control.\n\nHe is completely surrounded by a tightly packed crowd of smiling women, forming a near-perfect circle around him. The women are dressed in dark, elegant, or subtly shimmering evening attire. Their faces and shoulders densely fill the mid-ground, many looking toward the central man or directly at the camera, enhancing the sense of attention and chaos.\n\nIn the immediate foreground at the bottom of the frame, multiple photographers are visible holding professional DSLR cameras equipped with large external flash units. The flashes are actively firing, producing intense, direct frontal lighting on the central figures.\n\nLighting and mood: Dramatic, high-contrast paparazzi-style lighting with blown-out highlights on faces and clothing, sharp rim lighting on some figures, and deep, near-black shadows in the background. The lighting emphasizes a glamorous yet chaotic paparazzi frenzy.\n\nVisual quality: Extremely sharp focus on the main subjects, hyper-detailed textures on skin, fabric, sunglasses, and camera equipment. Cinematic color grading, realistic skin tones, shallow depth of field where appropriate, premium editorial photography aesthetic.",
  "negative_prompt": "low resolution, blur, soft focus, cartoon, illustration, CGI, distorted anatomy, extra limbs, extra fingers, washed-out colors, flat lighting, studio setup, empty background, watermark, logo, text",
  "aspect_ratio": "2:3",
  "style": "hyper-realistic cinematic",
  "lighting": "high-contrast paparazzi flash lighting",
  "camera": "DSLR, wide-angle lens, high-angle shot",
  "resolution": "8K",
  "quality": "ultra high"
}
```

## Metallic Purple Street Fashion Prompt

> Fotogerçekçi, minimal moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_configuration": {
    "subject": {
      "demographics": "Young woman, early 20s",
      "appearance": "Platinum blonde to silver long hair worn down, fair skin, dark eyes, soft natural smile, attractive features",
      "pose": "Standing relaxed, one hand gently raised, facing camera, direct eye contact"
    },
    "apparel": {
      "outfit_type": "Two-piece matching set",
      "material": "Metallic, high-gloss, shiny purple fabric (lamé or spandex blend)",
      "top": "Cropped top with short puff sleeves, sweetheart neckline, and a front tie-knot",
      "bottom": "Ruched mini skirt in matching metallic purple",
      "accessories": "Long pink manicured nails, minimal jewelry"
    },
    "environment": {
      "location": "Outdoors",
      "background": "Textured red brick wall",
      "context": "Casual street fashion photoshoot"
    },
    "technical_details": {
      "lighting": "Bright natural sunlight (golden hour), casting side shadows against the brick wall",
      "camera": "Medium shot, eye-level, sharp focus",
      "style": "Photorealistic, 8k resolution, influencer aesthetic, high definition, vibrant colors"
    }
  }
}
```

## High-Fidelity Texture Test: Girl with Kylie Lip Kit in Snow

> Kadın figürlü görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_generation_request": {
    "scene_description": {
      "subject": {
        "main": "A young girl",
        "action": "Applying the latest Kylie Cosmetics lip kit",
        "details": [
          "Snowflakes melting on her lashes",
          "Soft matte lips in a rosy nude shade"
        ],
        "clothing": "Pink Ralph Lauren winter jacket collar framing her face"
      },
      "setting": "Snowy alpine mountain"
    },
    "technical_enhancements": {
      "surface_and_texture": [
        "High-fidelity micro-detail",
        "Accurate material response",
        "Natural specularity",
        "Realistic micro-shadows",
        "Fine surface imperfections",
        "True-to-material depth",
        "Tactile realism"
      ],
      "rendering_rules": [
        "Add skin realism",
        "Fix any small broken details",
        "Keep original color grading"
      ],
      "exclusions": [
        "Plastic skin appearance"
      ]
    },
    "metadata": {
      "aspect_ratio": "2:3"
    }
  }
}
```

## Oversized Shirt Fashion Editorial Prompt

> Minimal, lüks moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
subject({argument name="subject type" default="muse"}, early 20s, fit hourglass figure, slim waist, full bust, toned limbs)
action(one hand gripping shirt hem, dynamic windblown pose, active body tension, candid movement moment)
appearance(long voluminous dark wavy hair blowing in wind, messy chic, milky white porcelain skin, fair glowing complexion, sultry expression, glossy lips parted, direct confident gaze, minimal makeup)
outfit(oversized white shirt worn alone, translucent silk, open front, completely unbuttoned, naturally draped, hanging loosely, fabric clinging to curves, rolled cuffs, exposing collarbone, bare legs, billowing in wind, seamless silhouette)
environment(high-end architectural sanctuary, limestone textures, beige geometric structures, vertical architectural lines, zero perspective distortion, soft serene gallery aesthetics)
lighting(soft diffused indoor light, ambient glow, front-facing face illumination, gentle depth shadows)
style(fashion lifestyle editorial portrait, medium shot, thighs up, eye-level, sharp focus, 85mm lens telephoto compression, tilt-shift aesthetic for vertical lines)
aesthetic(pure & desire, ethereal, soft sultry, high-key elegance)

ar = 2:3
[Subject] = {argument name="subject identity" default="K-pop idol"}
```

## Early 2000s Flash Photo Identity Blend Prompt

> Retro fotoğraf üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Raw early-2000s flash-lit photo, vintage digicam aesthetic; man and woman (keep original faces from both uploaded photos exactly, do not alter facial features in any way, no face changes even 1%) standing back to back on a sidewalk near a street corner; outfits: layered casual looks denim jacket over white tank on her, dark jacket over ribbed tank on him; pose: bodies touching lightly at the back, hands hanging loosely, heads turned slightly away from camera; expression: serious, reserved, emotionally closed; lighting: aggressive direct flash flattening the scene, strong contrast between subjects and background; background: crosswalk, street sign, faded storefronts; composition: waist-up framing, awkward crop, candid street-photo energy; visible skin texture, natural pores, harsh flash emphasizing imperfections; grain, digital artifacts, early-2000s snapshot realism.
```

## Cinematic Portrait of Man in Streetwear

> Sinematik moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A cinematic portrait of a handsome man with a short styled haircut and trimmed beard, wearing a plain {argument name="shirt color" default="brown"} t-shirt and round black sunglasses, standing in side profile against a {argument name="background" default="textured concrete wall"}, warm golden-hour sunlight, shallow depth of field, muted earthy tones, natural light, sharp focus, modern fashion photography, 35mm lens, high detail, realistic.
```

## Cinematic Macro Shot of Sizzling Cheeseburger

> Fotogerçekçi, sinematik görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A hyper-realistic, cinematic close-up of a sizzling gourmet cheeseburger. The thick, juicy beef patty features a heavy, glossy char and is blanketed in vibrant orange cheddar cheese that melts and oozes down the sides in thick, viscous streams over a toasted brioche bun. The atmosphere is dramatic and smoky, with thick wisps of white and blue steam swirling upwards, surrounded by floating bright orange sparks, glowing embers, and frozen droplets of grease suspended in the air. The lighting is high-contrast and dramatic against a deep black background, emphasizing the glistening textures. Shot with a macro lens, shallow depth of field, and 8k resolution commercial food photography style.
```

## Analog Film Lifestyle Portrait on Bed

> Sinematik, retro portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A cinematic editorial lifestyle photograph with an analog film aesthetic, featuring [{argument name="subject name" default="Ana de Armas"}]. She is lying prone on a bed in a cozy, intimate bedroom, evoking nostalgic indie music and early-2000s editorial vibes. She has fair skin, soft yet expressive facial features, natural makeup with subtle emphasis on the eyes and lips, and medium-length auburn hair with loose layers and a slightly tousled, effortless texture. Her expression is calm, introspective, and gently alluring, looking directly into the camera.
She wears a fitted white cotton tank top and mid-rise blue denim shorts, styled casually and naturally, paired with white mid-calf socks featuring small black graphic details. Black over-ear headphones rest on her head. Her upper body is supported by her elbows; one hand lightly touches her lips, while the other holds a small 7-inch vinyl record close to her face. Her legs are bent upward behind her and softly crossed, forming a relaxed S-curve posture.
The bed is covered with white bedding that fills most of the frame as negative space. Scattered organically around her are multiple vinyl records, record sleeves, a black notebook covered in stickers, and small music accessories, arranged in an unstructured editorial layout. A wooden headboard and bedside table appear softly in the background.
Shot from a slightly elevated angle at close range, creating intimacy. Warm indoor lighting, soft shadows, low contrast, natural color palette with warm whites, skin tones, denim blue, and deep vinyl black. Subtle film grain, tactile textures, asymmetrical composition, editorial magazine photography, authentic indie bedroom culture, nostalgic and emotionally immersive mood.
```

## Micro Diorama of Chefs Building a French Patisserie

> Fotogerçekçi, lüks mimari görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Micro diorama photography, miniature world concept:

Tiny gourmet chefs wearing adorable miniature chef uniforms - toque blanche hats, striped aprons, tiny cooking utensils, embroidered kitchen towels

The characters are building a miniature French patisserie on top of a multi-layered mille-feuille dessert, featuring:
- A miniature chocolate fountain with tiny droplets cascading
- Miniature Éclair and Macaron towers, arranged artfully
- Small glowing sugar sculptures emitting magical sparkle effects
- Delicate spun sugar strands connecting between sculptures and decorations, warm twinkling glow
- Flaky pastry layers resembling mountain ranges
- Miniature chairs and tiny crystal glasses

Multiple chefs visible in different poses - some whisking tiny creams, some arranging macarons, some pouring chocolate

Background: dreamy French countryside with lavender fields, soft bokeh effect

Lighting: soft golden warm light, magical patisserie atmosphere, gentle rim lighting on characters

Style: hyper-realistic miniature photography, tilt-shift effect, shallow depth of field, macro lens perspective, whimsical and heartwarming mood --ar 1:1. A stylish handwritten signature "Étoile" is elegantly and small letters placed at the Bottom Right corner.. A stylish handwritten signature Willy is elegantly and small letters placed at the Bottom Right corner.
```

## Hyper-Realistic Candid Shopping Photo with Identity Lock

> Fotogerçekçi, sinematik fotoğraf üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "type": "image_generation_prompt",
  "style": "ultra-realistic lifestyle photography, cinematic yet natural",
  "aspect_ratio": "3:4",
  "identity_preservation": {
    "use_reference_image": true,
    "strict_identity_lock": true,
    "alter_face": false,
    "alter_proportions": false,
    "notes": "Strict adherence to the facial reference photo. Preserve exact facial features, proportions, skin texture, and natural expression."
  },
  "environment": {
    "location": "modern premium supermarket",
    "layout": "wide aisle with fully stocked shelves on both sides",
    "details": [
      "realistic product packaging",
      "clean organized shelves",
      "premium market atmosphere"
    ]
  },
  "subject": {
    "gender": "female",
    "body_type": "fit, natural physique",
    "pose": {
      "action": "walking naturally between shelves",
      "hands": {
        "left": "casually holding a shopping basket",
        "right": "reaching toward a product on the shelf"
      }
    },
    "expression": "relaxed, confident, candid",
    "wardrobe": {
      "top": "clean white t-shirt",
      "bottom": "fitted blue jeans",
      "footwear": "minimal white sneakers"
    }
  },
  "lighting": {
    "type": "soft overhead supermarket lighting",
    "effects": [
      "realistic reflections on product packaging",
      "true-to-life color rendering",
      "natural skin tones"
    ]
  },
  "camera": {
    "shot_type": "full-body",
    "distance": "slight distance",
    "angle": "eye-level",
    "depth_of_field": "shallow depth of field with foreground sharp and background shelves slightly blurred",
    "quality": "photographic realism"
  },
  "quality": {
    "realism": "maximum realism",
    "details": "high detail in clothing, skin, and environment",
    "style": "cinematic but natural, no stylization"
  },
  "constraints": [
    "No stylization",
    "No distortion",
    "No beauty filters",
    "No artificial poses",
    "No text, logos, or watermarks",
    "No exaggerated lighting"
  ],
  "output_goal": "Create a hyper-realistic, candid full-body photo of a woman shopping in a modern premium supermarket aisle, preserving her exact facial identity and proportions with a natural, cinematic photographic look."
}
```

## Vogue Editorial Fashion Shoot in NYC

> Fotogerçekçi, sinematik moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Shot on Hasselblad medium format camera, 85mm lens, f/2.8 aperture, ultra-realistic full body side profile shot of a stunning young woman in her early 20s Eurasian beauty with perfect symmetrical facial features, flawless glowing skin, sharp defined jawline, high cheekbones, large expressive almond-shaped hazel eyes with dramatic long thick eyelashes and perfect winged eyeliner, perfectly shaped arched eyebrows, full glossy nude-pink lips, subtle rosy natural blush, long flowing wavy auburn hair styled cascading over her shoulders, walking confidently across a busy New York City crosswalk, arm in arm with a handsome, impeccably dressed man, looking at each other with loving eyes; the man in his early 30s, Western European features, chiseled face, dark hair neatly styled, wearing a tailored dark grey suit, crisp white shirt, elegant black overcoat, and polished leather shoes; yellow taxi cabs blurred in motion behind them, towering glass skyscrapers and luxury brand storefronts in background, pedestrians in business attire walking in distance, steam rising from subway grate, autumn leaves scattered on pavement. She is wearing a luxurious oversized structured {argument name="coat color" default="camel"} Burberry wool coat with wide lapels, underneath a crisp white high-collar silk blouse with pussy bow detail, paired with tailored high-waisted charcoal gray wide-leg Gucci trousers, classic black patent leather Manolo Blahnik pointed-toe stiletto heels with red soles. Accessories include a large structured black Hermes Birkin bag in one hand, oversized black Chanel cat-eye sunglasses with gold CC logo on temples, elegant wide-brimmed black felt fedora hat tilted slightly, delicate gold Cartier love bracelet, diamond stud earrings, thin gold watch peeking from sleeve. Side angle full body shot taken from street level, dynamic walking pose with coat flowing slightly from movement, one heel lifted mid-step, confident powerful posture, Anna Wintour protégé vibes; golden hour morning light casting long shadows, cinematic color grading with slight teal and orange tones, shallow depth of field with sharp focus on subjects and soft bokeh on background traffic, photorealistic 8K resolution, highly detailed fabric textures showing cashmere weave and leather grain, editorial Vogue magazine fashion photography style, busy metropolitan atmosphere, high-end luxury fashion campaign aesthetic.. A stylish handwritten signature Willy is elegantly and small letters placed at the Bottom Right corner.
```

## Neo-Noir Cinematic Street Photography in Subway

> Sinematik, minimal şehir ve sokak sahnesi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "model": "Nano Banana Pro",
  "scene": "Underground metro platform at night with a train rushing past",
  "subject": {
    "type": "Young woman",
    "pose": "Standing near the platform edge, body facing forward, head turned slightly toward the camera",
    "expression": "Thoughtful, distant, quietly alert",
    "gaze": "Looking sideways toward the camera, unfixed, introspective",
    "emotion": "Isolation, reflection, restrained tension"
  },
  "appearance": {
    "hair": {
      "color": "Dark brown to black",
      "style": "Loose, straight, natural fall"
    },
    "skin": "Natural complexion with soft shadows",
    "makeup": "Minimal, realistic, understated"
  },
  "attire": {
    "outerwear": "Oversized dark jacket",
    "style_note": "Functional, muted, urban anonymity"
  },
  "environment": {
    "location": "City subway platform",
    "background_elements": [
      "Blurred metro train in motion",
      "Neon signage",
      "Platform lights",
      "Wet reflective floor surface",
      "Metal railings and tiled platform edge"
    ],
    "atmosphere": "Cold, nocturnal, transient"
  },
  "lighting": {
    "primary": "Artificial fluorescent platform lighting",
    "secondary": "Neon signage glow",
    "effect": "Cool-toned highlights with soft facial shadows"
  },
  "camera": {
    "angle": "Eye-level, slightly behind the subject",
    "lens": "35mm cinematic street lens",
    "shutter_effect": "Motion blur on passing train",
    "depth_of_field": "Moderate, subject sharp with moving background blur",
    "framing": "Vertical, cinematic street composition"
  },
  "color_palette": {
    "dominant": ["teal", "cool blue", "deep black"],
    "accents": ["neon pink", "electric yellow"]
  },
  "mood": "Lonely, cinematic, suspended in time",
  "style": {
    "aesthetic": "Neo-noir street photography",
    "realism": "Photorealistic",
    "inspiration": "Urban cinema, night transit, modern solitude",
    "post_processing": "Cool cinematic grading, slight grain, high contrast shadows"
  },
  "details": {
    "motion_contrast": "Still subject against fast-moving train",
    "floor_reflections": "Wet surface reflecting neon lights",
    "sound_implied": "Rushing train, distant city hum"
  },
  "themes": [
    "Urban loneliness",
    "Waiting",
    "Movement vs stillness",
    "Anonymous city life"
  ],
  "quality": "Ultra-detailed, cinematic night street photograph with motion depth"
}
```

## High-Fashion Editorial Portrait with Dust Particles

> Minimal, lüks moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "render_goal": "High-fashion close-up editorial portrait",
  "subject": {
    "pose": "female close-up with relaxed shoulders",
    "expression": "composed elegant smile"
  },
  "wardrobe": "clean couture neckline in soft ivory",
  "environment": {
    "location": "studio with warm lighting",
    "props": "fine translucent dust particles floating gently near face"
  }
}
```

## Dreamy Double Exposure Portrait with Sunset Light

> Sinematik, retro portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A cinematic, dreamy portrait of a young woman in a black fitted dress standing at a rustic outdoor flower stand, holding a bouquet of {argument name="flower color" default="soft orange and pink"} roses. Her long dark hair is blowing gently in the wind, warm golden sunset light illuminating her face and hair. There is a subtle double-exposure / motion blur effect showing a ghosted second profile of her face behind her, creating an ethereal, surreal feeling. The background is softly blurred with greenery and wooden textures, shallow depth of field, soft bokeh, film grain, vintage cinematic color grading, warm tones, 85mm lens look, f/1.8, ultra-detailed, high realism, soft natural light, editorial fashion photography style.
```

## Ethereal Fantasy Portrait with Swans and Golden Hour Light

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Ethereal fantasy portrait of a young woman lying on grass by a dark pond, delicate porcelain skin with subtle natural glow, long flowing platinum blonde hair spread out dramatically on ground like halo, eyes gently closed in serene peace, long lashes, full soft pink lips, wearing elaborate off-white ivory lace ballgown with deep V-neck, ruffled layers, puffed sleeves, intricate floral lace details, full voluminous skirt fanning out around her, white elbow-length satin gloves, surrounded by {argument name="number of swans" default="5-6"} elegant white swans floating gracefully in shallow water, one swan close to her head, others forming a natural circle, lush green reeds and grass, dappled soft golden hour sunlight filtering through trees creating magical highlights and rim light on hair dress and swan feathers, shallow depth of field, strong dreamy cinematic bokeh on water and background, photorealistic high fashion editorial with pre-raphaelite romantic vibe, high detail lace transparency hair strands swan feathers skin pores and natural imperfections, ultra detailed, 8k resolution
```

## Shakira-Inspired Winter Fashion Dance Prompt

> Sinematik moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_generation_request": {
    "aspect_ratio": "3:4",
    "style": "Cinematic Fashion Photography",
    "quality": "8K / Ultra-High Detail",
    "subject": {
      "identity": "Young adult woman, {argument name="subject inspiration" default="Shakira-inspired likeness"}",
      "pose": {
        "description": "Dynamic balletic stance, spontaneous and joyful",
        "position": "Balancing on one leg, other leg bent and lifted high, body slightly tilted",
        "arms": "One arm raised catching snowflakes with open palm, other arm following the flow of movement"
      },
      "expression": {
        "mood": "Genuinely happy and lively",
        "features": "Wide natural smile, slightly parted lips, eyes sparkling with emotion, cheeks flushed from cold"
      },
      "physical_details": {
        "skin": "Realistic texture, fine pores, subtle asymmetry, soft highlights, no plastic smoothing",
        "hair": "Long dark hair flowing from beanie, damp strands clinging to cheeks/forehead from melting snow"
      }
    },
    "apparel": {
      "theme": "Monochrome creamy-white winter look",
      "layers": [
        {
          "item": "Oversized puffer jacket",
          "details": "Thick creamy-white, fluffy texture, visible stitching, realistic down volume and compression folds"
        },
        {
          "item": "Cropped hoodie",
          "details": "Creamy-white soft cotton, gentle wrinkles, worn underneath jacket"
        },
        {
          "item": "High-waisted leggings",
          "details": "Matte stretch fabric, creamy-white, subtle tension at knees and hips"
        }
      ],
      "accessories": [
        {
          "item": "Knit beanie",
          "details": "Extra-fluffy, visible yarn texture, creamy-white"
        },
        {
          "item": "Mittens",
          "details": "Long creamy-white fluffy fibers, catching falling snowflakes"
        }
      ],
      "footwear": {
        "style": "Moon-boot inspired lace-up winter boots",
        "details": "White fur-lined, realistic rubber soles, snow buildup around the edges"
      }
    },
    "environment": {
      "setting": "Nighttime exterior of a modern luxury building",
      "architecture": "Sharp geometric wood with triangular patterns",
      "props": "Black luxury SUV parked nearby, partially covered in frost and snow",
      "ground": "Thick uneven snow blanket with visible footprints and compression points",
      "weather": "Heavy dense snowfall, large snowflakes frozen in mid-motion with slight blur"
    },
    "lighting_and_atmosphere": {
      "primary_lighting": "Cold blue-white ambient winter light",
      "secondary_lighting": "Warm orange glow from building interior/windows",
      "visual_effects": [
        "Cinematic color separation",
        "Soft bokeh highlights in background",
        "Shallow depth of field",
        "Reflections softened by frost"
      ]
    },
    "technical_specs":"
```

## Industrial Shipping Container Streetwear Portrait Prompt

> Sinematik, minimal moda çekimi üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Use the same face from the reference image without changing facial features 

{
  "image_description": "A high-angle, low-perspective full-body portrait of a young western woman with blonde hair sitting on the edge of a red industrial shipping container.",
  "subject": {
    "person": "Young western woman, fit build, serious expression, looking away from the camera toward the horizon.",
    "hair_style": "long blonde",
    "clothing": {
      "jacket": "Light grey quilted puffer bomber jacket with a diamond pattern.",
      "undershirt": "Plain crisp white crew-neck t-shirt.",
      "pants": "Classic medium-wash blue denim jeans, straight fit.",
      "footwear": "Clean, bright white leather low-top sneakers."
    },
    "pose": "Sitting relaxed on the edge of a metal container, legs dangling, leaning slightly back on his right hand."
  },
  "setting": {
    "location": "Industrial shipping yard or port.",
    "background_elements": [
      "Stacked corrugated red metal shipping containers.",
      "A vertical red container behind the subject creates a strong leading line.",
      "Yellow stencil lettering visible on the container beneath the subject."
    ],
    "atmosphere": "Urban, gritty yet clean, modern streetwear aesthetic."
  },
  "composition_and_lighting": {
    "camera_angle": "Low angle looking up, creating a sense of scale and height.",
    "lighting": "Natural, diffused daylight; soft shadows; overcast sky providing even illumination.",
    "color_palette": [
      "Primary: Bold industrial red",
      "Secondary: Denim blue, light grey, and crisp white",
      "Background: Muted grey/white sky"
    ],
    "lens_effects": "Deep depth of field with sharp focus on the subject and the immediate container texture."
  },
  "technical_tags": "Street photography, architectural lines, hyper-realistic, 8k resolution, cinematic lighting, industrial fashion shoot."
}
```

## Minimalist Scandinavian Editorial Portrait Series

> Minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "Objective": "Create a minimalist fashion studio portrait series with a calm, Scandinavian editorial mood",
  "PersonaDetails": {
    "Subject": {
      "Type": "Young woman",
      "Hair": "Short, softly waved dark-brown hair",
      "Accessories": "Thin round eyeglasses",
      "Expression": "Calm, introspective",
      "Skin": "Natural skin texture with minimal retouching"
    }
  },
  "Wardrobe": {
    "Top": "Chunky camel-colored knit turtleneck sweater",
    "Bottom": "Beige trousers",
    "Style": "Timeless autumn fashion"
  },
  "SceneDescription": {
    "Environment": "Minimalist studio",
    "Background": "Neutral off-white backdrop",
    "OverallFeel": "Clean, airy, understated"
  },
  "PortraitSeries": {
    "SeriesType": "Four-image set",
    "Poses": [
      {
        "Description": "Seated pose with hands gently clasped under the chin",
        "Mood": "Quiet, reflective"
      },
      {
        "Description": "Front-facing portrait with eyes lowered",
        "Mood": "Soft, contemplative"
      },
      {
        "Description": "Three-quarter side profile with arms crossed",
        "Mood": "Poised, thoughtful"
      },
      {
        "Description": "Close-up portrait with sweater sleeve raised near the face",
        "Mood": "Intimate, tactile"
      }
    ]
  },
  "Composition": {
    "Framing": "Varied framing from close-up to mid-length",
    "NegativeSpace": "Generous, balanced negative space",
    "DepthOfField": "Shallow depth of field for gentle separation"
  },
  "LightingAndColor": {
    "Lighting": "Soft, diffused studio lighting",
    "Highlights": "Subtle, natural highlights",
    "ColorPalette": "Muted warm neutrals (camel, beige, off-white)"
  },
  "ArtDirection": {
    "Style": "Scandinavian editorial photography",
    "Aesthetic": "Minimalist, timeless, understated luxury",
    "TextureEmphasis": "Knit fabric and natural skin detail"
  },
  "PhotographyStyle": {
    "Genre": "Professional fashion studio photography",
    "RealismLevel": "High realism with restrained processing",
    "Finish": "Clean, modern, magazine-ready"
  },
  "Mood": {
    "Tone": "Calm, introspective, serene",
    "SeasonalFeel": "Autumn warmth and quiet elegance"
  },
  "NegativePrompt": [
    "busy background",
    "harsh lighting",
    "bold colors",
    "heavy makeup",
    "over-retouching",
    "glossy fashion look",
    "street photography"
  ],
  "ResponseFormat": {
    "Type": "Portrait series",
    "ImageCount": 4,
    "Orientation": "Portrait",
    "AspectRatio": "2:3"
  }
}
```

## Rear-Side Bikini Portrait in Tropical Overcast

> Fotogerçekçi portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
"subject": {
"description": "Young woman with a fit, curvaceous physique and tanned skin tone.",
"hair": "Long, dark chocolate brown hair, parted in the middle, falling in loose, natural waves down the back and over the left shoulder.",
"face": "Defined jawline, high cheekbones, full lips, neutral-to-soft expression, looking directly at the viewer over the left shoulder. Natural makeup look.",
"outfit": {
"garment": "Navy blue two-piece bikini.",
"top": "Spaghetti strap bikini top, structured fit, navy blue color.",
"bottom": "High-cut, cheeky bikini bottom in navy blue with a small white cross logo centered on the upper back.",
"accessories": "Pearl drop earrings with silver hardware, dark beaded bracelet on the right wrist."
},
"anatomy_constraints": {
"body_type": "Fit, hourglass figure with natural curves.",
"bust_volume": "Natural, gravity-affected volume, visible projection in profile/semi-profile.",
"skin_texture": "Realistic skin texture with natural imperfections, moles, and shading; no plastic smoothing."
}
},
"pose": {
"type": "Standing rear-side view (approx. 7 o'clock angle).",
"details": "Subject is standing with back angled towards the camera, turning head completely over the left shoulder to make direct eye contact. Body weight settled on the left leg, creating a subtle hip tilt. Right arm is relaxed straight down by the side; left arm is partially obscured by the torso. Posture is upright but relaxed.",
"orientation": "Back-to-camera, face turned to viewer."
},
"environment": {
"setting": "Outdoor tropical garden or beach edge.",
"ground": "White/beige sand with scattered dry leaves and debris.",
"background_elements": "Lush green tropical vegetation, palm fronds, ferns, and trees with hanging Spanish moss. A light brown wicker/rattan chair is visible in the background on the right side.",
"sky": "Overcast, bright white sky visible through the tree canopy."
},
"camera": {
"shot_type": "Medium shot (from mid-thigh/knees up).",
"perspective": "Eye-level, slightly low angle emphasizing stature.",
"focal_length": "50mm to 85mm equivalent (portrait lens).",
"depth_of_field": "Shallow depth of field; subject is sharp, background is softly blurred (bokeh) but distinguishable."
},
"lighting": {
"type": "Natural overcast daylight.",
"quality": "Soft, diffuse, even illumination. No harsh shadows.",
"direction": "Global diffuse light, minimal directional contrast.",
"shadows": "Soft ambient occlusion under the hair and around garment edges."
},
"mood_and_expression": {
"mood": "Relaxed, alluring, natural.",
"expression": "Calm confidence, direct gaze, slightly parted lips."
},
"style_and_realism": {
"style": "High-fidelity photorealism, candid portraiture.",
"rendering": "Unprocessed raw photo aesthetic, accurate texture rendering (fabric, skin, sand, foliage)."
},
"colors_and_tone": {
"palette": "Navy blue (swimwear), lush greens (foliage), warm tan (skin), sandy beige (ground)"}
```

## Ultra-Photorealistic Studio Portrait with Specific Attire

> Fotogerçekçi, minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "metadata": {
    "version": "2.0",
    "aspect_ratio": "3:4",
    "style": "ultra-photorealistic"
  },
  "subject": {
    "identity": {
      "base_model_reference": "{argument name="base model reference" default="Ana de Armas"}",
      "ethnicity": "East Asian",
      "age_group": "young adult",
      "skin": {
        "tone": "light",
        "texture": "natural skin pores, fine details"
      }
    },
    "features": {
      "hair": {
        "color": "dark brown/black",
        "style": "long, wavy, parted in the middle",
        "texture": "voluminous, soft shine"
      },
      "eyes": {
        "color": "brown",
        "eyewear": "black square-frame glasses",
        "gaze": "direct to camera"
      },
      "makeup": {
        "style": "natural/minimalist",
        "details": [
          "defined eyes",
          "pink lip gloss"
        ]
      }
    },
    "posture": {
      "pose": "standing, facing forward",
      "head_angle": "straight",
      "arm_placement": {
        "right": "hand resting on shirt collar",
        "left": "relaxed by side"
      },
      "expression": "neutral, confident, poised"
    }
  },
  "attire": {
    "upper_body": {
      "item": "long-sleeve button-up crop top",
      "color": "white",
      "fabric_detail": "crisp cotton"
    },
    "lower_body": {
      "item": "mini-skirt with front slit",
      "color": "tan",
      "accessories": {
        "belt": "dark brown leather",
        "buckle": "silver"
      }
    },
    "legwear": {
      "type": "thigh-high stockings",
      "opacity": "sheer",
      "color": "black"
    }
  },
  "environment": {
    "setting": "studio",
    "background": {
      "wall_color": "light beige",
      "wall_texture": "smooth plaster",
      "elements": "minimalist/none"
    },
    "lighting": {
      "type": "soft studio lighting",
      "direction": "upper right",
      "shadows": "soft drop shadow on rear wall"
    }
  },
  "camera_settings": {
    "composition": {
      "shot_type": "three-quarter portrait",
      "angle": "eye-level"
    },
    "optics": {
      "lens": "85mm prime",
      "aperture": "f/2.8",
      "focus": "sharp focus on subject",
      "depth_of_field": "shallow bokeh background"
    }
  }
}
```

## Surreal Aerial View of Giant Coffee Cup on Palm Jumeirah

> Fantastik sahne üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
An aerial photograph captures a surreal scene where a giant white foam cup, branded with the '{argument name="brand name" default="SC Social Connects"}' logo from image_8.png, is placed on the central trunk of the Palm Jumeirah in Dubai. A hand holds a glass and metal coffee pot, pouring steaming coffee into the oversized cup. The Palm's fronds, marina, and Dubai's skyline are bathed in warm, golden sunset light, with long shadows and reflections on the water.
```

## Ultra-Photorealistic Studio Portrait with Fashion Details

> Fotogerçekçi, minimal moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "metadata": {
    "version": "2.0",
    "aspect_ratio": "3:4",
    "style": "ultra-photorealistic"
  },
  "subject": {
    "identity": {
      "base_model_reference": "Ana de Armas",
      "ethnicity": "East Asian",
      "age_group": "young adult",
      "skin": {
        "tone": "light",
        "texture": "natural skin pores, fine details"
      }
    },
    "features": {
      "hair": {
        "color": "dark brown/black",
        "style": "long, wavy, parted in the middle",
        "texture": "voluminous, soft shine"
      },
      "eyes": {
        "color": "brown",
        "eyewear": "black square-frame glasses",
        "gaze": "direct to camera"
      },
      "makeup": {
        "style": "natural/minimalist",
        "details": [
          "defined eyes",
          "pink lip gloss"
        ]
      }
    },
    "posture": {
      "pose": "standing, facing forward",
      "head_angle": "straight",
      "arm_placement": {
        "right": "hand resting on shirt collar",
        "left": "relaxed by side"
      },
      "expression": "neutral, confident, poised"
    }
  },
  "attire": {
    "upper_body": {
      "item": "long-sleeve button-up crop top",
      "color": "white",
      "fabric_detail": "crisp cotton"
    },
    "lower_body": {
      "item": "mini-skirt with front slit",
      "color": "tan",
      "accessories": {
        "belt": "dark brown leather",
        "buckle": "silver"
      }
    },
    "legwear": {
      "type": "thigh-high stockings",
      "opacity": "sheer",
      "color": "black"
    }
  },
  "environment": {
    "setting": "studio",
    "background": {
      "wall_color": "light beige",
      "wall_texture": "smooth plaster",
      "elements": "minimalist/none"
    },
    "lighting": {
      "type": "soft studio lighting",
      "direction": "upper right",
      "shadows": "soft drop shadow on rear wall"
    }
  },
  "camera_settings": {
    "composition": {
      "shot_type": "three-quarter portrait",
      "angle": "eye-level"
    },
    "optics": {
      "lens": "85mm prime",
      "aperture": "f/2.8",
      "focus": "sharp focus on subject",
      "depth_of-field": "shallow bokeh background"
    }
  }
}
```

## Monochromatic Orange High-Fashion Editorial Prompt

> Fotogerçekçi, minimal moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "project_meta": {
    "title": "Monochromatic Orange High-Fashion Editorial",
    "style": "Ultra-photorealistic, 8K, luxury magazine aesthetic",
    "mood": "Bold, glamorous, confident, seductive"
  },
  "environment": {
    "setting": "Minimalist professional studio",
    "background": "Solid seamless vibrant {argument name="color" default="orange"} backdrop and floor",
    "props": "None (clean surface)",
    "lighting": "Soft frontal key light, warm calibration, controlled shadows"
  },
  "subject": {
    "likeness": "{argument name="celebrity likeness" default="Sydney Sweeney"}-inspired (not identical)",
    "demographics": "Female, mid-20s, slim toned physique",
    "features": {
      "skin": "Natural white, glossy bronzed highlights, realistic texture",
      "hair": "Long light blonde, voluminous, side-parted",
      "face": "Soft oval, full lips, bright expressive eyes",
      "makeup": "High-glam, sculpted contour, smoky eyes, glossy nude lips"
    }
  },
  "wardrobe": {
    "dress": "Strapless mini dress, dense soft orange feather texture",
    "shoes": "Matching orange pointed-toe stilettos",
    "jewelry": "Gold hoop earrings, thin chain, stacked bangles, rings"
  },
  "technical": {
    "gear": "Full-frame DSLR, 85mm prime lens",
    "settings": "Aperture f/4, ISO 100, Shutter 1/125s",
    "focus": "Tack-sharp on subject, subtle background separation"
  },
  "composition": {
    "angles": "Eye-level to subtle low-angle",
    "framing": ["Full-body", "Three-quarter", "Tight portrait"],
    "poses": [
      "Kneeling with legs folded",
      "Seated with one knee raised",
      "Standing with hip pop",
      "Leaning back supported by hands",
      "Looking over shoulder"
    ]
  },
  "consistency_rules": {
    "fixed_elements": ["Character identity", "Feather dress", "Orange background"],
    "variable_elements": ["Pose", "Camera angle", "Framing"]
  }
}
```

## Cinematic Fitness Editorial Flex Pose Prompt

> Sinematik, minimal fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_type":
 "athletic flex pose editorial photography",
  "visual_style": 
"high-end fitness editorial, cinematic, premium",
  "composition": {
    "framing":
 "full body, powerful stance emphasizing muscle definition",
    "camera_angle": 
"slightly low angle to enhance strength and dominance",
    "perspective": 
"cinematic perspective with strong body presence"
  },
  "subject": {
    "description": 
"athletic feminine body performing a controlled flex pose",
    "pose": 
"strong flex pose with engaged core, defined arms and legs, balanced posture",
    "body_language":
 "confident, controlled, disciplined strength",
    "expression": 
"calm, focused, effortless power"
  },
  "facial_details": {
    "emotion": "self-control, confidence",
    "micro_details": "relaxed jaw, steady eyes, natural intensity"
  },
  "wardrobe": {
    "clothing": "minimal athletic wear highlighting muscle lines",
    "textures": "matte, stretch performance fabric",
    "color_tones": "neutral, muted, dark or earthy tones"
  },
  "environment": {
    "location": "minimal indoor studio or clean gym space",
    "background": "plain, distraction-free, editorial backdrop",
    "atmosphere": "focused, intense, professional"
  },
  "lighting": {
    "type": "cinematic studio lighting",
    "quality": "high contrast with soft falloff",
    "direction": "side and rim lighting to sculpt muscles"
  },
  "color_palette": {
    "primary": ["charcoal", "warm beige", "muted skin tones"],
    "mood": "powerful, disciplined, modern"
  },
  "camera_details": {
    "lens": "35mm–50mm cinematic look",
    "focus": "sharp focus on body definition",
    "realism": "ultra-realistic, editorial quality"
  },
  "overall_mood": "quiet power, control, strength without aggression",
  "intended_use": "viral flex pose post on X (Twitter), fitness branding, editorial content"
}
```

## Product as Architecture Miniature Urban Scene

> Fotogerçekçi, sinematik mimari görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A dreamlike miniature urban scene where an oversized [{argument name="brand product" default="BRAND PRODUCT"}] is reimagined as a charming café, blending product design with architecture in a playful yet premium way.

The product forms the upper structure of the building, while the ground level transforms into a cozy café storefront, glowing with warm, inviting light.

Transparent glass windows reveal a detailed miniature interior with tiny tables, stools, and subtle décor, emphasizing craftsmanship and scale.

The surrounding street is thoughtfully styled with delicate street lamps, small urban details, and clean pavement, creating a welcoming neighborhood atmosphere.

Soft, cinematic lighting enhances the whimsical mood, with gentle highlights and natural shadows.
Ultra-detailed, hyperrealistic miniature rendering, premium advertising aesthetic, surreal yet believable scale, refined art direction, high resolution.
```

## Vogue Style Red Puffer Jacket Portrait Prompt

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A cinematic fashion portrait of a young woman with a short wavy bob haircut and wispy bangs, wearing round orange-tinted sunglasses, pearl drop earrings, a black turtleneck and a bold red puffer jacket, soft glossy lips, natural makeup, wind gently moving her hair, photographed from a low angle, shallow depth of field, ultra realistic, 85mm lens, f1.8, warm golden hour sunlight, clean blue sky background, editorial fashion photography, high detail skin texture, soft shadows, cinematic color grading, Vogue style, ultra sharp focus, professional studio quality
```

## Cinematic London Underground Commuter Portrait Prompt

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "render_goal": "Create a photorealistic, cinematic candid portrait in an urban transit setting",
  "scene": {
    "location": "London underground subway platform",
    "time": "early Wednesday morning, March",
    "atmosphere": "calm commuter flow, quiet urban rhythm"
  },
  "subject": {
    "gender": "female",
    "age_range": "early to mid 20s",
    "appearance": {
      "expression": "soft, thoughtful, introspective",
      "gaze": "looking slightly to the side",
      "makeup": "well-defined, polished makeup with a bold yet elegant finish"
    },
    "clothing": {
      "style": "light, modern spring outfit",
      "details": "fitted or minimal layers, confident and stylish, no heavy outerwear"
    },
    "pose": "sitting alone on a subway bench, relaxed posture, natural body language"
  },
  "camera": {
    "framing": "medium close-up focusing on face and upper body",
    "focus": "razor-sharp subject focus",
    "depth_of_field": "very shallow with strong background blur",
    "motion_effects": "subtle motion blur on moving commuters"
  },
  "lighting": {
    "type": "soft natural morning light mixed with subway ambient lighting",
    "mood": "balanced, gentle highlights with controlled shadows"
  },
  "background": {
    "elements": [
      "commuters standing and walking",
      "blurred platform details",
      "distant train lights"
    ],
    "style": "smooth bokeh, minimal distractions"
  },
  "aesthetic": {
    "style": "photorealistic, cinematic realism",
    "vibe": "minimal, introspective, unstaged",
    "color_tone": "clean, neutral tones with subtle contrast"
  },
  "quality": {
    "detail_level": "high",
    "texture": "natural skin texture, realistic fabric detail",
    "output": "ultra-realistic, clean finish"
  }
}
```

## Cristiano Ronaldo Cinematic Portrait Prompt

> Sinematik, minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A high-fashion cinematic portrait of a man with a groomed beard and pompadour hairstyle, sitting on a black metal barstool. He is wearing a black turtleneck, brown corduroy trousers with rolled cuffs, and polished black leather Chelsea boots. The background is a minimalist studio with a white floor and a large tan-colored backdrop. Dramatic golden hour sunlight streams in, creating a distinct "chiaroscuro" rectangular window-pane light pattern on the wall behind him. 8k resolution, shot on {argument name="lens type" default="35mm"} lens, warm color palette, elegant and moody atmosphere.
```

## Monochrome Editorial Portrait: Man and Horse

> Sinematik, minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "model": "Nano Banana Pro",
  "scene": "Open field landscape under an overcast sky, minimal natural surroundings",
  "subject": {
    "type": "Young man",
    "pose": "Seated on a wooden chair, legs relaxed apart, holding a horse lead calmly",
    "expression": "Detached, introspective, controlled",
    "gaze": "Looking downward, partially obscured by sunglasses",
    "emotion": "Quiet dominance, solitude, inner gravity"
  },
  "appearance": {
    "hair": {
      "color": "Dark",
      "style": "Short, slightly tousled curls"
    },
    "facial_features": {
      "beard": "Light stubble",
      "accessories": ["Dark sunglasses"]
    },
    "skin": "Natural texture, matte finish"
  },
  "attire": {
    "outerwear": "Oversized dark padded jacket",
    "innerwear": "Dark hoodie",
    "pants": "Relaxed-fit dark trousers",
    "footwear": "Black leather boots",
    "style_note": "Minimalist, masculine, utilitarian fashion"
  },
  "secondary_subject": {
    "type": "Black horse",
    "position": "Standing beside the man, head lowered slightly",
    "interaction": "Held calmly by a loose lead",
    "symbolism": "Strength, instinct, controlled power"
  },
  "environment": {
    "location": "Open grassy field",
    "background": [
      "Rolling hills",
      "Soft distant landscape",
      "No urban elements"
    ],
    "atmosphere": "Quiet, isolated, contemplative"
  },
  "lighting": {
    "type": "Natural diffused daylight",
    "conditions": "Overcast sky",
    "effect": "Soft shadows, low contrast, even tonal range"
  },
  "camera": {
    "angle": "Eye-level to slightly low-angle",
    "lens": "50mm cinematic portrait lens",
    "depth_of_field": "Moderate, subject and horse in focus, background gently blurred",
    "framing": "Vertical, full-body portrait with symbolic spacing"
  },
  "color_palette": {
    "mode": "Black and white",
    "tones": ["deep blacks", "soft grays", "muted highlights"]
  },
  "mood": "Stoic, restrained, powerful",
  "style": {
    "aesthetic": "Fine-art editorial portrait",
    "realism": "Photorealistic",
    "inspiration": "Minimalism, masculinity, symbolism",
    "post_processing": "High-quality monochrome grading, subtle film grain, soft contrast"
  },
  "details": {
    "chair": "Simple wooden chair, understated",
    "lead_tension": "Loose, intentional calm",
    "motion": "Stillness dominates the frame"
  },
  "themes": [
    "Controlled power",
    "Man and instinct",
    "Silence as authority",
    "Strength without display"
  ],
  "quality": "Ultra-detailed, cinematic black-and-white portrait with editorial depth"
}
```

## Cinematic Night Street Portrait of Indian Man

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A hyper-realistic, cinematic photograph of a very handsome fair-skinned indian man walking with a slightly side-angled pose (3/4 profile) through an urban night street, captured mid-motion. He wears a light blue striped overshirt with sleeves rolled up, a white tank top underneath, loose grey trousers, and white sneakers. His left hand is outside the pocket, naturally swinging forward, and the watch on his wrist is clearly and prominently visible, reflecting neon highlights. The background shows dynamic motion blur trails in orange, amber, and teal, conveying speed and cinematic energy. Lighting is dramatic and directional, focused slightly from the top front-left, casting realistic shadows and subtle reflections on the wet pavement. The watch and his face should both be in sharp focus while the background sofity

blurs. --chaos 10--ar 9:16
```

## Luxury Office Portrait Prompt (Image-to-Image)

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Use the uploaded photo as a reference for the face of the full-body figure placed in the foreground and for the large portrait displayed in the background. The woman is sitting confidently at a table in a luxurious private office, creating a sophisticated atmosphere like a movie scene. The attire is a simple, elegant black one-piece dress. Soft sunlight streams in, finishing the scene in a calm, high-end fashion editorial style.
```

## Cozy Knitwear and Lace Contrast Prompt

> Kadın figürlü görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{ "casting_log": { "subject_archetype": "Sweet, cozy, but undeniably sexy.", "apparel_strategy": "Layering lingerie under cozy knitwear creates a powerful 'at home' contrast that is highly suggestive." }, "execution_params": { "aspect_ratio": "4:3", "focus_point": "Eyes and exposed shoulder/lingerie strap" }, "google_prompt": "A candid photograph of a sweet-faced East Asian woman lounging on a plush sofa, curled up under a blanket. She is wearing a **delicate black lace bralette** under a chunky, open cream-colored knit cardigan. The cardigan sits off one shoulder, revealing the lingerie strap and her sharp collarbone. She is holding a book but looking up at the camera with a gentle, relaxed smile. The pose is cozy but revealing. Soft, natural indoor light. The focus is soft and intimate, emphasizing the textures of the knit and lace. It feels like a lazy Sunday morning snapshot." }
```

## Vintage Editorial Collage from Reference Image

> Retro kolaj üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Transform this image [Upload Your Image] into a 64K DSLR shot resolution of A moody, vintage-inspired fashion editorial presented as a vertical collage of multiple frames, blending black-and-white and warm, desaturated color photography. The subject is a young man (same face as the uploaded image) in confident, with voluminous, hair, captured in expressive, fluid poses that emphasize movement, attitude, For male:

and emotional intensity. 
The primary frame features a dramatic black-and-white portrait of the man (same face as the uploaded image) leaning forward with his hand lifting his hair, his body angled dynamically toward the camera. he wears a fitted black outfit with, sculpting hid silhouette. His gaze is intense and direct, conveying strength, mystery, and raw confidence. Soft motion blur and film grain add a classic, analog feel.
Secondary frames include intimate close-ups of his face—one with strands of hair partially covering his eyes, highlighting natural texture, skin detail, and sensuality.  
Other frames place his in an urban city street environment, shot during daytime with warm, nostalgic color grading. he walks confidently through a busy street lined with tall buildings, blurred pedestrians, traffic cones, and distant vehicles. In one image, he pauses mid-stride, one hand raised to his hair, wearing a black suit that flows with movement. The city background is softly out of focus, emphasizing his presence amid urban chaos. The overall color palette is earthy and cinematic—warm browns, sepia highlights, muted blacks, and soft creams—contrasted with deep shadows. Grain, slight softness, and shallow depth of field give the images a timeless, editorial film aesthetic. The mood is cool, confidential, and asthetic, evoking themes of independence, city life,
femininity, and effortless power. The collage feels like a high-fashion magazine spread inspired by 1970s–1990s street photography and classic fashion editorials.
Style & Camera Tags: Cinematic fashion photography, editorial collage, analog film look, vintage color grading, black and white portrait, urban street fashion, shallow depth of field, natural light, film grain, motion blur, high-end magazine aesthetic, emotional storytelling, 64K realism. Octane render & Unreal Engine
```

## Monochrome Hypebeast Editorial with Airborne Action

> Sinematik, minimal fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "subject_gender_placeholder": "[CHOOSE: woman]",
  "aesthetic_lodestar": "cinematic luxury hypebeast editorial, strictly monochrome, shadowless stasis, deep rich blacks, single-frame photograph",
  "composition": {
    "frame": "minimalist controlled studio, clinical stark clarity, extremely dynamic camera angles capturing the action from aggressive low or high perspectives. No grid layouts, solitary subject focus.",
    "background": "pure, seamless, blown-out white infinite void, completely free of floor or wall shadows",
    "focus": "razor-sharp deep focus across the entire subject in motion"
  },
  "subject_action": {
    "pose": "impossible, gravity-defying airborne contortions and explosive mid-air leaps, frozen at the absolute peak of movement with extreme bodily tension",
    "energy": "maximum athletic tension meets high-fashion structure, controlled chaos suspended in time, creating sculptural, almost unbelievable silhouettes against the void"
  },
  "wardrobe_styling": {
    "vibe": "creative street fashion x avant-garde tailoring, non-provocative, clean and impactful silhouettes with varied layering",
    "garment_variations": [
      "Open cardigan sweaters layered over premium t-shirts",
      "Oversized knitwear and structured lounger sweaters",
      "Technical bomber jackets or varsity jackets",
      "Japanese minimalist silhouettes (unstructured, flowing, layered)",
      "Premium denim jackets and jeans styles",
      "Japanese Americana wear and styles",
      "Moncler puffer jackets",
      "Statement structured outerwear (as previously defined)"
    ],
    "brands_reference": ["Supreme", "Fear of God", "Maison Margiela", "Martine Rose", "UMBRO", "Aimé Leon Dore", "RHUDE", "Maison Kitsuné", "NikeLab", "Moncler", "Issey Miyake"],
    "accessories": {
      "general": "scarves, neck bandanas, paisley bandanas hanging from pockets (used sparingly when sensible)",
      "womens_specific": "Avant-Garde style bags, Saint Laurent structured totes or crossbodies, designer baseball caps, trucker caps, premium wool beanies (applied only if subject is woman)",
 "details": "only apply head gear objects on the subject's head, nowhere else"
    },
    "key_details": "focus on singular statement outfits without excessive bulk, oversized cuts contrasting with sharp tailoring, prominent branding, varied fabric weights rendered through pure texture without shadow"
  },
  "footwear_focus": {
    "models": ["Nike SB Dunk", "Off-White™ x Nike deconstructed models", "Converse Chuck 70 premium high-top", "Vans Vault Slip-On", “Adidas Samba”, “New Balance 327”, “ASICS Onitsuka Tiger Sneakers”],
    "details": "the only object on the subject's feet, highly visible and pristine, forming the anchor point of the dynamic motion"
  },
  "visual_color_treatment": {
    "base_spectrum": "pure, uncompromising black and white with ultra-deep, rich black tones",
    "blend_mode": "cohesive fusion of extreme textural"
  }
}
```

## Dreamy Golden Hour Park Portrait Prompt

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
masterpiece, best quality, ultra realistic portrait of an extremely beautiful 21-year-old woman, delicate symmetrical facial features, large expressive hazel eyes with long lashes, soft natural rosy flush on cheeks, full glossy lips in subtle nude-pink, slight dreamy pout and gentle head tilt looking slightly off-camera, long voluminous wavy chestnut-brown hair cascading naturally over shoulders with soft flyaways catching light, flawless smooth skin with subtle pores and micro-textures, wearing tight white cropped cotton t-shirt with deep plunging sweetheart neckline, thin fabric slightly stretched over chest, large oversized vibrant red satin bow attached at center as focal accent, high-waisted matte black seamless leggings hugging legs, sitting relaxed on weathered wooden park bench with legs casually apart and one hand resting on thigh, urban park background with slender white birch trees, green foliage and dappled sunlight, golden hour late afternoon warm sunlight filtering through leaves creating soft rim light and gentle highlights on hair and skin, cinematic color grading with subtle teal-orange tones, shallow depth of field, dreamy bokeh, photorealistic, hyperdetailed 8k, shot on Sony A1 with 85mm f/1.2 lens, natural outdoor lighting, film grain,
```

## Hyper-Realistic Steam Figure of a Person

> Fotogerçekçi, sinematik fotoğraf üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Ultra-realistic cinematic photograph of a {argument name="kettle type" default="kettle_type"} kettle placed on a {argument name="bench style" default="bench_style"} bench inside a {argument name="environment type" default="environment_type"}. Lighting is {lighting_style}, highlighting fine metal textures, reflections, and condensation droplets. The kettle is boiling intensely, releasing thick steam from the spout.
The steam forms a full-body figure of {PERSON_NAME}, based on the uploaded reference image. The figure is immediately recognisable, with accurate facial structure, body proportions, and posture. The full body is visible from head to toe.
The steam figure is wearing a {shirt_colour} oversized shirt, {pants_type}, {shoe_type}, and a {accessory_type}. Clothing folds, seams, and silhouettes are clearly defined using varying steam density. Jewellery and accessories catch light with brighter highlights inside the steam.
The steam body stands in a {pose}, with a {facial_expression} expression. Steam density increases around the face, hands, clothing edges, and accessories to ensure instant recognition. The figure dominates the frame while remaining fully made of realistic volumetric steam.
Photorealistic steam physics, cinematic depth of field, high-impact realism. Surreal concept grounded in physical believability.
No text, no logos, no illustration style, no cartoon look.
Aspect ratio: {aspect_ratio}
Style: hyper-realistic, cinematic, premium aesthetic.
```

## Street Style Portrait with Identity Lock and Specific Pose

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Create an ultra-realistic photo of the uploaded person in a low squatting pose on an outdoor asphalt surface. The person is wearing an oversized white t-shirt, sheer black tights, and pointed beige high heels. One hand is holding a clear plastic cup with iced coffee and a straw, while the other hand holds a black smartphone. Dark nail polish and a silver ring on the fingers are clearly visible. The hairstyle, hair length, and hair color must remain exactly the same, with soft waves and a defined front curl. The face, identity, and all facial features must stay completely unchanged. The person is wearing black oval sunglasses and small earrings. Natural daylight, realistic shadows, street-style aesthetic, sharp focus, high detail, cinematic yet casual mood, no changes to clothing, accessories, pose, or proportions.
```

## Photoreal Playful Couple Car Selfie Triptych

> Fotogerçekçi selfie fotoğrafı üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "generation_request": {
    "meta_data": {
      "tool": "NanoBanana Pro",
      "task_type": "photoreal_playful_couple_car_selfie_triptych",
      "version": "v1.0_CAR_SELFIE_3FRAME_PLAYFUL_EN",
      "priority": "highest"
    },
    "references": {
      "reference_image_1": {
        "source": "UPLOAD_REFERENCE_IMAGE (OPTIONAL)",
        "purpose": "POSE_SEQUENCE_MOOD_REFERENCE",
        "strict_lock": false,
        "preserve_pose_sequence": true,
        "preserve_framing": true,
        "preserve_lighting_mood": true
      }
    },
    "output_settings": {
      "aspect_ratio": "9:16",
      "orientation": "portrait",
      "resolution_target": "ultra_high_res",
      "render_style": "ultra_photoreal_candid_lifestyle",
      "sharpness": "crisp_but_natural",
      "film_grain": "subtle_analog",
      "color_grade": "natural_daylight_soft",
      "dynamic_range": "high",
      "skin_tone": "natural_true_to_life"
    },
    "camera": {
      "camera_style": "handheld smartphone selfie look (high quality)",
      "lens": "24mm_equivalent",
      "aperture": "f/2.0",
      "shutter_speed": "1/500",
      "iso": 320,
      "white_balance": "daylight",
      "focus_mode": "continuous_af",
      "focus_priority": "front_subject_eyes"
    },
    "global_scene": {
      "setting": "car interior, front seats, window view with open road and sky",
      "time_of_day": "late_afternoon_to_dusk",
      "lighting": "soft natural daylight entering from windows, gentle facial shadows, no harsh flash",
      "mood": "playful, intimate, spontaneous, road-trip energy"
    },
    "subjects": {
      "group": {
        "count": 2,
        "description": "modern couple, youthful and playful (do not match any real person's identity)",
        "wardrobe": {
          "male": "casual light t-shirt, minimal logos, relaxed fit",
          "female": "casual hoodie or sweater, relaxed fit"
        },
        "accessories": "glasses optional, seatbelts visible",
        "hands_and_nails": "natural nails only, realistic hand anatomy"
      }
    },
    "strip_composition": {
      "layout": "vertical_triptych_3_frames_single_image",
      "dividers": "thin horizontal separators between frames, clean edges, no text",
      "continuity": "same couple, same car, same lighting across all frames"
    },
    "poses_sequence": {
      "frame_1_top": "playful exaggerated expression: both open mouths laughing or mock-biting, female hand gently on male cheek; high energy",
      "frame_2_middle": "affectionate kiss on cheek, faces close, relaxed smiles",
      "frame_3_bottom": "soft cuddle pose, cheeks touching, subtle smiles looking at camera"
    },
    "composition": {
      "framing": "tight close-up selfie in each frame, faces fill most of the frame",
      "depth_of_field": "moderate DOF, faces sharp, background softly blurred",
      "motion": "freeze candid movement cleanly, no motion blur",
      "no_extra_people": true
    },
    "style_co
```

## Candid Urban Portrait (Paparazzi Feel)

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "meta": {
    "aspect_ratio": "9:16",
    "quality": "ultra_photorealistic",
    "resolution": "8k",
    "camera": "DSLR with slight paparazzi feel",
    "lens": "35mm",
    "style": "raw social media realism, natural skin texture, subtle grain, zero plastic look"
  },
  "scene": {
    "location": "underground parking garage rooftop exit",
    "time": "sunset transitioning to blue hour",
    "environment": [
      "concrete walls with yellow-black hazard stripes",
      "open rooftop edge revealing city skyline",
      "warm sunset glow mixing with cool city lights",
      "slight wind moving loose elements"
    ],
    "atmosphere": "urban, spontaneous, caught-in-the-moment energy"
  },
  "lighting": {
    "type": "mixed natural + city ambient",
    "key_light": "low warm sunset light from side",
    "fill_light": "cool reflected city light",
    "effect": "soft highlights on curves, realistic shadow falloff, cinematic but accidental"
  },
  "camera_perspective": {
    "pov": "third-person candid",
    "angle": "slightly low, off-center",
    "framing": "mid-thigh to head",
    "motion": "minor handheld imperfection, not symmetrical"
  },
  "subject": {
    "gender": "female",
    "vibe": "young adult, confident but unposed",
    "ethnicity": "mixed Asian-European",
    "body": {
      "type": "slim-curvy",
      "waist": "tight and defined",
      "hips": "round and naturally full",
      "chest": "full but natural",
      "legs": "toned thighs with subtle tension from stance"
    },
    "hair": {
      "color": "deep chestnut brown",
      "style": "loose high ponytail",
      "behavior": "wind catching loose strands mid-motion"
    },
    "face": {
      "expression": "half-smile, half-challenge",
      "eyes": "glancing back at camera mid-step",
      "makeup": "minimal glow, glossy lips, light liner",
      "skin": "real texture, slight warmth from sunset"
    },
    "outfit": {
      "top": {
        "type": "ribbed sleeveless fitted top",
        "color": "{argument name="top color" default="soft off-white"}",
        "fit": "tight, no bra, fabric under slight stretch"
      },
      "bottom": {
        "type": "high-waisted stretch pants",
        "color": "{argument name="pants color" default="charcoal grey"}",
        "fit": "hugging hips and thighs, natural fabric tension"
      }
    },
    "action": {
      "movement": "walking forward then turning upper body back",
      "micro_details": [
        "one hand adjusting waistband",
        "hip mid-shift creating natural curve",
        "ponytail swinging with motion"
      ]
    }
  },
  "realism_rules": {
    "avoid": [
      "perfect symmetry",
      "over-smoothed skin",
      "posed influencer look"
    ],
    "priority": "looks like a real moment someone snapped too late on purpose"
  }
}
```

## Street Style Squatting Pose with Iced Coffee

> Fotogerçekçi, sinematik şehir ve sokak sahnesi üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Create an ultra-realistic photo of the uploaded person in a low squatting pose on an outdoor asphalt surface. The person is wearing an oversized white t-shirt, sheer black tights, and pointed beige high heels. One hand is holding a clear plastic cup with iced coffee and a straw, while the other hand holds a black smartphone. Dark nail polish and a silver ring on the fingers are clearly visible. The hairstyle, hair length, and hair color must remain exactly the same, with soft waves and a defined front curl. The face, identity, and all facial features must stay completely unchanged. The person is wearing black oval sunglasses and small earrings. Natural daylight, realistic shadows, street-style aesthetic, sharp focus, high detail, cinematic yet casual mood, no changes to clothing, accessories, pose, or proportions.
```

## Ultra Photorealistic Shower Portrait with Water Droplets

> Fotogerçekçi, minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_type": "Ultra Photorealistic Portrait",
  "subject": {
    "demographics": "Young woman",
    "perspective": "Side profile view (facing left)",
    "appearance": {
      "skin": {
        "texture": "Hyper-realistic, wet skin texture with visible pores, natural flushed redness on cheeks",
        "details": "Multiple clear water droplets clinging to the face, white soapy foam/suds along the jawline, neck, and collarbone",
        "wetness": "A single distinct water droplet dripping from the chin"
      },
      "hair": {
        "color": "blonde/brown undertone",
        "style": "big afro",
        "texture": "voluminous, defined curls"
      },
      "face": {
        "eyes": "Closed, relaxed eyelids",
        "brows": "Natural, unshaped",
        "lips": "Soft, natural pink, slightly parted",
        "expression": "Serene, calm, spa-like relaxation"
      }
    }
  },
  "pose": {
    "head_position": "Turned 90 degrees to the left showing full profile",
    "body": "Shoulders bare (suggesting nudity or strapless top), neck elongated",
    "action": "Standing or sitting still while bathing/washing face"
  },
  "styling": {
    "makeup": "No makeup / fresh face aesthetic",
    "elements": "White soap suds/foam running down the neck and chest",
    "vibe": "Clean beauty, skincare campaign, raw and organic"
  },
  "environment": {
    "setting": "Minimalist studio or bathroom setting",
    "background": "Solid neutral beige / tan color",
    "details": "Clean, uncluttered, focus entirely on the subject"
  },
  "lighting": {
    "type": "Soft diffused studio lighting",
    "quality": "Even illumination, soft highlights on the wet skin and water droplets",
    "shadows": "Gentle modeling shadows under the jaw and ear",
    "direction": "Side lighting accentuating the profile"
  },
  "camera_settings": {
    "shot_type": "Close-up portrait / Headshot",
    "lens": "85mm or 105mm Macro lens",
    "aperture": "f/2.8 to f/4.0 (keeping the face sharp while softening the hair slightly)",
    "focus": "Sharp focus on the eyelashes and water droplets on the cheek",
    "shutter_speed": "1/200s (to freeze the dripping water)"
  },
  "technical_details": {
    "ar": "9:16",
    "resolution": "8k",
    "quality_tags": [
      "Ultra-detailed",
      "Macro photography",
      "Subsurface scattering",
      "Wet skin shader",
      "Ray tracing",
      "Unreal Engine 5 render style",
      "Raw photo quality"
    ],
    "mood": "Intimate, cleansing, peaceful, sensory"
  }
}
```

## Golden Hour Lifestyle Portrait with Hanging Doll

> Portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
"scene": "A cozy indoor setting during golden hour, featuring a young woman holding up a small hanging doll figure.",
"subject": {
"character": "Young woman",
"face": {
"structure": "Oval shape with defined cheekbones and jawline",
"skin": "Light to medium tone, smooth, illuminated by warm sun",
"eyes": {
"shape": "Almond",
"color": "Dark brown",
"expression": "Gazing gently at the object in hand"
},
"mouth": {
"lips": "Natural pink, closed in a soft, subtle smile"
},
"makeup": "Natural look, groomed eyebrows, light mascara, subtle lip tint"
},
"hair": {
"color": "{argument name="hair color" default="Dark brown / Soft black"}",
"length": "Shoulder-length bob",
"texture": "Straight and smooth",
"style": "Loose with wispy bangs covering the forehead",
"shine": "High shine reflecting the sunlight"
},
"accessories": {
"necklace": "Thin silver chain with a small delicate pendant"
}
},
"object_held": {
"type": "Hanging doll ornament",
"details": "{argument name="doll details" default="Small figure with blonde hair, yellow braid, blue shirt, grey shorts, surprised expression, held by a yellow string"}"
},
"pose": {
"overall": "Standing casually, engaging with a handheld object",
"position": {
"base": "Standing",
"orientation": "Body angled slightly to the right, facing towards the camera"
},
"torso": {
"direction": "Slightly turned",
"posture": "Upright and relaxed"
},
"arms": {
"right": "Elbow bent, hand raised to shoulder height holding the doll",
"left": "Bent with hand resting confidently on the hip"
},
"head": {
"turn": "Turned slightly to the right looking at the doll",
"expression": "Amused and serene"
}
},
"outfit": {
"top": {
"type": "Sweater",
"color": "{argument name="sweater color" default="Beige / Camel"}",
"pattern": "Black polka dots",
"style": "Crew neck, long sleeves, ribbed cuffs, relaxed fit"
},
"bottom": {
"type": "Jeans",
"color": "Dark grey / Faded black",
"style": "High-waisted, denim, fitted at the waist"
}
},
"body": {
"type": "Slim / Average build",
"skin": "Light/Tan"
},
"environment": {
"location": "Bedroom or home study",
"furniture": {
"shelves": "White shelving unit in the background filled with decorative items",
"desk": "White desk or vanity visible on the left"
},
"decor": {
"items": "Plush toys (squishmallows), glass jars, candles, framed art",
"palette": "Pastel pinks and whites"
},
"background": {
"wall": "White walls casting soft shadows"
}
},
"lighting": {
"type": "Natural Sunlight (Golden Hour)",
"quality": {
"intensity": "Strong warm glow",
"direction": "Coming from the left (likely a window)"
},
"on_subject": {
"skin": "Warm highlights on the face and right hand",
"hair": "Glossy sheen on the dark hair",
"shadows": "Soft shadows cast to the right side of the image"
}
},
"photography": {
"angle": "Eye level",
"framing": "Medium shot (waist up)",
"focus": "Sharp focus on the subject and the doll, slightly softer background",
"style": "Lifestyle, warm aesthetic, influencer style"
},
"color_palette": {
"subject": {
"hair": "Dark Brown",
"top": "Beige and Black",
"jeans": "Charcoal"
}
}
```

## Macro Wet Skin Beauty Portrait Prompt

> Fotogerçekçi, minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_type": "Ultra Photorealistic Portrait",
  "subject": {
    "demographics": "Young woman",
    "perspective": "Side profile view (facing left)",
    "appearance": {
      "skin": {
        "texture": "Hyper-realistic, wet skin texture with visible pores, natural flushed redness on cheeks",
        "details": "Multiple clear water droplets clinging to the face, white soapy foam/suds along the jawline, neck, and collarbone",
        "wetness": "A single distinct water droplet dripping from the chin"
      },
      "hair": {
        "color": "Silver / Platinum Blonde",
        "style": "Slicked back, completely wet, strands defined by water",
        "texture": "Fine, straight"
      },
      "face": {
        "eyes": "Closed, relaxed eyelids",
        "brows": "Natural, unshaped",
        "lips": "Soft, natural pink, slightly parted",
        "expression": "Serene, calm, spa-like relaxation"
      }
    }
  },
  "pose": {
    "head_position": "Turned 90 degrees to the left showing full profile",
    "body": "Shoulders bare (suggesting nudity or strapless top), neck elongated",
    "action": "Standing or sitting still while bathing/washing face"
  },
  "styling": {
    "makeup": "No makeup / fresh face aesthetic",
    "elements": "White soap suds/foam running down the neck and chest",
    "vibe": "Clean beauty, skincare campaign, raw and organic"
  },
  "environment": {
    "setting": "Minimalist studio or bathroom setting",
    "background": "Solid neutral beige / tan color",
    "details": "Clean, uncluttered, focus entirely on the subject"
  },
  "lighting": {
    "type": "Soft diffused studio lighting",
    "quality": "Even illumination, soft highlights on the wet skin and water droplets",
    "shadows": "Gentle modeling shadows under the jaw and ear",
    "direction": "Side lighting accentuating the profile"
  },
  "camera_settings": {
    "shot_type": "Close-up portrait / Headshot",
    "lens": "85mm or 105mm Macro lens",
    "aperture": "f/2.8 to f/4.0 (keeping the face sharp while softening the hair slightly)",
    "focus": "Sharp focus on the eyelashes and water droplets on the cheek",
    "shutter_speed": "1/200s (to freeze the dripping water)"
  },
  "technical_details": {
    "resolution": "8k",
    "quality_tags": [
      "Ultra-detailed",
      "Macro photography",
      "Subsurface scattering",
      "Wet skin shader",
      "Ray tracing",
      "Unreal Engine 5 render style",
      "Raw photo quality"
    ],
    "mood": "Intimate, cleansing, peaceful, sensory"
  }
}
```

## Professional Studio Photoshoot Prompt (Sydney Sweeney Inspired)

> Fotogerçekçi, sinematik kadın figürlü görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_description": {
    "title": "Professional Studio Photoshoot",
    "subjects": [
      {
        "name": "{argument name="main model" default="Sydney Sweeney inspired character"}",
        "pose": "Standing, confident posture",
        "hair": "Long blonde wavy hair, center-parted",
        "outfit": {
          "type": "Evening Dress",
          "color": "Vibrant Red",
          "style": "Strapless, bodycon fit, sweetheart neckline"
        },
        "details": "High-end makeup, elegant necklace"
      },
      {
        "name": "Companion model",
        "pose": "Sitting on a studio stool, leaning slightly forward",
        "hair": "Long blonde hair, styled in soft curls",
        "outfit": {
          "type": "Sleeveless Dress",
          "color": "Deep Forest Green / Black (as requested)",
          "style": "Tight fit, elegant straps, cocktail length"
        },
        "details": "Delicate gold necklace, looking directly at the camera"
      }
    ],
    "environment": {
      "location": "Professional Photography Studio",
      "background_elements": [
        "Studio crew members",
        "Professional video cameras on dollies",
        "Large softbox lights",
        "Backstage equipment and stands"
      ],
      "lighting": "Cinematic lighting, warm highlights, soft shadows, dramatic atmosphere"
    },
    "technical_specs": {
      "camera_angle": "Eye level",
      "focus": "Sharp focus on subjects, blurred background (bokeh effect)",
      "color_palette": "Rich tones, high contrast, professional color grading",
      "quality": "Ultra-realistic, 8k resolution, highly detailed textures"
    }
  }
}
```

## Four-Panel Trading Workspace Lifestyle Collage at Sunset

> Kolaj üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "scene": "Modern high-rise trading workspace at sunset",
  "setting": {
    "location": "High-rise apartment or office",
    "time_of_day": "Golden hour / sunset",
    "environment": "Floor-to-ceiling windows with city skyline view"
  },
  "subject": {
    "type": "person",
    "gender_presentation": "female",
    "appearance": {
      "hair": "long blonde hair",
      "outfit": "cream and light-yellow striped fitted dress",
      "pose_variations": [
        "standing at desk looking at monitors",
        "seated in office chair facing camera",
        "leaning forward typing on keyboard",
        "turned slightly toward camera with relaxed expression"
      ],
      "expression": "confident, focused, calm"
    }
  },
  "objects": {
    "desk_items": [
      "multiple widescreen monitors",
      "laptop",
      "keyboard",
      "mouse",
      "white notepad",
      "blue water bottle",
      "{argument name="desk plushie" default="small pink penguin plush"}"
    ],
    "screens_content": [
      "financial trading charts",
      "candlestick graphs",
      "market indicators",
      "technical analysis dashboards"
    ]
  },
  "composition": {
    "layout": "four-panel collage",
    "camera_angles": [
      "medium shot",
      "side profile",
      "seated frontal view",
      "close-up working angle"
    ],
    "lighting": "natural warm sunset light with soft indoor lighting"
  },
  "mood": [
    "professional",
    "high-performance",
    "modern",
    "aspirational"
  ],
  "themes": [
    "financial intelligence",
    "trading culture",
    "focus and discipline",
    "tech-driven workflow",
    "urban success"
  ],
  "use_cases": [
    "marketing visuals",
    "fintech branding",
    "AI trading platform promotion",
    "social media content",
    "lifestyle-tech crossover"
  ]
}
```

## Editorial Street Photography Candid Capture

> Fotogerçekçi, sinematik şehir ve sokak sahnesi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Natural street portrait inspired by Scott Schuman, woman walking toward camera without awareness, editorial realism, shallow depth of field, cinematic candid capture
Lens: 85mm f/1.8
LUT: Portra Natural Skin
Harmony: skin-tone dominant palette
sRef: Paris street fashion candid
Tokens: invisible photographer, authenticity.
Hidden Tokens: ultra-realistic, cinematic depth, editorial street photography, authentic fashion moment, professional color grading, subtle film grain, natural skin texture, timeless wardrobe, observational realism, zolo meta-realism optimized.
Ratio: 3:4.
```

## Caution Tape Fashion Photography Prompt

> Fotogerçekçi moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_type": "Ultra-Realistic Fashion Photography",
  "subject": {
    "demographics": "Young adult woman, approx 20-24 years old",
    "appearance": {
      "hair": "Long, dark brunette hair, loose waves, center part, falling over shoulders",
      "skin": "Fair to light complexion, smooth texture",
      "face": "Soft features, neutral to slight smile, direct eye contact",
      "body_type": "Curvy, fit physique"
    }
  },
  "fashion": {
    "outfit_theme": "Caution Tape / Industrial Print Set",
    "garments": {
      "top": "Strapless {argument name="outfit color" default="yellow"} tube top / bandeau featuring a 'PELIGRO' (Danger) caution tape print pattern with black stripes and red text",
      "bottom": "Matching yellow mini skirt with repeating caution tape 'PELIGRO' print",
      "material": "Stretch fabric, form-fitting"
    },
    "footwear": "High-heeled clear platform sandals (Lucite heels) with transparent straps"
  },
  "pose": {
    "stance": "Full-body standing shot, facing directly forward",
    "posture": "Upright, legs straight, arms relaxed at sides",
    "expression": "Calm, confident, soft gaze"
  },
  "environment": {
    "location": "Modern, bright bedroom",
    "background_elements": [
      "Large bed with white duvet and plush pillows",
      "Beige tufted headboard",
      "Floor-to-ceiling beige curtains in the background",
      "Soft beige area rug on wooden floor"
    ],
    "lighting": "Soft, diffused natural daylight coming from the side window, creating gentle shadows"
  },
  "technical_details": {
    "style": "Photorealistic, 8k, RAW photo",
    "camera_settings": {
      "shot_type": "Full shot",
      "focus": "Sharp focus on subject, slight bokeh (blur) on background bedroom furniture",
      "color_grading": "Natural, neutral tones with the yellow of the outfit popping as the accent color"
    }
  }
}
```

## Four-Image Summer Lifestyle Editorial Collage Prompt (Duplicate)

> Kolaj üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "scene": {
    "location": "casual upscale restaurant booth",
    "environment": "light wood table and bench seating, white walls, round window detail",
    "lighting": "soft natural daylight, evenly diffused",
    "time_of_day": "daytime",
    "ambience": "relaxed, bright, European summer dining vibe"
  },
  "subject": {
    "description": "young woman seated at a restaurant table",
    "hair": "long blonde hair, straight with a natural center part",
    "makeup": "natural, fresh makeup with soft blush and neutral lips",
    "expressions": [
      "looking off to the side with subtle smile",
      "calm gaze while sipping wine",
      "downward thoughtful expression",
      "warm, candid smile while touching hair"
    ],
    "pose_style": "effortless, candid, lifestyle-focused"
  },
  "wardrobe_and_accessories": {
    "outfit": "strapless {argument name="top color" default="yellow-and-white"} striped top with lace trim",
    "jewelry": [
      "small gold hoop earrings",
      "delicate gold necklace"
    ],
    "nails": "short white manicure"
  },
  "props": {
    "drink": "glass of {argument name="drink type" default="white wine"}",
    "table_items": [
      "menu",
      "folded white napkin with red stripe",
      "water glasses"
    ]
  },
  "composition": {
    "layout": "four-image collage",
    "framing": [
      "side-profile seated portrait",
      "front-facing half-body shot",
      "downward gaze lifestyle shot",
      "smiling candid portrait"
    ],
    "camera_angle": "eye level",
    "focus": "sharp subject with clean, uncluttered background",
    "aesthetic": "summer lifestyle editorial, Instagram-ready"
  },
  "camera": {
    "lens": "35mm",
    "aperture": "f/2.8",
    "iso": 200,
    "shutter_speed": "1/125",
    "white_balance": "daylight"
  },
  "style_keywords": [
    "summer dining",
    "natural light",
    "casual elegance",
    "lifestyle photography",
    "editorial candid"
  ]
}
```

## Cinematic Futuristic Studio Portrait Template

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "render_goal": "Cinematic futuristic studio portrait with strong visual focus on the subject",
  "subject": {
    "gender": "{argument name="gender" default="male"}",
    "reference_match": "same facial structure, body type, and proportions as the provided reference",
    "pose": "confident, composed stance with relaxed authority",
    "expression": "calm, self-assured, intense yet controlled"
  },
  "environment": {
    "location": "modern futuristic studio",
    "design": "minimal, clean architecture with subtle geometric elements",
    "background": "dark neutral tones, uncluttered, abstract futuristic textures"
  },
  "lighting": {
    "style": "minimal cinematic lighting",
    "key_light": "soft but directional, sculpting facial features",
    "fill_light": "very subtle or absent",
    "rim_light": "thin edge light to separate subject from background",
    "mood": "dramatic, premium, high-fashion sci-fi aesthetic"
  },
  "camera": {
    "framing": "mid-shot to three-quarter portrait",
    "angle": "eye-level or slightly low for power",
    "lens": "85mm cinematic portrait lens",
    "depth_of_field": "shallow, strong background blur"
  },
  "styling": {
    "outfit": "{argument name="outfit" default="modern futuristic fashion, tailored silhouette, matte or tech-inspired fabric"}",
    "colors": "monochrome or muted metallic accents",
    "accessories": "minimal, sleek, futuristic"
  },
  "visual_quality": {
    "focus": "razor-sharp focus on the subject",
    "texture": "ultra-realistic skin and fabric details",
    "resolution": "8k, ultra-detailed",
    "color_grading": "cool cinematic tones with subtle contrast"
  },
  "overall_vibe": "high-end editorial, futuristic confidence, cinematic realism"
}
```

## 3D Render of Edible Letters Candy

> Fotogerçekçi, sinematik 3B sahne üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A smooth, ultra-realistic 3D render of the word {argument name="your word" default="[YOUR WORD]"} shaped like a delicious candy — style adapts based on word — surrounded by a minimal candy world — high-Kelvin lighting — cinematic ray tracing — soft shadows — glossy details — hyper-real textures — square format
```

## Four-Panel Collage of Trader in High-Rise Office

> Kolaj üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "scene": "Modern high-rise trading workspace at sunset",
  "setting": {
    "location": "High-rise apartment or office",
    "time_of_day": "Golden hour / sunset",
    "environment": "Floor-to-ceiling windows with city skyline view"
  },
  "subject": {
    "type": "person",
    "gender_presentation": "female",
    "appearance": {
      "hair": "long blonde hair",
      "outfit": "cream and light-yellow striped fitted dress",
      "pose_variations": [
        "standing at desk looking at monitors",
        "seated in office chair facing camera",
        "leaning forward typing on keyboard",
        "turned slightly toward camera with relaxed expression"
      ],
      "expression": "confident, focused, calm"
    }
  },
  "objects": {
    "desk_items": [
      "multiple widescreen monitors",
      "laptop",
      "keyboard",
      "mouse",
      "white notepad",
      "blue water bottle",
      "small pink penguin plush"
    ],
    "screens_content": [
      "financial trading charts",
      "candlestick graphs",
      "market indicators",
      "technical analysis dashboards"
    ]
  },
  "composition": {
    "layout": "four-panel collage",
    "camera_angles": [
      "medium shot",
      "side profile",
      "seated frontal view",
      "close-up working angle"
    ],
    "lighting": "natural warm sunset light with soft indoor lighting"
  },
  "mood": [
    "professional",
    "high-performance",
    "modern",
    "aspirational"
  ],
  "themes": [
    "financial intelligence",
    "trading culture",
    "focus and discipline",
    "tech-driven workflow",
    "urban success"
  ],
  "use_cases": [
    "marketing visuals",
    "fintech branding",
    "AI trading platform promotion",
    "social media content",
    "lifestyle-tech crossover"
  ]
}
```

## Lifestyle Café Photography Portrait

> Lüks portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "type": "image",
  "style": "lifestyle café photography, casual and aesthetic",
  "scene": {
    "setting": "modern café interior",
    "environment": {
      "furniture": "wooden tables and chairs",
      "floor": "polished concrete",
      "background": "people seated and working casually",
      "lighting": "warm indoor ambient light"
    }
  },
  "subject": {
    "count": 1,
    "position": "center frame, seated at table",
    "pose": "relaxed, one leg bent on chair, holding drink",
    "expression": "calm, confident, direct gaze",
    "appearance": {
      "hair": {
        "color": "brown blonde",
        "style": "long, loose, center-parted"
      },
      "features": {
        "eyes": "hazel brown",
        "skin_details": "natural freckles"
      }
    },
    "clothing": {
      "outfit": "{argument name="outfit color" default="beige"} activewear set",
      "footwear": "light-colored sneakers with white socks",
      "accessories": [
        "gold necklace",
        "bracelet",
        "ring"
      ]
    }
  },
  "activity": {
    "action": "drinking a brown beverage",
    "drink": "brown iced drink in glass with straw"
  },
  "objects_on_table": [
    "designer handbag",
    "sunglasses",
    "small plate with green residue"
  ],
  "composition": {
    "orientation": "portrait",
    "framing": "medium-full body shot",
    "focus": "subject with café context"
  },
  "color_palette": {
    "dominant_colors": ["beige", "tan", "wood brown"],
    "accent_colors": ["green", "black", "gold"]
  },
  "overall_tone": "relaxed, stylish, everyday luxury"
}
```

## Four-Panel Trading Workspace Lifestyle Collage Prompt

> Kolaj üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "scene": "Modern high-rise trading workspace at sunset",
  "setting": {
    "location": "High-rise apartment or office",
    "time_of_day": "Golden hour / sunset",
    "environment": "Floor-to-ceiling windows with city skyline view"
  },
  "subject": {
    "type": "person",
    "gender_presentation": "female",
    "appearance": {
      "hair": "long blonde hair",
      "outfit": "cream and light-yellow striped fitted dress",
      "pose_variations": [
        "standing at desk looking at monitors",
        "seated in office chair facing camera",
        "leaning forward typing on keyboard",
        "turned slightly toward camera with relaxed expression"
      ],
      "expression": "confident, focused, calm"
    }
  },
  "objects": {
    "desk_items": [
      "multiple widescreen monitors",
      "laptop",
      "keyboard",
      "mouse",
      "white notepad",
      "blue water bottle",
      "small pink penguin plush"
    ],
    "screens_content": [
      "financial trading charts",
      "candlestick graphs",
      "market indicators",
      "technical analysis dashboards"
    ]
  },
  "composition": {
    "layout": "four-panel collage",
    "camera_angles": [
      "medium shot",
      "side profile",
      "seated frontal view",
      "close-up working angle"
    ],
    "lighting": "natural warm sunset light with soft indoor lighting"
  },
  "mood": [
    "professional",
    "high-performance",
    "modern",
    "aspirational"
  ],
  "themes": [
    "financial intelligence",
    "trading culture",
    "focus and discipline",
    "tech-driven workflow",
    "urban success"
  ],
  "use_cases": [
    "marketing visuals",
    "fintech branding",
    "AI trading platform promotion",
    "social media content",
    "lifestyle-tech crossover"
  ]
}
```

## 3x3 Grid Female Pose Collage Highlighting Dynamic Fashion and Light Effects

> Moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
3x3 grid female pose collage, Nano Banana prompt highlighting dynamic fashion and light and shadow effects
```

## Premium Beverage Package Design Prompt

> Lüks yemek görseli üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Premium beverage package design
```

## Photorealistic Intimate Portrait of a Woman Drinking a Cocktail

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Close-up intimate portrait of a young woman, 20-23 years old, delicate ethereal beauty with pale porcelain skin and subtle natural freckles, striking light blue eyes with intense direct gaze at camera, full pouty lips sipping from a large cocktail glass with orange-yellow drink, fresh lemon slice and ice, long platinum blonde hair in two neat french braids falling over shoulders, soft romantic expression with slight smile, wearing off-shoulder cream/beige lace camisole top with delicate bow details and thin straps, cozy dimly lit restaurant interior background with warm ambient lighting from hanging lamps, wooden tables, menu/book open on table in foreground, shelves of wine bottles behind bar, framed pictures on walls, blurred people in background, golden tungsten glow mixed with soft candle-like lights creating gentle rim light on hair and face, shallow depth of field, strong cinematic bokeh, photorealistic fashion/glamour photography, high detail skin texture with pores and natural imperfections, realistic glass reflections and liquid texture, shot on high-end mirrorless camera, 85mm lens at f/1.8, ultra detailed, 8k resolution
```

## Extreme Close-Up Winter Portrait with Snow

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

## Cinematic Golden-Hour City View Portrait

> Sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A cinematic golden-hour photograph of a young woman standing on a wooden viewpoint balcony overlooking a city, leaning casually against the railing. She wears an oversized grey knitted sweater, a long brown skirt, and brown ankle boots, with a small leather crossbody bag. A white folding bicycle rests beside her, and an orange cat sleeps peacefully on the wooden railing next to her. In the background, soft-focus hills with a tall communication tower rise above the city. Warm sunset light, pastel sky with gentle clouds, shallow depth of field, calm and dreamy mood, realistic photography, high detail, natural colors, 35mm lens, soft bokeh.
```

## Conceptual Luxury Fashion Portrait with Shadow Sculpting

> Minimal, lüks moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "render_goal": "Conceptual luxury fashion portrait",
  "subject": {
    "pose": "female standing confidently under strong directional light",
    "expression": "subtle confident smile"
  },
  "wardrobe": "minimal black couture gown with cutout layers formed by {argument name="sculpting element" default="shadows"}",
  "environment": {
    "location": "studio with dramatic lighting",
    "props": "architectural shadows shaping the dress silhouette"
  }
}
```

## Elevator Mirror Selfie (Streetwear Chic)

> Fotogerçekçi moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "subject": {
    "demographics": "Young woman, appearing to be in her early 20s with a slim, toned physique.",
    "skin": {
      "tone": "Fair, porcelain complexion.",
      "texture": "Smooth with natural highlights on the cheekbones and collarbone."
    },
    "hair": {
      "color": "{argument name="hair color" default="Vibrant copper/auburn red"}.",
      "length": "Long, voluminous curls swept over the right shoulder.",
      "texture": "Tousled, natural waves with defined individual strands."
    },
    "face": {
      "expression": "Confident, slightly detached 'model-off-duty' look; lips parted slightly, gaze directed away from the lens.",
      "makeup": "Winged black eyeliner, defined brows, soft blush, and a satin berry-pink lip color."
    },
    "hands": {
      "left_hand": "Holding a smartphone (iPhone Pro model with a grey case) up to take a mirror selfie.",
      "right_hand": "Relaxed at the side, fingers naturally curled.",
      "nails": "Manicured with a soft pink/nude polish."
    }
  },
  "clothing": {
    "top": {
      "item": "Halter-neck satin crop top.",
      "color": "Black.",
      "fabric": "High-sheen silk or satin.",
      "design": "Wrapped/twisted front detail, sleeveless, exposing the midriff."
    },
    "bottoms": {
      "item": "Denim jeans.",
      "color": "{argument name="jeans color" default="Faded black/dark grey"}.",
      "fit": "Low-rise, relaxed fit.",
      "details": "Visible silver button fly, belt loops, and a large faint 'W' logo printed on the right thigh."
    }
  },
  "pose": {
    "type": "Standing mirror selfie.",
    "posture": "Hips shifted to the side (contrapposto), torso slightly angled to accentuate the waistline.",
    "framing": "3/4 shot, from the thighs up."
  },
  "environment": {
    "location": "Elevator interior.",
    "background": {
      "material": "Brushed stainless steel panels.",
      "features": "Horizontal metal handrail behind the subject, vertical panel seams."
    },
    "atmosphere": "Urban, enclosed, reflective metallic surfaces."
  },
  "lighting": {
    "source": "Overhead artificial elevator lighting.",
    "quality": "Diffused top-down light.",
    "highlights": "Specular highlights on the satin top, forehead, and shoulder.",
    "shadows": "Soft shadows under the jawline and hair."
  },
  "styling_and_mood": {
    "aesthetic": "Streetwear chic, 'baddie' aesthetic, night-out casual.",
    "mood": "Cool, confident, effortlessly stylish.",
    "colors": "High contrast; deep blacks and metallics vs. bright red hair and fair skin."
  },
  "camera_and_technical": {
    "camera_type": "Smartphone rear camera simulation (e.g., iPhone 15 Pro Max).",
    "lens": "24mm wide-angle.",
    "aperture": "f/1.8.",
    "focus": "Sharp focus on the subject, slight reflection blur on the metal.",
    "rendering": {
      "style": "Photorealistic, social media snapshot.",
      "resolution": "8K",
      "quality": "High fidelity textures (denim, satin, skin, hair)."
    }
  }
}
```

## Minimalist Personal Branding Mockup

> Minimal, elle çizilmiş ürün maketi (mockup) üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A clean, modern personal branding mockup featuring a cohesive visual identity for a female creator or entrepreneur. The scene includes a minimalist brand kit displayed on a soft neutral background: a framed portrait with elegant typography, a circular logo with a hand-drawn line-art face illustration, and branded merchandise such as a white t-shirt, tote bag, and ceramic mug printed with the same logo. A grid-style social media layout showcases portrait photography, behind-the-scenes content, quotes, and solid color brand tiles in warm {argument name="color palette" default="beige, cream, and muted terracotta"} tones. Google Gemini The overall aesthetic is creative, modern, and minimal, with soft natural lighting, premium lifestyle photography, balanced composition, Scandinavian-inspired design, high-end branding presentation, editorial feel, and consistent typography. Ideal for a personal brand, content creator, or lifestyle entrepreneur identity showcase.
```

## High-Fashion Porcelain Transformation Portrait

> Sinematik, minimal moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "render_goal": "High-fashion transformation portrait",
  "subject": {
    "pose": "female stepping forward as if emerging from stillness",
    "expression": "soft confident smile, calm elegance"
  },
  "wardrobe": "porcelain-inspired couture dress in {argument name="dress color" default="ivory and soft blush"}, sculpted texture breaking into smooth fabric",
  "environment": {
    "location": "minimal studio backdrop",
    "props": "fine porcelain fragments dissolving into fabric motion, subtle dust particles"
  },
  "style_notes": "cinematic realism, no fantasy glow, editorial lighting"
}
```

## Four-Image Summer Lifestyle Editorial Collage Prompt

> Kolaj üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "scene": {
    "location": "casual upscale restaurant booth",
    "environment": "light wood table and bench seating, white walls, round window detail",
    "lighting": "soft natural daylight, evenly diffused",
    "time_of_day": "daytime",
    "ambience": "relaxed, bright, European summer dining vibe"
  },
  "subject": {
    "description": "young woman seated at a restaurant table",
    "hair": "long blonde hair, straight with a natural center part",
    "makeup": "natural, fresh makeup with soft blush and neutral lips",
    "expressions": [
      "looking off to the side with subtle smile",
      "calm gaze while sipping wine",
      "downward thoughtful expression",
      "warm, candid smile while touching hair"
    ],
    "pose_style": "effortless, candid, lifestyle-focused"
  },
  "wardrobe_and_accessories": {
    "outfit": "strapless {argument name="top color" default="yellow-and-white"} striped top with lace trim",
    "jewelry": [
      "small gold hoop earrings",
      "delicate gold necklace"
    ],
    "nails": "short white manicure"
  },
  "props": {
    "drink": "glass of {argument name="drink type" default="white wine"}",
    "table_items": [
      "menu",
      "folded white napkin with red stripe",
      "water glasses"
    ]
  },
  "composition": {
    "layout": "four-image collage",
    "framing": [
      "side-profile seated portrait",
      "front-facing half-body shot",
      "downward gaze lifestyle shot",
      "smiling candid portrait"
    ],
    "camera_angle": "eye level",
    "focus": "sharp subject with clean, uncluttered background",
    "aesthetic": "summer lifestyle editorial, Instagram-ready"
  },
  "camera": {
    "lens": "35mm",
    "aperture": "f/2.8",
    "iso": 200,
    "shutter_speed": "1/125",
    "white_balance": "daylight"
  },
  "style_keywords": [
    "summer dining",
    "natural light",
    "casual elegance",
    "lifestyle photography",
    "editorial candid"
  ]
}
```

## Corporate Chic Portrait in an Executive Office

> Fotogerçekçi portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt": {
    "subject": {
      "description": "Young professional woman with a stylish, corporate chic aesthetic",
      "appearance": {
        "age": "20-25 years old",
        "hair": {
          "color": "Ash blonde with honey highlights",
          "style": "Long, voluminous blowout, deep side part with a sweeping wave over the top",
          "texture": "Soft, thick, and wavy"
        },
        "face": {
          "skin": "Fair complexion, flawless texture, soft natural glow",
          "features": "Soft jawline, dark eyes",
          "makeup": "Natural glam, rose-tinted lips, subtle blush, defined eyebrows",
          "expression": "Calm, confident, slightly approachable half-smile"
        }
      },
      "pose": {
        "posture": "Standing relaxed, leaning back against a vertical surface",
        "hands": "Right hand tucked casually into pant pocket, left hand resting gently on the wooden edge",
        "angle": "Eye-level portrait"
      }
    },
    "attire": {
      "outfit": "Modern business suit",
      "jacket": "Tailored sharp black blazer, fitted silhouette",
      "top": "Crisp white button-down shirt, unbuttoned at the top to mid-chest for a relaxed look, collar popped slightly",
      "bottoms": "Matching black dress trousers",
      "accessories": "Thin, delicate gold chain necklace"
    },
    "environment": {
      "setting": " upscale home library or executive office",
      "background": "Wooden bookshelves filled with hardcover books",
      "details": "Rich wood tones (oak or walnut), orderly rows of books",
      "depth": "Background is slightly out of focus (bokeh) to emphasize the subject"
    },
    "lighting": {
      "type": "Soft, diffused natural light",
      "source": "Window light coming from the front-left",
      "effect": "Even illumination on the face, soft highlights on the hair waves, gentle shadows adding depth to the clothing folds"
    },
    "technical_specs": {
      "style": "Photorealistic portrait",
      "camera_model": "Sony A7R V or similar high-end mirrorless",
      "lens": "85mm f/1.8 portrait lens",
      "resolution": "8k ultra-high definition",
      "aspect_ratio": "9:16",
      "quality_tags": [
        "masterpiece",
        "best quality",
        "ultra-detailed",
        "hyper-realistic",
        "raw photo",
        "cinematic lighting",
        "fine art texture"
      ]
    }
  }
}
```

## Edible Cityscape Diorama (Double Inference)

> 3B sahne üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Anchor: {argument name="country city name" default="[Country/City Name]"}::4
Morphology: Miniature architectural cityscape, skyline constructed entirely from edible ingredients, tiny skyscrapers and houses mimicking {argument name="country city architecture" default="[Country/City]"} architectural styles but formed from food, culinary structural engineering, hyper-detailed diorama::3
Material Physics: {argument name="country city gastronomy" default="[Country/City]"} national gastronomy as construction material, native cuisine textures replacing concrete and glass, masonry made of regional staples, savory and sweet ingredient structural integrity, authentic local food palette::3
Illumination: Soft focus macro lighting, ambient occlusion, mouth-watering highlights::2
Render Stack: Tilt-shift photography, macro lens, f/2.8, 8k, scale model aesthetic, unreal engine 5 render::1
Negative: [Real concrete, real metal, plastic, inedible, humans, cutlery, plates, blurry]:: -1
```

## Hyper-Realistic Cinematic Beach Portrait Prompt (Duplicate)

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "render_goal": "Create a hyper-realistic, cinematic beach portrait with a relaxed luxury aesthetic",
  "subject": {
    "gender": "{argument name="subject gender" default="female"}",
    "appearance_match": "same facial structure, skin tone, hair type, and overall vibe as the reference image",
    "expression": "calm, confident, naturally beautiful, soft relaxed smile",
    "pose": "lying comfortably on a stylish beach chair or woven hammock, body relaxed, elegant posture"
  },
  "outfit": {
    "style": "tastefully designed beachwear",
    "description": "attractive, well-fitted outfit suitable for a beach setting, elegant and stylish, flattering silhouette, premium fabric",
    "colors": "soft summer tones or neutral beach colors"
  },
  "scene": {
    "location": "serene beach with soft sand and subtle ocean hints in the background",
    "environment": "clean, minimal surroundings, no crowd, no distractions"
  },
  "lighting": {
    "type": "natural golden-hour sunlight",
    "quality": "soft, warm, evenly balanced",
    "focus": "light wraps gently around her face and body, enhancing skin texture and details"
  },
  "camera": {
    "shot_type": "medium-to-close portrait",
    "angle": "slightly above eye level",
    "lens": "85mm cinematic lens look",
    "depth_of_field": "very shallow, heavy background blur"
  },
  "composition": {
    "focus": "razor-sharp focus on the girl only",
    "background": "creamy bokeh, softly blurred beach and ocean",
    "aesthetic": "luxury, calm, aspirational"
  },
  "quality": {
    "style": "ultra-realistic, cinematic",
    "resolution": "4K",
    "details": "high skin detail, natural textures, realistic lighting",
    "color_grading": "soft warm tones, clean and premium look"
  },
  "negative_prompt": [
    "extra people",
    "harsh shadows",
    "overexposed highlights",
    "plastic skin",
    "distorted anatomy",
    "low resolution",
    "cartoon style"
  ]
}
```

## Kawaii Japanese Anime-Style POP Typography Sticker

> Minimal illüstrasyon üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Create a kawaii Japanese anime-style POP typography sticker. TEXT (exact, no extra characters): "{argument name="Text" default="そして未来へ"}" (If two lines are needed, keep the same text but insert a line break with \n.) Style: - Thick, rounded bubble letters (kawaii, soft corners, bold strokes). - Pastel gradient fills alternating pink and lavender per character. - Subtle glitter / dot sparkle texture inside the letters. - Glossy highlights on the top-left of each letter (soft white shine). - Outline: very thick pure white outline + a thin outer outline ({argument name="Outer Outline Color" default="pink or purple"}) for a double-stroke sticker look. - Add a few small 4-point sparkle stars around the text and one small heart near the bottom-right (matching pastel colors). - Slight soft drop shadow under the sticker (very subtle). Composition: - Centered, clean margins, dynamic “jumping” letter sizes and playful tilt, but keep every character perfectly readable.
```

## Voluptuous Gym Mirror Selfie in Alo Yoga Gear

> Fotogerçekçi selfie fotoğrafı üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
"subject": {
"description": "Young woman with tan complexion and dark brown, long wavy hair parted in the center. She has a voluptuous, hourglass physique with a prominent bust, narrow defined waist, wide hips, and toned thick thighs. Facial features include full lips, groomed brows, and soft makeup. Small fine-line tattoos are visible on the fingers of her left hand.",
"outfit": {
"top": "White Alo Yoga sports bra with a scoop neckline, thin straps, and the 'alo' logo centered on the band. The fit is tight, emphasizing substantial bust volume and cleavage.",
"bottom": "Black high-waisted Alo Yoga biker shorts with the 'alo' logo on the left thigh. The fit is skin-tight, highlighting the curvature of the hips and thighs.",
"accessories": "Small gold rectangular pendant necklace on a thin chain."
},
"anatomy_constraints": {
"bust_volume": "Clearly above average, full, and heavy with natural gravity influence.",
"proportions": "Exact fidelity to the reference: prominent chest projection, significant bust-to-waist ratio, and curvy hip-to-waist ratio.",
"skin_texture": "Realistic skin texture with natural soft shadows, no artificial smoothing."
}
},
"pose": {
"type": "Standing mirror selfie",
"orientation": "Front-facing body, head slightly tilted.",
"arms": "Right arm hanging naturally at the side. Left arm bent at the elbow, raised to hold a black iPhone in front of the chest, capturing the reflection.",
"hand_details": "Left hand gripping the phone, fingers visible with light manicure and finger tattoos.",
"spine_and_posture": "Upright posture, shoulders slightly back, hips squared to the mirror."
},
"environment": {
"setting": "Upscale gym or pilates studio.",
"background_elements": [
"Light beige wood-paneled walls.",
"Large wall mirrors reflecting the back of the room.",
"Reflected row of black treadmills.",
"Black rubber gym flooring."
],
"foreground_elements": [
"Dumbbell rack with black weights visible on the left side.",
"Wooden pilates reformer machine frame visible on the right side."
]
},
"camera": {
"shot_type": "Medium shot, mirror selfie perspective.",
"angle": "Eye-level relative to the reflection.",
"focal_length": "Standard smartphone wide lens (approx 24-28mm equivalent).",
"focus": "Sharp focus on the subject, slightly softer focus on the reflected background.",
"framing": "Upper thighs to slightly above head, centered subject."
},
"lighting": {
"type": "Soft, diffuse indoor functional lighting.",
"direction": "Overhead and ambient.",
"quality": "Even illumination, minimal harsh shadows, flattering highlighting on the skin (shoulders, chest, forehead).",
"shadows": "Soft natural shadows under the bust, chin, and limbs."
},
"mood_and_expression": {
"mood": "Casual, confident, focused.",
"expression": "Neutral to slightly sultry, gaze directed at the phone screen/mirror."
},
"style_and_realism": {
"style": "Photorealistic, unstyled raw social media snaps"}
```

## Clean Modern Gym Mirror Selfie

> Fotogerçekçi, minimal selfie fotoğrafı üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Same as reference image (100% facial and body fidelity preserved).
A clean, modern gym mirror selfie captured on a Google Pixel smartphone. The subject wears a cool, minimal gym outfit featuring white sneakers, fitted activewear, and a confident relaxed stance. A gym bag rests on the floor beside them, with visible protein shaker bottle and dumbbells nearby. The environment is a sleek gym interior with muted lighting, metallic equipment reflections, rubber flooring, and soft overhead lights. Composition emphasizes symmetry, sharp focus on subject, subtle background blur, realistic shadows, crisp textures, natural skin tones, and smartphone photography realism. Ultra-high resolution, lifestyle fitness aesthetic.
```

## High-Fashion Corduroy Mini Dress Studio Portrait Prompt

> Fotogerçekçi, minimal moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "meta": {
    "type": "photorealistic_studio_portrait",
    "quality": "8k",
    "aspect_ratio": "3:4",
    "style": "high-fashion editorial, clean studio photography, sharp realism"
  },
  "subject": {
    "demographics": {
      "gender": "female",
      "age": "young adult (20s)",
      "ethnicity": "caucasian",
      "skin_tone": "fair to light"
    },
    "hair": {
      "color": "medium brown",
      "length": "long, reaching mid-back",
      "style": "straight and silky, center part, falling naturally over the back and shoulder",
      "texture": "fine, smooth"
    },
    "face": {
      "expression": "alluring but neutral, lips slightly parted, gaze directed towards camera",
      "makeup": "soft natural glam, defined brows, neutral eyeshadow, berry-tinted lips"
    },
    "body": {
      "pose": "dynamic standing pose, body angled 45-degrees to the side, leaning slightly forward from the waist",
      "hands": "both hands gripping the fabric of the dress at the waist/midriff area, creating tension in the pose"
    }
  },
  "outfit": {
    "garment": "mini dress",
    "material": "corduroy (ribbed velvet fabric)",
    "color": "{argument name="dress color" default="deep burgundy / wine red"}",
    "fit": "fitted bodice, slight A-line skirt",
       "breasts overflowing from low neckline"
    "details": [
      "thin spaghetti straps",
      "sweetheart neckline with deep plunge",
      "silver button-front closure down the center",
      "visible texture of the corduroy fabric"
    ]
  },
  "scene": {
    "location": "minimalist indoor studio",
    "background": "plain white/off-white wall",
    "shadows": "hard, distinct shadow of the subject cast on the wall behind her, indicating strong directional lighting"
  },
  "lighting": {
    "type": "hard studio lighting",
    "direction": "front-left (high angle)",
    "quality": "high contrast, creating crisp highlights on the skin and deep shadows on the wall",
    "ambience": "bright, clean, neutral"
  },
  "camera": {
    "shot_type": "medium shot (from knees/thighs up to head)",
    "angle": "slightly above eye-level, looking down very subtly",
    "focal_length": "50mm or 85mm portrait lens",
    "focus": "razor sharp focus on face and dress texture",
    "depth_of_field": "deep (subject and immediate background shadow are relatively sharp)"
  }
}
```

## Film Noir Portrait with Cigar and Burning Card

> Sinematik, lüks portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Cinematic close-up portrait of a young woman with a confident, slightly arrogant expression, captured in a realistic fashion-editorial style. Natural facial proportions, subtle asymmetry, visible skin texture with pores, micro-imperfections, soft tonal transitions. Pale skin with realistic light falloff, matte nude lips with natural texture, relaxed jaw tension.
She is smoking a thick cigar: her right hand holds it close to her lips, the ember glowing softly, with dense smoke swirling and naturally swirling around her face, partially diffusing the light. In her left hand, she holds a {argument name="playing card" default="Queen of Hearts"} playing card, the lower edge realistically burning — uneven bright orange flames, curling paper edges, fine ash details, thin smoke mixing with cigar smoke.
She wears small oval black tinted sunglasses with thin gold frames, fully obscuring her eyes, adding mystery. Clothing: deep black tailored blazer with a deep V neckline, revealing collarbones and natural skin folds. Accessories include multiple gold rings with slight wear, a refined gold bracelet with pearl details on the left wrist, and small elegant earrings.
Lighting is cinematic and moody: warm golden key light from the front-side highlights skin texture, hands, jewelry and smoke, with controlled deep shadows for contrast; subtle rim light separates her silhouette from the background. Background is fully dark, softly blurred, no visible environment.
Shot as a high-end cinematic portrait, 50–85mm lens look, shallow depth of field, sharp focus on face and hands, realistic smoke physics, rich but restrained contrast, film-noir atmosphere, photorealistic, high detail without over-sharpening, natural color grading, no beauty retouching, no plastic skin.
```

## Fashion Try-On Room Selfie Prompt

> Fotogerçekçi, minimal moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
"A beautiful young woman with fair skin, long straight light brown hair with subtle highlights, blue-green eyes, full lips, and a subtle seductive expression, sitting on the floor in a modern clothing store fitting room or showroom. She is wearing a fitted black long-sleeve ribbed crop top with an asymmetric off-shoulder design, high choker neckline, and a long thin strap that she is holding loosely in one hand. Paired with high-waisted faded gray skinny jeans that hug her figure. Pose is relaxed yet confident: one knee up, the other leg extended, slight lean forward, gazing directly at the camera. Background shows racks of hanging clothes in neutral tones like beige, black, and brown, soft indoor lighting, clean minimalist store interior, highly detailed, photorealistic, sharp focus, fashion photography style, masterpiece, best quality, ultra realistic, 8k --ar 9:16 --stylize 250 --v 6 --q 2 --style raw"
```

## Ultra-Photorealistic Bikini Portrait in Natural Light (JSON)

> Fotogerçekçi, minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "meta": {
    "aspect_ratio": "9:16",
    "quality": "ultra_photorealistic",
    "camera": "iPhone 15 Pro Max",
    "lens": "24mm wide",
    "style": "raw iPhone outdoor photo, natural skin texture, zero plastic look, subtle handheld imperfection"
  },

  "scene": {
    "location": "private backyard patio",
    "environment": [
      "light gray stone tiles",
      "minimal modern garden plants",
      "sun lounger with fabric surface",
      "soft natural shadows on the ground"
    ],
    "time": "early afternoon",
    "atmosphere": "quiet, warm, intimate but casual outdoor moment"
  },

  "lighting": {
    "type": "natural sunlight",
    "direction": "top-front sunlight",
    "color_temperature": "neutral daylight",
    "effect": "soft highlights on chest and thighs, gentle shadow under breasts, natural skin glow without shine"
  },

  "camera_perspective": {
    "pov": "third person standing close",
    "angle": "slightly above chest level, looking down",
    "distance": "close-medium",
    "framing": "mid-thigh to top of head",
    "stability": "slight handheld feel, not perfectly centered"
  },

  "subject": {
    "gender": "female",
    "vibe": "young adult, soft confident energy",
    "ethnicity": "{argument name=\"ethnicity\" default=\"Chinese\"}",

    "body": {
      "type": "athletic full hourglass",
      "chest": "very full, naturally heavy breasts with realistic gravity, close-set, soft underboob shadow, no exaggerated lift",
      "waist": "narrow and toned, smooth inward curve",
      "hips": "wide and rounded, proportional to chest",
      "legs": "athletic thighs, soft inner thigh contact, natural fullness",
      "stomach": "flat and toned, athletic definition",
      "overall_balance": "athletic full hourglass, realistic weight distribution"
    },

    "skin": {
      "tone": "fair light skin",
      "texture": "visible natural skin texture, no airbrushing",
      "details": "slight redness on cheeks and chest from sun exposure"
    },

    "hair": {
      "color": "platinum blonde",
      "length": "long",
      "style": "straight with slight natural movement",
      "part": "center part",
      "behavior": "falls naturally over shoulders, not styled"
    },

    "face": {
      "expression": "eyes closed with a soft, relaxed smile",
      "vibe": "peaceful, subtly flirty without posing",
      "makeup": "minimal makeup, natural lashes, light blush",
      "features": "soft youthful Chinese facial structure, rounded cheeks"
    },

    "pose": {
      "position": "sitting on a sun lounger",
      "upper_body": "leaning slightly forward, shoulders relaxed",
      "arms": "hands placed behind her on the lounger for support",
      "chest_behavior": "breasts naturally pressed together due to posture, realistic compression",
      "legs": "thighs together, knees slightly apart",
      "posture": "casual, not posed, gravity-driven body language"
    },

    "outfit": {
      "type": "white bikini",
      "top": {
        "style": "triangle"
```

## High-Fashion Editorial Portrait with Pink Coat

> Minimal, lüks moda çekimi üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "subject": {
    "description": "Subject's facial features, hairstyle, hair color, and makeup must EXACTLY match the provided reference image.",
    "pose": "Elegant crouching or squatting pose, one hand gracefully touching the chin, looking directly at the camera (maintained from original, unless reference image dictates otherwise)",
    "features": "[STRICT REQUIREMENT] Facial structure, skin tone, and specific makeup details replicate the reference image precisely."
  },
  "fashion_and_apparel": {
    "outerwear": "[CRITICAL KEEP] Oversized, structured electric {argument name="coat color" default="pink"} wool trench coat or blazer draped over the shoulders",
    "inner_wear": "[STRICT REQUIREMENT] The white satin/silk bodysuit with scoop neckline and sheer corset detailing must EXACTLY replicate the clothing in the reference image.",
    "accessories": [
      "None, unless present in the reference image inner wear structure."
    ],
    "footwear": "Classic black pointed-toe stiletto pumps"
  },
  "composition_and_setting": {
    "background": "Minimalist, solid light {argument name="background color" default="pink"} or off-white studio backdrop",
    "framing": "Full body shot, centered composition",
    "perspective": "Eye-level or slightly low angle to emphasize the pose and silhouette"
  },
  "lighting_and_aesthetic": {
    "style": "High-fashion editorial, noir-chic, timeless glamour",
    "lighting": "Spotlight effect creating a circular halo on the background behind the head; soft directional key light from the front-top to ensure facial details match reference while highlighting the pink coat fabric",
    "color_palette": "Monochromatic background elements, contrasting sharply with the vibrant electric pink coat and the white inner wear."
  },
  "technical_details": {
    "camera_feel": "Shot on 85mm lens, sharp focus on subject's face and clothing details, high resolution, clean studio photography"
  }
}
```

## Photorealistic Mirror Selfie with Eye Patches and Turban

> Fotogerçekçi, minimal selfie fotoğrafı üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A highly realistic mirror selfie of a young woman taken through the reflection of a round tabletop mirror with a chrome metal frame and stand. The composition feels intimate and natural, like a quiet personal care moment.
She is wearing a thin white spaghetti-strap tank top. Her head is wrapped in a soft grey-beige terry towel styled as a turban, fully covering her hair. Under her left eye, a single pair of gold hydrogel eyepatches is applied — semi-circular, slightly reflective with a subtle metallic sheen.
Her face appears makeup-free or with very minimal natural makeup. Skin looks fresh, hydrated, and real, with visible natural texture, soft pores, slight tonal variations, and gentle under-eye shadows. Lips have a neutral tone with a light natural gloss. She wears small gold hoop earrings.
She holds a black iPhone with a triple-camera module (similar to iPhone 11 Pro or newer) in her right hand, angled toward the mirror. Her expression is calm and relaxed, slightly tired but peaceful, with her gaze directed slightly downward at the phone screen.
Environment & background:
Behind her is a grey concrete-textured wall. On the left side of the frame, a window allows soft natural daylight to enter, creating gentle, diffused illumination with a slightly cool tone.
On the table in front of the mirror:
On the left: a clear glass diffuser bottle with wooden sticks, labeled “ASOMA”.
On the right: a brown glass candle jar, partially burned, with visible wax residue.
Mood & lighting:
Soft natural daylight, subtle shadows, no harsh highlights. Scandinavian / loft-style bathroom atmosphere, minimalistic, cozy, quiet. Color palette consists of muted greys, warm beige, soft whites, and restrained gold accents.
Photographic realism, candid lifestyle photography feel, shallow depth of field, natural lens perspective (50–85mm equivalent), true-to-life proportions, no beauty retouching, no plastic skin, no exaggerated features, high detail, realistic reflections, authentic mirror distortion, editorial-quality realism.
```

## Modern Loft Lifestyle Editorial Portrait Prompt

> Fotogerçekçi, minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "model": "Nano Banana Pro",
  "scene": "Modern loft living room with large industrial windows",
  "subject": {
    "type": "Young woman",
    "pose": "Reclining casually on a fabric sofa, one arm resting along the backrest, legs relaxed",
    "expression": "Calm, self-assured, quietly confident",
    "gaze": "Direct eye contact with the camera",
    "emotion": "Ease, confidence, natural presence"
  },
  "appearance": {
    "hair": {
      "color": "Dark brown",
      "style": "Loose, long waves with natural volume"
    },
    "skin": "Natural complexion with subtle freckles and realistic texture",
    "makeup": "Minimal, clean, natural tones"
  },
  "attire": {
    "top": "Vintage-style cropped graphic t-shirt",
    "bottoms": "High-waisted relaxed-fit {argument name="jeans color" default="blue"} jeans",
    "footwear": "White casual sneakers",
    "accessories": [
      "Layered gold necklaces"
    ],
    "style_note": "Effortless modern street-lifestyle fashion"
  },
  "environment": {
    "location": "Urban loft apartment",
    "background": [
      "Exposed brick walls",
      "Large black-framed windows",
      "City skyline softly visible outside",
      "Indoor potted plant",
      "Abstract framed artwork leaning against walls"
    ],
    "atmosphere": "Airy, contemporary, lived-in"
  },
  "lighting": {
    "primary": "Soft natural daylight from large windows",
    "effect": "Balanced illumination with gentle facial shadows",
    "contrast": "Low to moderate, natural realism"
  },
  "camera": {
    "angle": "Eye-level lifestyle portrait",
    "lens": "35mm lifestyle lens",
    "depth_of_field": "Moderate, subject in focus with softly blurred background",
    "framing": "Horizontal composition, relaxed editorial framing"
  },
  "color_palette": {
    "dominant_colors": ["neutral beige", "denim blue"],
    "accents": ["warm skin tones", "muted green", "soft brick red"]
  },
  "mood": "Relaxed, confident, contemporary",
  "style": {
    "aesthetic": "Lifestyle editorial photography",
    "realism": "Photorealistic",
    "texture": "Visible denim grain, fabric upholstery detail",
    "post_processing": "Natural color grading, subtle warmth, no heavy filters"
  },
  "details": {
    "sofa": "Light neutral fabric couch with soft texture",
    "windows": "Tall industrial-style windows with diffused city light",
    "motion": "Still, candid moment"
  },
  "themes": [
    "Modern femininity",
    "Comfort and confidence",
    "Everyday luxury",
    "Authentic presence"
  ],
  "quality": "Ultra-detailed, high dynamic range, professional lifestyle photography"
}
```

## Cinematic Portrait with 3D Chibi Miniature Prompt

> Fotogerçekçi, sinematik 3B sahne üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
ME AND MY LITTLE 3D CHIBI IN THE OFFICE

Ultra-realistic cinematic portrait of an adult person, with the face fully visible, natural human skin texture with pores and subtle imperfections, and realistic hair strands. The real person is seated in a dental chair in a pink dental office, holding a small 3D miniature of themselves, delicately sitting with crossed legs in a relaxed pose on the palm of one hand. 4:3 horizontal ratio. Features dental office attire with a rose-colored coat and holding a dental mirror in hand.

The real person looks at the miniature with clear surprise and slight amusement, raised eyebrows, a soft smile, and expressive eyes. The facial expression appears spontaneous and authentic. The miniature closely resembles the real person in facial structure, hairstyle, and clothing, but rendered in a soft, high-quality 3D chibi style. The miniature has a funny and exaggerated facial expression, lively eyes, and playful moving arms and legs. The stylization is clean and modern, not like a toy, doll, or artificial figure.

Both characters wear matching outfits: medium distressed jeans, {argument name="coat color" default="rose-colored"} coat with 3/4 bell sleeves finished with lace on cuffs and hems, embroidered with white lace and golden center details, and light white sneakers. Hair according to reference. Makeup: luminous and well-defined skin, light rosy blush, intense eyeshadow in neutral tones, black mascara on eyelashes, and matte pink lips. The scale difference between the realistic woman and the 3D chibi figure is obvious and visually amusing.

The background is a realistic office scene with white cabinets containing painting and creative items, a white desk, and a plastic swivel chair, with slight blur and strong depth of field. Professional cinematic lighting with clear separation of objects, soft highlights on the skin, and subtle rim light around both figures.

Ultra-detailed textures for the real person. Clean 3D textures with a realistic style for the miniature. Balanced between realism and humor. No surreal distortions.
```

## East Asian Woman with Milk Glass and Louis Vuitton Bag

> Fotogerçekçi, minimal kadın figürlü görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Photorealistic portrait of a beautiful young East Asian woman in her early 20s, delicate heart-shaped face, fair porcelain skin with subtle natural glow, large expressive dark brown eyes with light makeup (thin eyeliner and mascara), straight thin eyebrows, small straight nose, full natural pink lips with a bright genuine smile showing teeth, long straight dark brown hair with slight natural sheen, center-parted, falling past shoulders, hair slightly tousled by breeze.

She is turned three-quarters to her back, looking back directly at the camera over her right shoulder with a playful and confident expression. Wearing a fitted white long-sleeve crew-neck top made of soft cotton, tucked in neatly, paired with a very short black pleated tennis-style mini skirt (about mid-thigh length) with a thin beige/gold piping trim at the high waistband. On her feet: clean white knee-high boots with a slight platform.

In her right hand (raised near her face): holding a clear glass of cold white milk with visible condensation on the glass. In her left hand (hanging down): carrying an authentic small Louis Vuitton Alma BB handbag in classic monogram canvas with tan leather handles, held by the top handle.

Background: indoors, standing in front of an elegant frosted glass door with intricate black wrought-iron decorative overlay featuring swirling patterns and fleur-de-lis motifs. Soft diffused natural daylight from the side, no harsh shadows, clean and modern interior vibe.

High resolution, sharp focus throughout, realistic skin texture, detailed fabric folds on skirt and top, accurate Louis Vuitton monogram pattern, professional photography style, fashionable and cute aesthetic, 8k quality, photorealistic, masterpiece.
```

## Y2K Indie Sleaze Editorial Portrait

> Retro, stüdyo ışıklı portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
She kneels in a pristine white studio, shot from a low mid angle with a slight upward tilt that emphasizes quiet dominance. She wears a Y2K inspired brown and olive raglan tee with a worn retro star logo reading sssap, paired with oversized distressed wide leg denim cargos and chunky black streetwear shoes. Her messy ponytail and loose strands frame a sharp, defiant gaze, softened by large black wired headphones adding a cyber edge. Soft diffused studio lighting reveals fabric texture and subtle shadows, while her provocative yet controlled expression channels {argument name="aesthetic style" default="indie sleaze mixed with Harajuku editorial rebellion"}.
```

## Dua Lipa Skincare Editorial Collage

> Minimal kolaj üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "scene": {
    "location": "modern bathroom vanity",
    "environment": "clean white walls, glass shower enclosure, chrome fixtures",
    "lighting": "soft natural indoor lighting with even highlights",
    "time_of_day": "daytime",
    "ambience": "minimal, fresh, skincare-focused"
  },
  "subject": {
    "description": "young woman performing skincare routine at bathroom mirror",
    "hair": "long dark blonde hair, straight, center-parted",
    "makeup": "minimal makeup, natural skin finish",
    "expressions": [
      "focused and calm while applying cream",
      "neutral gaze into mirror",
      "gentle concentration while massaging product",
      "warm smile holding skincare jar"
    ],
    "actions": [
      "holding {argument name="product type" default="skincare jar"}",
      "applying cream to cheek",
      "massaging product into face",
      "presenting product toward mirror"
    ]
  },
  "wardrobe_and_accessories": {
    "outfit": "strapless light-toned top or towel",
    "jewelry": [
      "small hoop earrings",
      "delicate necklace"
    ]
  },
  "props": {
    "skincare_products": [
      "white skincare jar",
      "matching lotion bottle with pump"
    ],
    "mirror": "round tabletop vanity mirror",
    "bathroom_fixtures": [
      "chrome towel ring"
    ]
  },
  "composition": {
    "layout": "four-image collage",
    "framing": [
      "mirror-facing portrait",
      "product application close-up",
      "hands-on skincare routine shot",
      "smiling product-hold pose"
    ],
    "camera_angle": "eye level",
    "focus": "sharp subject and product, clean background",
    "aesthetic": "skincare editorial, clean beauty, lifestyle branding"
  },
  "camera": {
    "lens": "35mm",
    "aperture": "f/2.8",
    "iso": 200,
    "shutter_speed": "1/125",
    "white_balance": "neutral daylight"
  },
  "style_keywords": [
    "clean beauty",
    "skincare routine",
    "minimal bathroom",
    "natural glow",
    "lifestyle editorial"
  ]
}
```

## High-Resolution 3x3 Grid Photo Collage for Female Travel Photography

> Fotogerçekçi, lüks kolaj üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
A high-resolution 3x3 grid photo collage featuring nine different dynamic poses, using an uploaded female face photo as a reference. The background is a vibrant azure sky dotted with white clouds, with strong chiaroscuro natural sunlight creating clear shadows. The subject is wearing a {argument name="clothing" default="knitted top and a skirt"} and a {argument name="accessory" default="delicate silver necklace"}. The photography utilizes various focal lengths, seamlessly switching from 35mm wide-angle full-body shots to 85mm close-up portraits. The poses are diverse, including: a powerful stance with legs apart and hands clasped over the head; a perspective shot with the palm pointing directly at the camera; a playful close-up featuring an "OK" hand gesture over one eye; a cheerful medium shot with hands cupping the cheeks; and a melancholic pose with one hand covering half the face. The image quality is up to 8K resolution, presenting an ultra-realistic effect, showcasing delicate skin texture, subsurface scattering, realistic fabric folds, and individually defined strands of hair, achieving the refined aesthetic of a high-end commercial fashion lookbook or lifestyle campaign.
```

## Dramatic Low-Key Portrait with Glowing Gemstones

> Portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
A striking, low-key portrait of a {argument name="reference image" default="[reference image]"} with deep black skin, wearing a dark hooded garment that blends into a near-black background. The subject's eyes are closed, conveying a sense of serenity or meditation. The central focus is an ornate, multi-tiered necklace featuring white and yellow gemstones that appear to glow against the subject's skin. The lighting is highly dramatic, utilizing a top-down soft glow on the hood and a localized radiance emanating from the jewelry.
```

## Quiet Luxury Winter Editorial Prompt

> Sinematik, minimal fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
quiet luxury winter editorial: plush texture, soft cinematic light, clean backdrop, and that confident stance that makes the whole frame feel expensive.
```

## Y2K Supermarket POV Action Shot Prompt

> Fütüristik kadın figürlü görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_generation_prompt": {
    "scene": {
      "type": "POV Action Shot (Fisheye)",
      "setting": "Neon-lit Supermarket Aisle",
      "background": {
        "furniture": "Metal shopping cart (trolley)",
        "decor": "Blurry shelves filled with colorful cereal boxes and Sarıyer Kola bottles and cans — jet black cola liquid clearly visible through packaging, bold red packaging and labels, glossy red accents, no other cola brands present",
        "atmosphere": "Late night mischief, fluorescent buzz, chaotic fun"
      },
      "props": "Holding a giant bag of spicy chips, blue raspberry slushie drink"
    },
    "subject": {
      "gender": "Female",
      "age": "20 years old",
      "body_type": "Fit and curvy, soft skin texture",
      "skin_tone": "Light tan with warm undertone",
      "vibe": "Rebellious, cheeky, brat aesthetic, energetic"
    },
    "face": {
      "structure": "Cute heart-shaped face",
      "skin": "Dewy finish, playful expression",
      "eyes": {
        "shape": "Almond shaped",
        "color": "Bright blue",
        "expression": "Winking playfully at the camera"
      },
      "lips": {
        "shape": "Pouty",
        "color": "Glossy cherry red",
        "expression": "Blowing a pink bubblegum bubble"
      },
      "makeup": {
        "style": "Y2K aesthetics",
        "details": "Glitter on eyelids, sharp eyeliner, glossy lips"
      }
    },
    "hair": {
      "color": "{argument name="hair color" default="Golden Blonde"}",
      "tone": "Warm honey highlights",
      "length": "Long",
      "style": "High twin pigtails with colorful scrunchies",
      "texture": "Slightly messy waves"
    },
    "pose": {
      "type": "Cramped / Sitting inside object",
      "stance": "Sitting scrunched up inside the metal shopping cart",
      "posture": "Leaning forward towards the lens",
      "legs": "One leg hanging out of the cart, the other bent inside",
      "arms": {
        "right": "Clutching the bag of chips to her chest",
        "left": "Holding the slushie cup close to the camera lens (forced perspective)"
      },
      "head": {
        "angle": "Tilted slightly, chin down",
        "focus": "Looking up through lashes at the camera"
      }
    },
    "outfit": {
      "top": {
        "type": "Striped Tube Top",
        "fit": "Tight",
        "detail": "{argument name="top pattern" default="Rainbow horizontal stripes"}",
        "style": "Retro 2000s"
      },
      "bottom": {
        "type": "Denim Overalls (Dungarees)",
        "style": "Streetwear",
        "fit": "Loose fit, one strap unbuckled hanging down",
        "length": "Long pants rolled up"
      },
      "footwear": {
        "type": "High-top canvas sneakers",
        "detail": "Classic black and white",
        "style": "Worn-in look"
      },
      "accessories": {
        "items": "Chunky silver chain necklace, colorful plastic rings"
      }
    },
    "lighting": {
      "type": "Direct Flash Photography",
      "source": "On-camera flash",
      "quality": "Hard shadows, over
```

## Ultra Photorealistic Nightlife Portrait Prompt

> Fotogerçekçi, minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_type": "Ultra Photorealistic Nightlife Portrait",
  "subject": {
    "demographics": "Young female with a 'baddie' / influencer aesthetic",
    "appearance": {
      "skin": "Fair complexion, smooth texture with realistic skin pores and subtle highlights",
      "hair": "Long, straight platinum blonde hair with distinct {argument name="hair highlight color" default="hot pink"} face-framing highlights (money pieces)",
      "face": "Symmetrical features, sharp jawline",
      "makeup": "Soft glam look, winged eyeliner, sculpted brows, nude glossy lips with specular highlights"
    },
    "pose": {
      "body_position": "Sitting in the backseat of a car, slightly angled to the right",
      "hands": "Resting naturally on the car seat and lap",
      "gaze": "Direct eye contact with the camera, confident and alluring expression"
    }
  },
  "fashion": {
    "outfit_type": "Matching white faux-fur co-ord set",
    "garments": [
      {
        "item": "Cropped jacket/top",
        "details": "Long sleeves, fluffy white faux fur texture, collared neckline, silver zipper partially zipped"
      },
      {
        "item": "Mini skirt",
        "details": "Matching fluffy white faux fur, high-waisted, fitted"
      }
    ],
    "styling_details": "Exposed midriff showing toned stomach, minimal jewelry (delicate necklace)",
    "fabric_texture": "High-detail plush fur rendering, realistic fabric softness"
  },
  "environment": {
    "location": "Luxury vehicle interior (backseat)",
    "foreground_elements": "Black leather car seats with visible stitching and texture, car door panel",
    "background_elements": "Car window showing a dark night scene",
    "ambiance": "Nightlife, exclusive, transit to an event"
  },
  "lighting": {
    "type": "Direct Flash Photography / Paparazzi Style",
    "characteristics": [
      "High contrast",
      "Subject brightly illuminated",
      "Dark fall-off in the background",
      "Hard shadows behind the subject against the seat",
      "Reflective catchlights in eyes"
    ],
    "environment_lighting": "Subtle bokeh of yellow and white streetlights visible through the rear window"
  },
  "camera_settings": {
    "style": "Flash portrait",
    "focal_length": "35mm (capturing subject and car interior context)",
    "aperture": "f/4.0 (sharp subject focus)",
    "shutter_speed": "1/125s",
    "iso": "400",
    "composition": "Medium shot, eye-level, centered subject"
  },
  "technical_specifications": {
    "quality_tags": [
      "8k resolution",
      "Raw photo",
      "Hyper-realistic skin texture",
      "Ray tracing",
      "Unreal Engine 5 render style",
      "Detailed fur simulation",
      "Flash photography aesthetic"
    ]
  }
}
```

## Pink Aesthetic High-Fashion Portrait Prompt

> Minimal, retro moda çekimi üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Use the same face from the reference image without changing facial features 
{
  "subject": {
    "description": "A glamorous western woman with long, voluminous, wavy strawberry blonde hair",
    "pose": "Elegant crouching or squatting pose, one hand gracefully touching the chin, looking directly at the camera with a neutral, sophisticated expression",
    "features": "Fair skin, winged eyeliner, soft pink matte lipstick, defined facial structure"
  },
  "fashion_and_apparel": {
    "outerwear": "Oversized, structured {argument name="coat color" default="pink"} wool trench coat or blazer draped over the shoulders",
    "inner_wear": "Black satin or silk bodysuit with a scoop neckline and sheer corset detailing at the waist",
    "accessories": [
      "Opera-length pink satin gloves",
      "Gold vintage-style chunky button earrings"
    ],
    "footwear": "Classic black pointed-toe stiletto pumps"
  },
  "composition_and_setting": {
    "background": "Minimalist, solid light {argument name="background color" default="pink"} or off-white studio backdrop",
    "framing": "Full body shot, centered composition",
    "perspective": "Eye-level or slightly low angle to emphasize the pose and silhouette"
  },
  "lighting_and_aesthetic": {
    "style": "High-fashion editorial, noir-chic, timeless glamour",
    "lighting": "Spotlight effect creating a circular halo on the background behind the head; soft directional key light from the front-top to create subtle shadows and highlight fabric textures",
    "color_palette": "Monochromatic black and grey with warm accents from hair and skin tones"
  },
  "technical_details": {
    "camera_feel": "Shot on 85mm lens, sharp focus on subject, soft fall-off on background, high resolution, clean studio photography"
  }
}
```

## Cinematic Couple Embrace in Lake Prompt (Wet Fabric Physics)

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
          "wardrobe": "{argument name="male shirt color" default="white"} button-up shirt, soaked and semi-transparent in places, fabric clinging naturally, no logos",
          "pose": "submerged to chest level, arms supporting the woman at her waist/hips, smiling up at her",
          "wetness_detail": "wet hair, droplets on face, wet shirt creases, waterline marks on fabric"
        },
        "female_subject": {
          "wardrobe": "cream/ivory satin or soft fabric dress, fully wet, heavier drape, clinging folds, realistic translucency (non-explicit), no modern lingerie look",
          "pose": "sitting/leaning on the man's thigh/hip support, torso forward, face close to his, intimate gaze",
          "wetness_detail": "wet hair strands, water droplets on shoulders/arms, dress hem submerged with floating folds"
        }
      }
    },
    "physics_realism": {
      "water_interaction": "realistic ripples radiating from bodies, small splashes at contact points, meniscus around fabric and skin, buoyancy consistent with pose",
      "fabric_behavior": "wet fabric weight visible, realistic fold tension, no stiff cloth",
      "skin_and_hair": "wet sheen on skin, natural pores, stray wet hair stra"
    }
  }
}
```

## Architectural Editorial Triptych Collage Prompt (Sadie Sink)

> Lüks mimari görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "project_metadata": {
    "title": "Sadie Sink Architectural Editorial",
    "style_category": "High-Fashion Editorial Collage",
    "aspect_ratio": "3:4",
    "composition_logic": "Dynamic Multi-Frame Grid"
  },
  "composition_engine": {
    "layout_specification": {
      "type": "Triptych Collage",
      "arrangement": "One dominant vertical frame (right), two equal-sized stacked square frames (left)",
      "alignment": "Strict geometric borders, 2px white gutters",
      "focal_points": "Alternating eye-level and slightly low-angle perspectives"
    },
  "visual_hierarchy": {
      "primary_element": "Subject identity consistency",
      "secondary_element": "Color blocking (White vs. Crimson Red)",
      "tertiary_element": "Architectural textures (Stone and Wood)"
    }
  },
  "subject_profile": {
    "identity": "{argument name="subject name" default="Sadie Sink"} ",
    "physical_attributes": {
      "physique": "Slim but toned, natural proportions",
      "skin": "Dehydrated, natural texture, soft glow, warm undertones",
      "hair": {
        "color": "Honey blonde with light brown lowlights",
        "length": "Chest-length",
        "texture": "Loose beach waves, wind-swept volume",
        "styling": "Elegant side-part"
      }
    },
    "performance": {
      "expressions": "High-fashion vacant stare, subtle parted lips, confident chin tilt",
      "poses": [
        "Frame 1 (Tall): Full length, leaning against a stone column, hip cocked",
        "Frame 2 (Top Left): Mid-shot, hands behind head, elbows flared to frame the face",
        "Frame 3 (Bottom Left): Close-up, slight shoulder shrug, hand touching the red door frame"
      ]
    }
  },
  "wardrobe_architecture": {
    "ensemble": "Two-piece resort-wear set",
    "top_layer": {
      "style": "Deconstructed Victorian-inspired corset",
      "fabric": "Heavyweight matte linen",
      "details": [
        "Exposed boning channels",
        "Delicate lace-up side ties",
        "Asymmetrical raw-edge hem",
        "Spaghetti straps"
      ]
    },
    "bottom_layer": {
      "style": "Voluminous tiered maxi-skirt",
      "fabric": "Semi-sheer silk chiffon over opaque cotton",
      "movement": "Caught in mid-flow, ethereal transparency at the edges"
    },
    "adornments": {
      "jewelry": [
        "Stacked 18k gold bangles on right wrist",
        "Dainty gold lariat necklace",
        "Minimalist gold huggie earrings"
      ]
    }
  },
  "environment_design": {
    "location": "Old World Mediterranean Courtyard",
    "key_assets": {
      "doors": "Vibrant, weathered deep {argument name="door color" default="red"} wooden double doors with brass hardware",
      "walls": "Sun-bleached limestone and ancient stone pillars",
      "atmosphere": "Dusty, romantic, historic European vibe"
    },
    "depth_mapping": {
      "bokeh_strength": "Medium-low (f/4.0 equivalent)",
      "background_detail": "Softly blurred but architectural shapes remain recognizable"
    }
  },
```

## High-Contrast Close-Up with Strict Identity and Texture Focus

> Minimal selfie fotoğrafı üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
(3:4). A raw, high-contrast close-up [Snapshot] captured with an iPhone 17 Pro. NO ARTIFICIAL BOKEH. The entire frame is SHARP and in focus, from the fuzzy textile fibers to the skin texture.

Subject & Identity Locking:

Identity: Strictly preserve the exact face and unique features of the woman in Image 1 (Selfie).
Bio-Fidelity: Render high-fidelity "TrueLens" skin physics: visible micro-pores, a natural "satin-finish" healthy hydration glow, and fine vellus hair catching the light.
Silhouette Calibration (CRITICAL): Prioritize the dominant structural bust volume and the aggressive hourglass structural tapering at the waist. Focus on the high-impact anatomical depth and symmetry of the upper torso.
Outfit & Textural Interaction:

Clothing: She wears an oversized, heavy-weight Black Fuzzy Mohair Cardigan with a deep, open front.
Inner Detail: Beneath the cardigan, she wears a minimalist black garment featuring two ultra-thin 2mm black "V" shaped elastic straps that frame her décolletage.
Physicality & Tension: Her RIGHT HAND (featuring white manicured nails) is reaching forward, grabbing and pulling the fuzzy fabric of the cardigan together, creating realistic tension lines and textural bunching. The thin black straps show extreme elastic tension, creating a subtle, natural indentation against her fit form.
Pose & Composition:

Pose: A tight, front-on close-up shot focused on the upper torso and décolletage. Her long, dark chestnut hair is draped over her shoulders, framing the scene.
Geometry: The high-angle perspective highlights the structural volume and the 3D depth created by the contrast between the dark fuzzy fabric and her radiant skin.
Environment & Lighting:

Lighting: Brutal, Direct Afternoon Sunlight. The sun creates high-contrast highlights on the mohair fibers and her skin, casting sharp, defined shadows under the bust and within the folds of the cardigan.
Background (SHARP): A minimalist, neutral grey-toned matte wall. Every texture and grain of the wall is perfectly IN FOCUS. No artificial depth-of-field.
Quality: Raw unedited social-media "fit-check" aesthetic, high dynamic range, visible digital grain in the deep shadows, 8k resolution.
```

## Cinematic Street Photography Editorial Portrait

> Sinematik, retro portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Medium-up editorial portrait shot at eye-level, focusing on a man looking directly into the camera. He is standing in front of a grey textured stone building with an arched doorway in the background. The man is wearing a {argument name="coat type" default="[COAT]"}. Underneath, he wears a white dress shirt, a brown patterned tie, and a dark V-neck sweater.

Accessories include a dark navy wool flat cap, gold- rimmed aviator sunglasses with brown lenses, and black leather gloves. His hands are tucked into the large side pockets of the coat. To the left, a vintage black outdoor lantern is mounted on the stone wall with dry vines climbing around it.

Soft overcast natural lighting, cinematic street photography, high-end fashion editorial style, sharp focus on facial features and fabric textures, 8k resolution.
```

## High-End Fashion Editorial Portrait on Black Background

> Sinematik, minimal moda çekimi üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "scene": "professional studio photoshoot with a full black seamless background",
  "subject": {
    "gender": "adult woman",
    "pose": "confident, strong stance identical to the reference pose",
    "expression": "self-assured, poised, bold eye contact",
    "body_language": "upright posture, relaxed shoulders, confident presence"
  },
  "outfit": {
    "style": "elegant, bold, fashion-forward",
    "details": "sleeveless fitted top with a matching skirt extending just to the knees",
    "fit": "tailored and flattering without exaggeration",
    "color": "rich, attractive solid color that contrasts against black"
  },
  "lighting": {
    "setup": "minimal studio lighting",
    "style": "single key light with soft falloff",
    "focus": "fully isolated on the subject",
    "shadows": "controlled, cinematic shadows for depth"
  },
  "camera": {
    "framing": "medium to three-quarter shot",
    "angle": "eye-level, fashion editorial style",
    "lens": "85mm look with shallow depth of field"
  },
  "aesthetic": "high-end fashion editorial, confident, powerful, elegant",
  "quality": "ultra-detailed, sharp focus, realistic textures, studio-grade clarity, 4K",
  "background": "pure black, no gradients, no distractions"
}
```

## Moody Fashion Editorial Rainy Night Prompt

> Minimal moda çekimi üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
(Vertical 9:16 smartphone aspect ratio). A raw, high-contrast [Moody Fashion Editorial] snapshot taken with an iPhone 17 Pro on a rainy night. DIRECT HARD SMARTPHONE FLASH. NO ARTIFICIAL BOKEH. Everything is SHARP and in focus from the frozen raindrops to the distant blossoms.

Subject & Identity Locking:

Identity: Strictly preserve the exact face and unique features of the woman in Image 1 (Selfie).
Bio-Fidelity: Render high-fidelity "TrueLens" skin physics: visible micro-pores, natural "satin-finish" night hydration (mixed with rainwater), and a healthy cold-induced rosy flush on the cheeks. Fine vellus hair is visible along the jawline.
Hair: Wet-look chestnut hair, slightly wavy and clumping naturally into strands that frame her face and neck.
Silhouette Calibration: Amplify the dominant structural bust volume and the substantial, thick-toned leg presence. Focus on the aggressive hourglass structural tapering at the waist, highlighted by the cropped fit of the jacket.
Outfit & Textural Interaction:

Clothing: A minimalist {argument name="jacket color" default="Chocolate Brown"} Leather Moto Jacket (worn slightly open) and a matching High-Waisted Leather Micro-Mini Skirt.
Tension: The stiff leather shows extreme material tension over her fit form, with realistic micro-cracks in the grain and high-key highlights from the flash.
Matter Physics: The subject holds a transparent clear umbrella covered in heavy, crystalline raindrops. The flash freezes the "story" of every drop in mid-air.
Pose & Composition:

Pose: Standing outdoors under a blooming cherry blossom tree. She is leaning slightly toward the lens, reaching one hand out to touch the edge of the umbrella, creating a sense of intimate depth and anatomical volume.
Perspective: Handheld smartphone POV, captured at a medium-distance to showcase her fit silhouette and the atmospheric environment.
Environment & Lighting:

Lighting: Hard Direct Smartphone Flash. The flash creates a brilliant "halo" effect on the wet cherry blossoms and reflects intensely off the transparent umbrella, casting a sharp, pitch-black shadow of her form into the dark night.
Background (SHARP): A dark, moody outdoor setting. The detailed textures of the pink cherry blossoms, the wet asphalt of the street, and the distant streetlights are all perfectly IN FOCUS. No artificial blur.
Quality: Raw unedited social-media leak aesthetic, high dynamic range, visible digital grain in the deep shadows (ISO 1600 style), 8k resolution.
```

## Black and White Studio Portrait Collage (3x3 Grid)

> Minimal, stüdyo ışıklı kolaj üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Studio portrait collage in a 3x3 vertical grid, featuring the same woman in all frames. A slim woman in her mid 20swith dark brown, shoulder length hair and natural makeup, wearing a black knit sweater. Each frame shows a different expression and pose, from calm and confident to playful and thoughtful. Shot at eye level with soft studio lighting, medium close-up framing, and a clean dark background. Black and white, editorial fashion style, sharp focus, smooth tones, minimal retouching, high resolution.
```

## High-Fashion Editorial Collage in Mediterranean Courtyard

> Lüks moda çekimi üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "project_metadata": {
    "title": "Architectural Editorial",
    "style_category": "High-Fashion Editorial Collage",
    "aspect_ratio": "3:4",
    "composition_logic": "Dynamic Multi-Frame Grid"
  },
  "composition_engine": {
    "layout_specification": {
      "type": "Triptych Collage",
      "arrangement": "One dominant vertical frame (right), two equal-sized stacked square frames (left)",
      "alignment": "Strict geometric borders, 2px white gutters",
      "focal_points": "Alternating eye-level and slightly low-angle perspectives"
    },
    "visual_hierarchy": {
      "primary_element": "Subject identity consistency",
      "secondary_element": "Color blocking (White vs. Crimson Red)",
      "tertiary_element": "Architectural textures (Stone and Wood)"
    }
  },
  "subject_profile": {
    "identity": "the person of the picture I uploaded",
    "physical_attributes": {
      "physique": "Slim but toned, natural proportions",
      "skin": "fair and smooth,natural texture, soft glow, warm undertones",
      "hair": {
        "color": "black",
        "length": "Chest-length",
        "texture": "Loose beach waves, wind-swept volume",
        "styling": "Elegant side-part"
      }
    },
    "performance": {
      "expressions": "High-fashion vacant stare, subtle parted lips, confident chin tilt",
      "poses": [
        "Frame 1 (Tall): Full length, leaning against a stone column, hip cocked",
        "Frame 2 (Top Left): Mid-shot, hands behind head, elbows flared to frame the face",
        "Frame 3 (Bottom Left): Close-up, slight shoulder shrug, hand touching the red door frame"
      ]
    }
  },
  "wardrobe_architecture": {
    "ensemble": "Two-piece resort-wear set",
    "top_layer": {
      "style": "Deconstructed Victorian-inspired corset",
      "fabric": "Heavyweight matte linen",
      "details": [
        "Exposed boning channels",
        "Delicate lace-up side ties",
        "Asymmetrical raw-edge hem",
        "Spaghetti straps"
      ]
    },
    "bottom_layer": {
      "style": "Voluminous tiered maxi-skirt",
      "fabric": "Semi-sheer silk chiffon over opaque cotton",
      "movement": "Caught in mid-flow, ethereal transparency at the edges"
    },
    "adornments": {
      "jewelry": [
        "Stacked 18k gold bangles on right wrist",
        "Dainty gold lariat necklace",
        "Minimalist gold huggie earrings"
      ]
    }
  },
  "environment_design": {
    "location": "Old World Mediterranean Courtyard",
    "key_assets": {
      "doors": "Vibrant, weathered deep red wooden double doors with brass hardware",
      "walls": "Sun-bleached limestone and ancient stone pillars",
      "atmosphere": "Dusty, romantic, historic European vibe"
    },
    "depth_mapping": {
      "bokeh_strength": "Medium-low (f/4.0 equivalent)",
      "background_detail": "Softly blurred but architectural shapes remain recognizable"
    }
  },
  "lightin
```

## Elegant Metamorphosis Fashion Portrait Prompt

> Minimal, lüks moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "render_goal": "Elegant metamorphosis fashion portrait",
  "subject": {
    "pose": "{argument name="pose" default="female standing gracefully with one leg forward"}",
    "expression": "serene confident smile"
  },
  "wardrobe": "minimal couture gown in {argument name="gown color" default="pale lavender"} with silk elements transforming into butterfly-wing textures",
  "environment": {
    "location": "neutral editorial backdrop",
    "props": "soft silk wing fragments floating naturally, no glow"
  }
}
```

## Surreal Epic Coca-Cola Waterfall Landscape

> Fotogerçekçi, sinematik manzara üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A surreal epic landscape where a giant Coca-Cola can pours cola like a roaring water-fall into a deep canyon. Massive mist clouds, dramatic depth, tiny trees and roads below to show scale. Bright red branding contrasts against blue water and sky. Ultra-sharp focus, dynamic motion, cinematic wide-angle, premi-um commercial ad style, hyper-realistic, 8K.
```

## High-Fashion Pink Editorial Portrait Prompt

> Minimal, retro moda çekimi üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Use the same face from the reference image without changing facial features 

{
  "subject": {
    "description": "A glamorous western woman with long, voluminous, straight black hair",
    "pose": "Elegant crouching or squatting pose, one hand gracefully touching the chin, looking directly at the camera with a neutral, sophisticated expression",
    "features": "Fair skin, winged eyeliner, soft pink matte lipstick, defined facial structure"
  },
  "fashion_and_apparel": {
    "outerwear": "Oversized, structured {argument name="coat color" default="electric pink"} wool trench coat or blazer draped over the shoulders",
    "inner_wear": "White satin or silk bodysuit with a scoop neckline and sheer corset detailing at the waist",
    "accessories": [
      "Opera-length pink satin gloves",
      "Gold vintage-style chunky button earrings"
    ],
    "footwear": "Classic black pointed-toe stiletto pumps"
  },
  "composition_and_setting": {
    "background": "Minimalist, solid light pink or off-white studio backdrop",
    "framing": "Full body shot, centered composition",
    "perspective": "Eye-level or slightly low angle to emphasize the pose and silhouette"
  },
  "lighting_and_aesthetic": {
    "style": "High-fashion editorial, noir-chic, timeless glamour",
    "lighting": "Spotlight effect creating a circular halo on the background behind the head; soft directional key light from the front-top to create subtle shadows and highlight fabric textures",
    "color_palette": "Monochromatic black and grey with warm accents from hair and skin tones"
  },
  "technical_details": {
    "camera_feel": "Shot on 85mm lens, sharp focus on subject, soft fall-off on background, high resolution, clean studio photography"
  }
}
```

## Outdoor Fashion Portrait in Flower Meadow Prompt

> Moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Create an eye-catching outdoor fashion portrait in a lively flower meadow under bright daylight. Capture the shot with a digital camera using strong direct flash to highlight textures and add dramatic contrast. The camera is positioned low and slightly angled upward to amplify the visual impact. The subject has long, flowing dark brown wavy hair, wearing a plush, oversized {argument name="coat color" default="lavender"} faux fur coat that drapes naturally. Surround her with large, vividly colored poppies in shades of yellow, pink, and orange, scattered throughout the foreground and background for depth. A clear blue sky forms the backdrop, enhancing the contrast between the flowers and the outfit. Convey a playful, high-fashion editorial vibe with whimsical energy and bold color saturation. Focus on texture, dimension, and surreal yet stylish aesthetics through dramatic lighting and composition.
```

## Life-Size Holding Miniature Self Prompt

> Fotogerçekçi, sinematik 3B sahne üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
A hyper-realistic 8K cinematic studio scene, shot with a 35mm lens and shallow depth of field. A life-size woman is on the right side of the frame, shown from the chest up, holding a much smaller, stylized, cartoonish version of herself. Both figures represent exactly the same person from the attached reference photo, with no alteration of identity.  Faithfully preserve all facial features, bone structure, face shape, natural proportions, nose, mouth, eyes, eyebrows, jawline, real skin texture, skin tone, long brown hair, natural asymmetries, and overall visual identity exclusively from the reference photo, without idealization, beauty enhancement, artificial smoothing, or aesthetic modification.  The life-size woman looks downward at the miniature with a slightly confused and amused expression: softly furrowed eyebrows and a subtly open mouth. She wears an oversized {argument name="shirt color" default="gray"} t-shirt with a colorful {argument name="shirt graphic" default="SpongeBob"} print, reproduced with absolute fidelity: loose fit, realistic fabric behavior, visible micro-texture, natural folds, detailed seams, and a crisp, accurate SpongeBob graphic. Her right hand is highly detailed and photorealistic, firmly holding the top of the miniature figure’s head.  The miniature figure is suspended in the air in the center-left of the frame. She is the same woman from the reference photo on a reduced scale, with identical facial features, hair, skin tone, and identity, but rendered with cartoonish proportions: an oversized head and very small body. She wears the exact same oversized gray SpongeBob t-shirt, perfectly identical in color, print, and design. Her expression is exaggerated and caricatured, showing terror or rage: mouth wide open screaming, bulging eyes, and deeply furrowed brows.  Lighting is dramatic and cinematic: a soft, diffused key light from the front-left creating gentle highlights and shadows, with a subtle rim light on the right side of the life-size woman to define her silhouette. The background is dark, neutral, and lightly textured, keeping full focus on the subjects.  Ultra-high micro-detail in skin pores, hair strands, fabric fibers, seams, and materials. Strong contrast between extreme photorealism and controlled caricature, while never losing the original identity or clothing accuracy.
```

## Photorealistic Portrait of a Nurse in a Modern Hospital

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Eye-level close-up portrait of an attractive blonde female nurse in her mid-20s, fair and even-toned skin with natural texture, light professional makeup with soft blush, subtle eyeliner, and natural lip color. She has a slight confident smirk, calm expressive eyes looking directly into the camera, creating a natural and engaging connection with the viewer. Her blonde hair is tied back in a neat ponytail, with a few loose stray strands around her temples and forehead for realism.
She is wearing a pale green short-sleeve scrub uniform, clean and professional, gently form-fitting without exaggeration, with tasteful neckline detail. Her posture is relaxed and confident, shoulders slightly back, hands clasped behind her back (not visible in frame but implied by posture).
The camera is positioned exactly at eye level, straight-on angle, close framing from upper chest to just above the head, emphasizing facial features and expression. No tilt or distortion. Natural perspective, realistic proportions.
Background shows a modern, clean hospital hallway with white and soft pastel tones, fluorescent ceiling lights forming soft bokeh highlights. Medical signage and corridor details are blurred using shallow depth of field to keep full attention on the subject.
Lighting is cinematic yet realistic: soft key light illuminating the face evenly, gentle highlights on cheekbones and hair, subtle shadows for depth. Photorealistic skin detail, sharp focus on eyes, high resolution, cinematic color grading, professional photography style, 85mm lens look, f/1.8 depth of field, ultra-realistic, sharp, clean, modern.
```

## Commercial Lifestyle Photograph with Garment Preservation Prompt

> Fotogerçekçi, minimal fotoğraf üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "task_configuration": {
    "type": "GENERATE",
    "sub_type": "commercial_lifestyle_photograph",
    "reference_logic": "STRICT_GARMENT_PRESERVATION_FROM_INPUT",
    "aesthetic": "high_end_fashion_campaign",
    "output_quality": "high_resolution_photorealistic"
  },
  "subject_definition": {
    "identity": {
      "demographic": "white American female model",
      "physique": "fit",
      "appearance": "beautiful, naturally styled"
    },
    "skin_and_features": {
      "realism_rule": "macro_level_human_realism; NO artificial smoothing or filtering",
      "texture_details": [
        "visible natural pores",
        "light blemishes and imperfections",
        "soft expression lines around eyes/mouth",
        "light freckles across nose/cheeks",
        "natural skin highlights and subsurface scattering"
      ],
      "makeup": "minimal, natural or bare skin look"
    },
    "attire_constraints": {
      "source": "garment_from_input_reference_image",
      "preservation_rules": [
        "exact color dye and pattern",
        "exact fabric weave and texture",
        "exact thread stitching details",
        "exact fit, drape, and silhouette on the body"
      ],
      "modification_permission": "NONE"
    },
    "pose": {
      "framing": "full_body_standing",
      "style": "natural, relaxed, confident",
      "orientation": "facing camera to showcase garment front"
    }
  },
  "environment_definition": {
    "location_type": "outdoor_urban_sidewalk",
    "specific_context": "outside a stylish cafe or artisan building facade",
    "contextual_logic": "architecture and decor must visually complement the style of the reference clothing",
    "atmosphere": "elevated, authentic city life, cinematic quality",
    "background_elements": [
      "textured building materials (brick, stone, wood)",
      "cafe seating or planter boxes",
      "pavement textures"
    ]
  },
  "composition_and_layout": {
    "camera_principles": [
      "commercial fashion standards",
      "golden ratio alignment of subject",
      "product-centered focus",
      "grid alignment"
    ],
    "framing_scale": "wide full shot (head to toe)",
    "spatial_margins": {
      "top_margin": "generous clear space above head for potential typography/cropping",
      "side_margins": "balanced clear space",
      "bottom_margin": "clear space below feet"
    }
  },
  "lighting_and_optics": {
    "source": "natural daylight",
    "quality": "soft, diffused sunlight or open shade",
    "color_temperature": "warm undertones",
    "shadows": "clean, natural falloff defining form without harshness"
  },
  "constraints_and_prohibitions": {
    "must_not_render": [
      "airbrushed skin",
      "plastic textures",
      "studio backdrop",
      "altered clothing design",
      "overly posed look"
    ]
  }
}
```

## Elegant Three-Quarter Portrait with Identity Lock

> Lüks portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
    "subject": {
        "skin": "hyper-detailed realistic skin:1.3, visible pores, fair smooth complexion, subtle neutral-warm undertones, natural skin texture, light natural glow on collarbones and shoulders, very faint natural flush on cheeks",
        "facial_features": {
            "core_face": "Use the same face from the reference image without changing facial features"
        },
        "hair": "extremely long straight black hair, silky and glossy, center-parted, hair cascading smoothly over shoulders and down to lower back, slight natural movement",
        "body_figure": {
            "figure_type": "slender delicate hourglass figure:1.1, graceful feminine silhouette",
            "chest": "moderate bust, natural gentle cleavage accentuated by strapless structured bodice",
            "waist_and_hips": "slim defined waist, smooth transition to softly flared hips",
            "legs": "long slim legs, elegant proportion, partially visible below knee-length hem"
        },
        "position_and_proportion": {
            "framing": "three-quarter to almost full-body portrait, subject occupies approximately 80-85% of frame height",
            "composition_rule": "slightly off-center composition with subject leaning gently against wall on left side of frame, creating natural diagonal flow",
            "main_focus": "overall elegant silhouette, delicate dress texture and layering, face and upper body as primary focus"
        }
    },
    "pose_and_action": {
        "body_pose": "standing relaxed against wall, weight mostly on left leg, right leg slightly bent and crossed in front, natural gentle S-curve posture",
        "arms": "hands delicately clasped together in front of lower abdomen, fingers lightly interlocked, showing natural tension and softness",
        "head_position": "facing camera directly with slight downward tilt, soft and feminine expression",
        "weight_distribution": "natural body weight on back leg, relaxed shoulders, subtle forward hip tilt creating elegant curve"
    },
    "apparel_and_materials": {
        "dress": "luxury strapless mini cocktail dress, soft {argument name="dress color" default="champagne beige"} color, multi-layered design: fitted ruched satin-like bodice with subtle vertical pleating, voluminous tulle skirt with multiple sheer layers, ruffled tulle hem with fluffy textured frills, delicate gathered detailing throughout skirt",
        "shoes": "not clearly visible (likely nude or neutral heels)",
        "accessories": "slim silver ring on left hand, minimal jewelry overall"
    },
    "scene_and_environment": {
        "location": "modern luxury hotel/apartment corridor",
        "background": "rich dark brown wood-paneled walls with vertical paneling, warm matte finish, clean minimalist high-end interior",
        "details": "recessed ceiling lighting, subtle wall shadows, d"
    }
}
```

## Recontextualized Backpack Espresso Machine Concept Prompt

> Fotogerçekçi, minimal görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
BAGEL LABS

Recontextualized Everyday Object Series

OBJECT CATEGORY

Travel / Utility Hybrid (formerly Barware & Kitchen → recontextualized for mobility)

CHOSEN OBJECT

A backpack-integrated espresso machine and coffee cup —
an instantly recognizable travel object reimagined as a luxury, transparent, technological artifact.

THE CONCEPT

Recontextualize a backpack as a portable coffee ritual system.

A fully transparent, precision-engineered glass backpack houses a complete espresso machine inside its structure. The internal systems—hot water circulation, pressure chambers, grinder, bean hopper, extraction pathway, and embedded circuitry—are fully visible through the optical glass shell.

The backpack is not worn.
It stands upright on a minimal pedestal, presented as an object.

A glass coffee cup docks into a recessed port at the lower front of the backpack, where fresh espresso is actively pouring mid-flow. The moment is frozen at peak precision: mobility meets ritual, technology meets calm.

MATERIALS & FINISH
BACKPACK BODY

Precision-molded optical glass shell, subtle {argument name="glass tint" default="green-tinted"} transparency

Architectural rigidity, engineered thickness

Backpack silhouette remains recognizable: shoulder straps, spine curve, base structure — all rendered in transparent or neutral technical materials

INTERNAL COMPONENTS (VISIBLE)

Hot water tubes and pressure lines in brushed titanium and warm grey

Coffee bean hopper visible at the upper spine, filled with realistic roasted beans

Grinding and extraction mechanisms exposed, clean, symmetrical, and highly engineered

Internal layout reads like a mechanical blueprint in 3D space

CIRCUITRY (STRUCTURAL, NOT DECORATIVE)

Embedded PC-style circuitry integrated into the internal frame

Circuit paths in restrained BAGEL LABS orange

Supporting elements in graphite and titanium tones

Circuits behave like a nervous system—logical, physical, purposeful

No glow, no LEDs, no sci-fi effects

STRAPS & ERGONOMICS

Shoulder straps in translucent technical polymer or matte titanium structure

Strap attachment points are mechanical, exposed, and precise

No fabric, no padding, no softness — engineered luxury only

COFFEE CUP

Matching optical glass cup with weighted base

Minimalist silhouette

Subtle BAGEL LABS logomark engraved near the base

Cup positioned directly beneath the extraction port, receiving coffee mid-pour

BRAND INTEGRATION

BAGEL LABS logomark engraved into the glass backpack body (rear or side plane)

Matching etched mark on the cup

No stickers, no printed logos, no surface graphics

ACTION / MOMENT

Espresso is actively flowing from the backpack-integrated machine into the glass cup

Liquid motion captured mid-stream

Realistic crema formation and color gradient visible through glass

Motion feels intentional, controlled, and engineered

PRESENTATION (NO PA
```

## Clothing Item Cut-Out Sticker Prompt

> Moda çekimi üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Collect each clothing item worn by the girl in the first photo and place them on top of the same photo as flat, cut-out stickers. Keep every piece neatly outlined like a collage sticker. Next to each stickered clothing item, write its name in a soft pencil-style handwritten label, creating an aesthetic fashion-notebook look.
```

## Winter Full Hourglass Portrait with Puffer Jacket Prompt

> Fotogerçekçi portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "subject": {
    "description": "Beautiful young Chinese female with fair skin and long, straight natural dark hair (dark brown to black). She has an athletic full hourglass figure. She is wearing a tight white ribbed bodysuit that is high-cut at the hips, revealing the natural curve of her hips. She wears low-rise white sweatpants positioned below the waist. A white puffer jacket is worn open and draped loosely off her shoulders. She has large, white fluffy earmuffs on her head.",
    "anatomy_and_proportions": {
      "bust": "Prominent, full, and heavy bust volume appearing naturally affected by gravity. Visual mass is significant and projects forward. Subtle fabric tension is visible through the ribbed material, without artificial lifting.",
      "body_type": "Athletic full hourglass physique with visible muscle tone and soft tissue realism. High hips with natural body curvature.",
      "skin": "Fair, clear East Asian skin tone with realistic texture and subtle pores. Not airbrushed or plastic."
    }
  },
  "pose": {
    "stance": "Standing facing directly forward towards the camera. Weight distributed evenly.",
    "arms": "Arms relaxed by her sides, slightly pushed outward by the bulk of the puffer jacket.",
    "head": "Head straight, face forward, gaze locked directly on the viewer.",
    "expression": "Neutral to slightly pouty expression, calm and composed.",
    "orientation": "Frontal view, no rotation."
  },
  "environment": {
    "setting": "Outdoor winter scene with heavy snow coverage.",
    "background_elements": [
      "A rustic wooden log cabin with snow on the roof visible on the left side.",
      "Tall pine trees covered in snow in the background.",
      "White snow covering the ground.",
      "Cold winter atmosphere."
    ]
  },
  "camera": {
    "shot_type": "Medium shot, capturing from the mid-thighs up.",
    "angle": "Eye-level, straight on.",
    "focal_length": "50mm to 85mm portrait lens.",
    "depth_of_field": "Slight bokeh on the background trees and cabin, while keeping environmental context legible.",
    "framing": "Subject centered horizontally within a vertical frame.",
    "perspective": "Natural perspective, no wide-angle distortion."
  },
  "lighting": {
    "type": "Natural overcast daylight.",
    "quality": "Soft, diffuse, and even lighting with no harsh facial shadows.",
    "direction": "Global illumination consistent with a cloudy snowy day.",
    "tone": "Cool winter tones with bright white reflections from surrounding snow."
  },
  "mood_and_expression": {
    "mood": "Chill, wintery, cozy yet confident.",
    "expression": "Direct, calm, self-assured."
  },
  "style_and_realism": {
    "style": "Raw photorealism, phone camera aesthetic.",
    "rendering": "High fidelity, unpolished realism capturing distinct material textures such as ribbed fabric, puffer jacket material, faux fur earmuffs, and natural human skin.",
    "fidelity": "Physics-based rendering of "
  }
}
```

## Modern Lifestyle Mirror Selfie Prompt

> Fotogerçekçi, minimal selfie fotoğrafı üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_type": "descriptive_image_generation",
  "image_ratio": "2:3",
  "subject": {
    "gender": "Female",
    "age_range": "early 20s",
    "hair": "Long dark brown hair tied in a high ponytail",
    "accessories": "White fabric headband",
    "skin_tone": "Fair to light-medium",
    "expression": "Soft confident expression, subtle smile",
    "pose": "Standing with one foot propped on a stool, body slightly angled, holding a {argument name="smartphone color" default="pink"} smartphone for a mirror selfie"
  },
  "attire": {
    "top": "White halter-style crop top",
    "bottom": "Short brown micro mini skirt",
    "hosiery": "White thigh-high stockings with lace trim",
    "footwear": "White pointed-toe high heels"
  },
  "props": {
    "phone": "Pink smartphone",
    "furniture": "Light wood stool"
  },
  "environment": {
    "location": "Bright minimalist indoor room",
    "flooring": "Light wood flooring",
    "background_elements": [
      "Full-length mirror",
      "Large green potted plant",
      "Neutral walls"
    ]
  },
  "lighting": {
    "type": "Soft natural daylight",
    "quality": "Even, diffused, flattering"
  },
  "camera": {
    "shot_type": "Full-body mirror selfie",
    "angle": "Eye-level",
    "focus": "Sharp focus on subject, clean background"
  },
  "style": {
    "aesthetic": "Modern, clean, lifestyle fashion photography",
    "realism": "High realism, photorealistic",
    "quality": "Ultra-detailed, high resolution"
  },
  "negative_prompts": [
    "face distortion",
    "extra limbs",
    "blurry image",
    "low resolution",
    "overexposed lighting",
    "unnatural body proportions",
    "AI artifacts"
  ]
}
```

## Glamorous New Year's Eve Fashion Shoot

> Lüks, stüdyo ışıklı moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_data": {
    "subject": {
      "description": "A beautiful young women.",
      "expression": "Soft smile, looking directly at the camera.",
      "pose": "Seated in an elegant posture, one hand gently touching the chin/jawline, the other hand resting on the thigh, legs angled with crossed ankles."
    },
    "attire": {
      "clothing": "A sparkling silver sequined jumpsuit with spaghetti straps, fitted trousers.",
      "outerwear": "A large, luxurious white faux fur coat draped loosely off the shoulders.",
      "shoes": "Silver metallic strappy high-heeled sandals.",
      "accessories": "Gold wristwatch on the left wrist."
    },
    "environment": {
      "background": "Solid vibrant {argument name="background color" default="red"} studio backdrop.",
      "decor_top": "Silver foil helium balloons spelling out '{argument name="year" default="2026"}' hanging centered at the top.",
      "decor_ground": "Two silver disco balls placed on the floor (one on the left, one on the right), red rectangular confetti scattered across the red floor."
    },
    "technical_details": {
      "lighting": "Professional studio lighting, softbox illumination, bright and even, no harsh shadows.",
      "style": "Commercial fashion photography, New Year's Eve celebration theme, glamorous, festive, high-definition, 8k resolution.",
      "shot_type": "Full body shot, eye-level angle."
    },
    "negative_prompt": "blurry, low resolution, bad anatomy, distorted text, wrong year, dark, gloomy, illustration, painting, cartoon, extra limbs, closed eyes."
  }
}
```

## Timeless Interior Fashion Portrait Prompt

> Minimal moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "render_goal": "Timeless interior fashion portrait",
  "subject": {
    "pose": "female standing beside a grand piano",
    "expression": "gentle composed smile"
  },
  "wardrobe": "matte silk gown in {argument name="gown color" default="soft charcoal"}",
  "environment": {
    "location": "private music room",
    "props": "polished wood, low warm lighting"
  }
}
```

## Nighttime Lifestyle Couple Portrait with Direct Flash Prompt

> Portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{ "image_type": "photograph", "genre": "nighttime lifestyle portrait", "composition": { "framing": "medium-full shot", "orientation": "vertical", "subjects_position": "two subjects centered, standing closely side by side with bodies touching", "camera_angle": "eye-level", "pose": "intimate and relaxed; female subject embracing male subject at chest and waist", "cropping": "cropped slightly below knees", "depth_of_field": "shallow to moderate; subjects in focus, background fades into darkness" }, "subjects": [ { "gender_presentation": "female", "approximate_age": "young adult", "build": "slim", "facial_features": "long wavy dark brown hair, softly contoured cheeks, defined eyebrows, natural makeup with glossy lips", "expression": "calm, subtle smile", "gaze": "looking directly at camera", "clothing": { "type": "fitted sleeveless dress", "pattern": "{argument name="dress pattern" default="bold abstract psychedelic swirl pattern"}", "colors": [ "red", "blue", "green", "orange", "white", "black" ], "fit": "body-hugging, ankle-length" }, "accessories": { "jewelry": "bracelet, ring", "nails": "long, red polished nails" } }, { "gender_presentation": "male", "approximate_age": "young adult", "build": "average to athletic", "facial_features": "curly dark hair, light stubble, soft jawline", "expression": "neutral to slight smile", "gaze": "looking directly at camera", "clothing": { "top": "white lightweight linen button-up shirt, partially unbuttoned", "bottom": "light beige or off-white linen pants", "style": "resort casual, relaxed" }, "accessories": { "wristwear": "dark bracelet", "handheld_object": "short glass tumbler with dark beverage" } } ], "interaction": { "relationship_cues": "romantic, affectionate", "body_language": "close embrace, relaxed shoulders, physical contact at torso and waist" }, "environment": { "setting": "outdoor nighttime location", "background": "dark foliage and greenery", "visibility": "background mostly obscured by darkness", "ground": "grass lawn", "context": "evening social event or party" }, "lighting": { "type": "direct on-camera flash", "key_light": "strong frontal flash", "fill": "minimal ambient light", "color_temperature": "neutral flash with warm skin tones", "shadows": "hard falloff into dark background, minimal shadow detail behind subjects", "skin_tone_rendering": "bright, smooth, slightly reflective highlights" }, "color_palette": { "dominant_colors": [ "black", "white", "green" ], "accent_colors": [ "red", "blue", "orange" ], "contrast_level": "high due to flash against dark background", "overall_mood": "romantic, stylish, intimate" }, "technical_details": { "camera_type": "smartphone or consumer digital camera", "lens_effect": "standard focal length", "focus": "sharp focus on subjects", "exposure": "subjects slightly overexposed relative to background", "noise": "low on subjects, minimal visible grain", "flash_usage": "enabled and dominant" }, "stylistic_characte
```

## Photorealistic Travel Portrait with Identity Lock

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "type": "image_generation_prompt",
  "aspect_ratio": "3:4",
  "style": "photorealistic travel portrait, cinematic daylight",
  "identity_preservation": {
    "use_reference_image": true,
    "strict_identity_lock": true,
    "alter_face": false,
    "alter_features": false,
    "notes": "Preserve the subject’s face, hair, and natural features exactly as in the reference image."
  },
  "subject": {
    "gender": "female",
    "pose": {
      "body": "standing by a riverside railing",
      "orientation": "body slightly angled toward the river",
      "head": "turned to face the camera"
    },
    "expression": "natural, calm, soft smile",
    "appearance": {
      "hair": "long, loose, naturally wavy",
      "wardrobe": "black long coat, elegant and minimal"
    }
  },
  "environment": {
    "location": "{argument name="location" default="London riverside promenade"}",
    "landmarks": [
      "Tower Bridge clearly visible",
      "River Thames",
      "modern London skyline in the distance"
    ],
    "time_of_day": "clear daytime",
    "weather": "sunny with blue sky"
  },
  "lighting": {
    "type": "natural daylight",
    "direction": "side and front sunlight",
    "effects": [
      "soft shadows",
      "natural highlights on hair and coat",
      "clear architectural detail"
    ]
  },
  "camera": {
    "shot_type": "medium-full shot",
    "angle": "eye-level",
    "focus": "sharp focus on subject",
    "depth_of_field": "moderate, background slightly softened",
    "quality": "HD / ultra-clear"
  },
  "quality": {
    "resolution": "high definition",
    "realism": "photorealistic",
    "detail_level": "high detail in architecture, water, and textures"
  },
  "constraints": [
    "Do not change facial features",
    "Do not alter clothing style",
    "No text, logos, or watermarks",
    "No artificial filters",
    "No distortion of landmarks"
  ],
  "output_goal": "Create an HD, photorealistic image of the same woman at Tower Bridge, keeping the original setting and outfit, but with her head turned to look directly at the camera in natural daylight."
}
```

## Cinematic Wet Hair Portrait Prompt

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A cinematic low-key portrait of a young woman with wet, tousled dark hair framing her face, water droplets on her skin, intense {argument name="eye color" default="green"} eyes staring directly into the camera, dramatic moody lighting with warm rim light from behind and soft shadows across her face, shallow depth of field, ultra-realistic skin texture, 85mm lens look, f1.8, dark background, film still aesthetic, high contrast, emotional, atmospheric, photorealistic, 8k detail
```

## Luxurious Perfume Campaign Editorial Prompt

> Sinematik, lüks fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Luxurious perfume campaign editorial, dynamic 4-panel grid composition, 9:16 aspect ratio.

BACKGROUND: Deep burgundy foundation - rich wine ({argument name="background color" default="#3F0D19"}) as dominant canvas, alternating with ruby panels (#672232), strategic blocks of velvet plum (#2C0911) creating subtle tonal depth.
LAYOUT: Asymmetric editorial grid - full-bleed hero shot commanding 60% of canvas, detail images in varying sizes, intentional contrast between negative space and illuminated product details.
FASHION IMAGES: Cinematic glamour styling - a {argument name="subject ethnicity" default="Korean"} woman emerging from shadow, butterfly lighting revealing curves and product details - Hourglass figure with luminous skin, crimson silk gown with lace details, dewy skin, glossy lips, seductive gaze, shot on Canon EOS R5 with 85mm f/1.2 lens, Rembrandt lighting, dramatic shadows.
TYPOGRAPHY: Elegant contrast - collection title "{argument name="collection title" default="SCARLET NIGHT"}" in refined rose gold (#B76E79) serif with subtle metallic sheen (Bodoni style), product names in warm ivory (#F8F0E3).
COLOR STORY: Strictly burgundy and rose gold - burgundy absorbs, rose gold illuminates.
Style: Gucci glamour, Dior drama, cinematic luxury, mystery as sophistication, rose gold as accent.
FOOTER: Refined rose gold line above, "ROUGE & OR COLLECTION" in small elegant rose gold capitals on dark background. 

Style keywords: premium fragrance, Korean beauty, cinematic editorial, sensual, opulent. A stylish handwritten signature Willy is elegantly and small letters placed at the Bottom Right corner.
```

## Gourmet Cake Editorial Hero Prompt

> Minimal, lüks fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Appetizing food editorial landing page hero, featuring a captivating {argument name="subject ethnicity" default="Eurasian"} woman, sensual and glamorous, showcasing a vertical multi-layered gourmet cake visualization. The cake is constructed as seven miniature luxury food scenes, each representing a different cuisine and dining style. The layers include a French patisserie display under soft studio lighting, a Japanese sushi bar with intricate plating, an Italian trattoria with rustic ingredients, a Nordic minimalist breakfast, a vibrant Mexican street food stall, a traditional Korean royal banquet, and a dark luxury chocolate dessert bar. Each scene is labeled with cuisine type, dish name, and styling notes in elegant typography, designed like edible jewelry pieces. The backdrop features soft Rembrandt lighting with a subtle vignette, creating a dreamy, editorial atmosphere. Shot with Canon EOS R5, 100mm macro, shallow depth of field creating creamy bokeh. The composition includes subtle pairing suggestions floating as holographic elements - {argument name="pairing 1" default="champagne for French"}, sake for Japanese. The entire setup resembles a luxury food boutique display, perfect for social media sharing, combining high culinary precision with seductive sophistication and cutting-edge aesthetic appeal. The woman wears a figure-hugging chocolate gown and pearl necklace. Color palette: Warm Earth Tones (Mocha, Sienna, Umber, Gold) transitioning to Cool Pastels & Whites (Vanilla, Cream, Ivory). A stylish handwritten signature Willy is elegantly and small letters placed at the Bottom Right corner.. A stylish handwritten signature Willy is elegantly and small letters placed at the Bottom Right corner
```

## Ultra-Realistic Wildlife Photography with Cheetah Cub

> Fotogerçekçi, sinematik hayvan görseli üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Ultra-realistic wildlife photography scene: An elegant woman in a minimal earthy-toned wrap dress with thin straps, lying flat on the grassy ground while holding a professional DSLR camera with a large telephoto lens, intently focusing on wildlife. A playful cheetah cub sits on her shoulder, curiously gazing into the distance. Golden hour natural light bathes the African savannah background, with cinematic depth of field, vibrant colors, and 8K ultra-detailed realism,4:5 image ratio.
```

## High-Fashion Editorial Portrait in Pink and Black

> Minimal, retro moda çekimi üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Use the same face from the reference image without changing facial features 

{
  "subject": {
    "description": "A glamorous western woman with long, voluminous, wavy strawberry blonde hair",
    "pose": "Elegant crouching or squatting pose, one hand gracefully touching the chin, looking directly at the camera with a neutral, sophisticated expression",
    "features": "Fair skin, winged eyeliner, soft pink matte lipstick, defined facial structure"
  },
  "fashion_and_apparel": {
    "outerwear": "Oversized, structured {argument name="outerwear color" default="pink"} wool trench coat or blazer draped over the shoulders",
    "inner_wear": "Black satin or silk bodysuit with a scoop neckline and sheer corset detailing at the waist",
    "accessories": [
      "Opera-length {argument name="gloves color" default="pink"} satin gloves",
      "Gold vintage-style chunky button earrings"
    ],
    "footwear": "Classic black pointed-toe stiletto pumps"
  },
  "composition_and_setting": {
    "background": "Minimalist, solid light pink or off-white studio backdrop",
    "framing": "Full body shot, centered composition",
    "perspective": "Eye-level or slightly low angle to emphasize the pose and silhouette"
  },
  "lighting_and_aesthetic": {
    "style": "High-fashion editorial, noir-chic, timeless glamour",
    "lighting": "Spotlight effect creating a circular halo on the background behind the head; soft directional key light from the front-top to create subtle shadows and highlight fabric textures",
    "color_palette": "Monochromatic black and grey with warm accents from hair and skin tones"
  },
  "technical_details": {
    "camera_feel": "Shot on 85mm lens, sharp focus on subject, soft fall-off on background, high resolution, clean studio photography"
  }
}
```

## All-White Athletic Celebrity Grid Prompt

> Fotogerçekçi, minimal kolaj üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_type": "Ultra Photorealistic 2x2 Grid Collage",
  "format": {
    "layout": "2x2 grid split screen",
    "aspect_ratio": "9:16",
    "panel_count": 4
  },
  "art_style": {
    "aesthetic": "High-end lifestyle photography, 'clean girl' aesthetic, paparazzi style, celebrity street style",
    "visual_tone": "Bright, airy, organic, healthy, candid"
  },
  "environment": {
    "location": "Upscale outdoor resort walkway or modern garden patio",
    "architecture": "Modern white structural pergola/beams overhead, sleek concrete planters",
    "flooring": "Grey rectangular stone paving tiles",
    "foliage": "Lush green manicured bushes, trees, and vines in the background",
    "weather": "Sunny summer day"
  },
  "lighting": {
    "type": "Natural daylight",
    "quality": "Soft diffused sunlight filtered through pergola, creating gentle shadows (dappled light), bright high-key lighting",
    "direction": "Overhead/Global illumination"
  },
  "global_styling": {
    "outfit": "Matching all-white athletic set",
    "garments": [
      "White ribbed cropped sports bra/tank top with scoop neck",
      "White high-waisted fitted biker shorts"
    ],
    "footwear": "Clean white chunky sneakers with white crew socks",
    "accessories": "Small black minimalist shoulder bag (worn on shoulder)"
  },
  "subjects_breakdown": {
    "panel_1_top_left": {
      "subject_likeness": "Resembling {argument name="subject 1" default="Sadie Sink"}",
      "hair": "Long, wavy strawberry blonde/ginger hair, center part",
      "pose": "Standing facing forward, right hand at side, left hand holding drink",
      "expression": "Soft subtle smile, looking at camera"
    },
    "panel_2_top_right": {
      "subject_likeness": "Resembling {argument name="subject 2" default="Sydney Sweeney"}",
      "hair": "Long straight blonde hair",
      "pose": "Leaning back against a concrete planter wall, one leg slightly bent",
      "action": "Sipping from the straw of the drink",
      "expression": "Relaxed, candid"
    },
    "panel_3_bottom_left": {
      "subject_likeness": "Resembling Ana De Armas",
      "hair": "Medium-Short blonde hair, loose",
      "pose": "Walking forward towards camera, arms relaxed",
      "action": "Holding drink in left hand",
      "expression": "Happy, bright smile"
    },
    "panel_4_bottom_right": {
      "subject_likeness": "Resembling Billie Eilish",
      "hair": "Bleached blonde shag/wolf cut with layers and bangs",
      "pose": "Deep squat/crouch pose (street style)",
      "action": "Holding drink with both hands near knees",
      "expression": "Neutral, cool, looking slightly upward/away"
    }
  },
  "props": {
    "item": "Iced matcha latte or green smoothie",
    "details": "Clear plastic takeaway cup with lid and straw, bright green liquid"
  },
  "camera_settings": {
    "camera": "Sony A7R IV or Canon EOS R5",
    "lens": "35mm (for full body environmental context) or 50mm",
    "aperture": "f/2.8 to f/4
```

## Photorealistic Vietnamese Afternoon Tea Scene

> Fotogerçekçi, sinematik sahne üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Shot on Canon EOS R5, 50mm f/1.2 lens, elegant afternoon tea scene in a bright sunroom, Vietnamese woman's hands pouring green tea from a celadon teapot with a crane motif into a matching teacup, visible steam rising, three-tiered glass cake stand displaying matcha scones with yuzu zest and mochi fruit tarts on top tier and dragon fruit finger sandwiches on bottom tier, sesame cookies on saucer, white orchid arrangement in ceramic vase, matching green tea set, marble table with silk napkin, open sliding doors showing vivid tropical garden with lanterns bokeh, bright pendant lamp illuminating background, comfortable rattan chair with silk pillow, refined cozy atmosphere, diffused ambient lighting, photorealistic food photography, shallow depth of field, cinematic composition, serene aesthetic, golden hour indoor lighting.. A stylish handwritten signature Willy is elegantly and small letters placed at the Bottom Right corner
```

## High-End Fashion Lookbook Photograph Prompt (Outdoor)

> Fotogerçekçi, minimal moda çekimi üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "task_configuration": {
    "type": "GENERATE",
    "sub_type": "commercial_lifestyle_photograph",
    "reference_logic": "STRICT_GARMENT_PRESERVATION_FROM_INPUT",
    "aesthetic": "high_end_fashion_campaign_lookbook",
    "output_quality": "high_resolution_photorealistic"
  },
  "subject_definition": {
    "identity": {
      "demographic": "{argument name="demographic" default="white American female"}",
      "physique": "fit",
      "appearance": "beautiful, naturally styled"
    },
    "skin_and_features": {
      "realism_rule": "macro_level_human_realism; NO artificial smoothing or filtering",
      "texture_details": [
        "visible natural pores",
        "light blemishes and imperfections",
        "soft expression lines around eyes/mouth",
        "light freckles across nose/cheeks",
        "natural skin highlights and subsurface scattering"
      ],
      "makeup": "minimal, natural "
    },
    "attire_constraints": {
      "source": "garment_from_input_reference_image",
      "preservation_rules": [
        "exact color dye and pattern",
        "exact fabric weave and texture",
        "exact thread stitching details",
        "exact fit, drape, and silhouette on the body"
      ],
      "modification_permission": "NONE"
    },
    "pose": {
      "framing": "full_body_standing",
      "style": "natural, relaxed, confident",
      "orientation": "facing camera to showcase garment front"
    }
  },
  "environment_definition": {
    "location_type": "{argument name="location type" default="cinematic_outdoor_setting"}",
    "contextual_logic": "must locate an upscale, natural environment that thematically complements the specific style of the reference clothing (e.g., curated urban garden, textured architectural promenade, or coastal path)",
    "atmosphere": "elevated, serene, authentic daylight",
    "background_blur": "moderate bokeh to keep focus on subject"
  },
  "composition_and_layout": {
    "camera_principles": [
      "commercial fashion standards",
      "golden ratio alignment of subject",
      "product-centered focus"
    ],
    "framing_scale": "wide full shot",
    "spatial_margins": {
      "top_margin": "generous clear space above head for potential typography/cropping",
      "side_margins": "balanced clear space",
      "bottom_margin": "clear space below feet"
    }
  },
  "lighting_and_optics": {
    "source": "natural daylight",
    "quality": "soft, diffused sunlight or open shade",
    "color_temperature": "warm undertones",
    "shadows": "clean, natural falloff defining form without harshness"
  },
  "constraints_and_prohibitions": {
    "must_not_render": [
      "airbrushed skin",
      "plastic textures",
      "studio backdrop",
      "altered clothing design",
      "overly posed look"
    ]
  }
}
```

## Rooftop Terrace Fashion Shot Prompt

> Fotogerçekçi, sinematik moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt": {
    "subject_details": {
      "description": "young woman with long {argument name="hair color" default="honey blonde"} wavy hair",
      "outfit": "fitted black ribbed halter-neck mini dress, backless design",
      "footwear": "black suede high-heeled sandals with ankle straps",
      "accessories": "small black leather shoulder bag with thin strap",
      "pose": "full body profile shot, leaning gently against a glass balcony railing, looking back over shoulder towards camera, legs crossed at ankles",
      "expression": "soft confident gaze, slight smile"
    },
    "environment": {
      "location": "modern high-rise rooftop terrace",
      "foreground": "glass safety railing with metal fixtures, grey tiled flooring",
      "background": "dense urban city skyline, skyscrapers in distance, blurred depth of field"
    },
    "lighting": {
      "type": "bright natural daylight",
      "direction": "soft sunlight illuminating face and hair",
      "atmosphere": "clean, airy, cinematic urban lighting"
    },
    "technical_settings": {
      "style": "photorealistic, raw photo, 8k uhd",
      "camera_effects": "bokeh background, sharp focus on subject, high shutter speed",
      "quality_tags": "masterpiece, best quality, ultra detailed skin texture, realistic fabric texture",
      "aspect_ratio": "vertical 9:16"
    }
  }
}
```

## Ultra-Realistic Cinematic Beverage Product Photography

> Fotogerçekçi, sinematik ürün fotoğrafı üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Ultra-realistic cinematic beverage product photography of a vibrant red aluminum juice can captured from a dramatic top-down three-quarter angle, the can lying diagonally on its side as if just knocked over, with the opening facing toward the camera and a burst of clear liquid splashing outward in a sweeping arc across the frame; the can features bold white “Juice” typography and strawberry illustrations, partially wet with condensation and splash residue; glossy liquid spreads across a reflective surface below, forming dynamic ripples and elongated reflections that lead the eye through the composition; fresh ripe strawberries—whole, sliced, and halved—are scattered asymmetrically around the can, some resting in the liquid pool, others frozen mid-air as if tossed, with varying scale and depth for cinematic layering; background is a smooth coral-to-rose gradient studio backdrop viewed at an angle, enhancing depth and motion; lighting is dramatic cinematic lighting with a strong side key light creating sharp highlights on the can rim and liquid splash, rim lighting separating strawberries from the background, and deep soft shadows adding contrast and mood; color palette is bold and saturated with strawberry red, crimson liquid, fresh green leaves, and warm pink tones; composition is dynamic and off-center with diagonal energy, shallow depth of field isolating the can while foreground splashes remain crisp and background elements softly fall off; mood is energetic, high-impact, and cinematic, evoking premium blockbuster-style beverage advertising with hyper-realistic fluid dynamics, ultra-detailed textures, dramatic contrast, and 8K ultra-high-definition realism.
```

## Punk-Couture Red Carpet Portrait Prompt (Sydney Sweeney Likeness)

> Fotogerçekçi portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "structured_prompt": {
    "shot_type": "Medium shot, red carpet celebrity photography, high-fashion editorial portrait",
    "subject_description": {
      "demographics": "Young female celebrity, early 20s, resemblance to {argument name="celebrity likeness" default="Sydney Sweeney"}",
      "physique": "Fit, slender figure, fair skin tone",
      "facial_features": "Soft almond-shaped blue eyes, rosy cheeks, soft pink lips, gentle expression"
    },
    "hair_and_makeup": {
      "hair_style": "Chin-length textured blonde bob, wavy and tousled, middle part, soft highlights",
      "makeup_look": "Fresh-faced glam, glowing skin, defined lashes, nude-pink lipstick, subtle blush"
    },
    "apparel": {
      "outfit_style": "Punk-couture, grunge-glam, Vivienne Westwood inspired aesthetic",
      "top_details": "Structured corset bodice in purple and black tartan plaid, multiple black leather buckle straps across the chest, silver hardware, silver gothic cross charm attached to center strap, ruffled neckline",
      "bottom_details": "Voluminous mini skirt with jagged handkerchief hem, mixed purple plaid and solid black fabric, purple satin bows, black lace tulle underlay/trim",
      "accessories": "Delicate diamond tennis necklace, silver rings, small stud earrings"
    },
    "pose_and_framing": {
      "pose": "Standing facing forward, hands resting gently on the upper thighs/skirt, confident but relaxed posture",
      "framing": "Waist-up to knee-up crop, centered composition"
    },
    "environment_and_lighting": {
      "background": "Solid matte {argument name="background color" default="black"} studio backdrop",
      "lighting_style": "Direct flash photography, high-contrast celebrity event lighting, sharp shadows, evenly lit subject"
    },
    "technical_specs": {
      "camera": "Canon EOS R5",
      "lens": "85mm portrait lens",
      "resolution": "8k, ultra-photorealistic, highly detailed textures",
      "render_style": "Unreal Engine 5, Octane Render, sharp focus, magazine quality"
    }
  }
}
```

## K-Drama Romantic Lakeside Embrace Prompt

> Sinematik manzara üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A romantic Asian couple in an intimate embrace at a scenic lakeside terrace, tall handsome Korean man with short black hair styled up, wearing black henley long-sleeve shirt and black pants, looking down lovingly at the woman, beautiful Korean woman with long brown hair, wearing {argument name="cardigan color" default="lavender purple"} fuzzy mohair cardigan over floral print dress, looking up at him with adoring smile, his arm around her waist, her hands on his chest, wooden railing in foreground, stunning Swiss lake scenery with misty mountains and green meadows in background, soft overcast natural lighting, K-drama romantic scene aesthetic, cinematic composition, shallow depth of field with bokeh background, warm emotional atmosphere, film still quality, 85mm portrait lens, natural color grading.
```

## High-Contrast Black and White Fashion Photography

> Minimal moda çekimi üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Black-and-white fashion photo of a man seated on a simple metal stool in a white studio. He wears a black t-shirt, black trousers, and black boots. One leg is extended straight toward the camera with the boot sole dominating the foreground, the other leg bent. Hands rest loosely on thighs, torso relaxed, low-angle wide-lens perspective.

Image 2:- High-contrast black-and-white studio photo of a man seated on the floor wearing a black sweater, black trousers, and black leather ankle boots. Legs are bent and open toward the camera, with one boot sole prominently facing the lens. Upper body slightly reclined, calm expres sion. Clean white background, dramatic low-angle composition. Don't change the face. (Use the attached image)
```

## Harsh Flash Fashion Portrait in Flower Field Prompt

> Moda çekimi üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Use this photo attached to create a striking outdoor fashion portrait set in a vibrant flower field during daylight, captured with a digital camera using a harsh flash. The camera angle is low and slightly tilted upward, intensifying the scene's energy and drama. The subject has long, loose, dark brown wavy hair cascading over a voluminous, soft, shaggy {argument name="coat color" default="lavender"} faux fur coat that drapes naturally over the body. Surrounding the subject are large, colorful poppies in {argument name="flower colors" default="yellow, pink, and orange"}, some in the foreground and others in the background, creating an immersive field-of-flowers effect. The sky is clear and blue, providing a crisp, contrasting backdrop. The mood is bold, editorial, and whimsical, making the vibrant colors of the outfit and flowers pop starkly against the serene sky. The overall composition should evoke a playful yet high-fashion atmosphere with a hint of surrealism, emphasizing texture and color through the use of direct flash photography.
```

## Modern Lifestyle Portrait with Strict Identity Lock

> Fotogerçekçi, minimal portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "type": "image_generation_prompt",
  "language": "en",
  "aspect_ratio": "3:4",
  "style": "contemporary lifestyle photography, clean modern aesthetic",
  "identity_preservation": {
    "use_reference_image": true,
    "strict_identity_lock": true,
    "alter_face": false,
    "alter_features": false,
    "notes": "Use the uploaded reference image. Preserve 100% of the face, facial structure, skin texture, proportions, and natural expression exactly as provided."
  },
  "environment": {
    "location": "modern indoor space",
    "elements": [
      "light marble countertop",
      "polished concrete (cement) wall in the background"
    ],
    "atmosphere": "clean, modern, relaxed"
  },
  "composition": {
    "shot_type": "medium shot",
    "angle": "slight side angle",
    "pose": "relaxed, leaning casually against the marble counter",
    "gaze": "looking toward the camera with a natural smile"
  },
  "subject": {
    "gender": "female",
    "expression": "natural, joyful smile",
    "pose_details": {
      "body_position": "standing and leaning lightly on the counter",
      "hands": "holding a transparent glass with a {argument name="beverage color" default="green"} beverage"
    },
    "wardrobe": {
      "top": {
        "description": "white full-length shirt",
        "fit": "comfortable and modest",
        "coverage": "fully covers the belly and waist, not cropped, opaque fabric"
      },
      "bottom": {
        "description": "high-waisted, wide-leg {argument name="jeans color" default="blue"} jeans"
      }
    },
    "accessories": [
      "gold earrings",
      "gold bracelet"
    ]
  },
  "lighting": {
    "type": "soft and balanced indoor lighting",
    "effect": "highlights the clean environment and the subject’s cheerful expression without harsh shadows"
  },
  "camera": {
    "style": "DSLR full-frame",
    "lens": "35mm f/2.0",
    "focus": "sharp focus on the subject with gentle background softness",
    "look": "professional lifestyle photography"
  },
  "quality": {
    "resolution": "high resolution",
    "realism": "photorealistic",
    "details": "natural skin texture, realistic fabric and material textures"
  },
  "constraints": [
    "Do not alter the face or facial features",
    "No belly or midriff visible",
    "No transparent clothing",
    "No artificial filters",
    "No text, logos, or watermarks",
    "No distorted anatomy"
  ],
  "output_goal": "Create a photorealistic, modern indoor lifestyle portrait of a woman using her exact face from the reference image, wearing a full white shirt that fully covers the belly, in a clean contemporary setting with a relaxed and joyful mood."
}
```

## Luxury Fashion Editorial Staircase Collage Prompt

> Minimal, lüks moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "scene": {
    "location": "modern indoor staircase",
    "environment": "light marble steps, white walls, stainless steel handrails",
    "lighting": "direct on-camera flash with soft ambient fill, clean shadows",
    "time_of_day": "evening",
    "set_style": "minimal, upscale residential interior"
  },
  "subject": {
    "description": "fashion model posing on staircase",
    "hair": "long brown hair in loose waves, center part",
    "makeup": "glam evening makeup, bronzed complexion, defined eyes, glossy lips",
    "expression": "confident, composed, editorial gaze",
    "poses": [
      "seated on steps with legs crossed, chin resting on hand",
      "standing sideways on stairs looking back at camera",
      "seated upright with relaxed smile",
      "standing with one hand in hair, body angled"
    ]
  },
  "wardrobe_and_accessories": {
    "outfit": "fitted {argument name="dress color" default="brown"} mini dress",
    "shoes": "black open-toe heels",
    "bag": "black designer shoulder bag",
    "jewelry": [
      "gold wristwatch",
      "bracelet",
      "rings"
    ]
  },
  "composition": {
    "layout": "four-image collage",
    "framing": [
      "three-quarter body shot",
      "full-body shot",
      "seated portrait",
      "standing portrait"
    ],
    "camera_angle": "eye level to slightly above",
    "focus": "sharp subject, neutral background",
    "aesthetic": "luxury fashion editorial, Instagram-ready"
  },
  "camera": {
    "lens": "35mm",
    "aperture": "f/2.8",
    "iso": 400,
    "shutter_speed": "1/60",
    "flash": "on-camera flash"
  },
  "style_keywords": [
    "modern luxury",
    "evening fashion",
    "editorial photoshoot",
    "minimal interior",
    "high-end lifestyle"
  ]
}
```

## Luxury Fashion Editorial Collage on Modern Staircase

> Minimal, lüks moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "scene": {
    "location": "modern indoor staircase",
    "environment": "light marble steps, white walls, stainless steel handrails",
    "lighting": "direct on-camera flash with soft ambient fill, clean shadows",
    "time_of_day": "evening",
    "set_style": "minimal, upscale residential interior"
  },
  "subject": {
    "description": "fashion model posing on staircase",
    "hair": "long brown hair in loose waves, center part",
    "makeup": "glam evening makeup, bronzed complexion, defined eyes, glossy lips",
    "expression": "confident, composed, editorial gaze",
    "poses": [
      "seated on steps with legs crossed, chin resting on hand",
      "standing sideways on stairs looking back at camera",
      "seated upright with relaxed smile",
      "standing with one hand in hair, body angled"
    ]
  },
  "wardrobe_and_accessories": {
    "outfit": "fitted brown mini dress",
    "shoes": "black open-toe heels",
    "bag": "black designer shoulder bag",
    "jewelry": [
      "gold wristwatch",
      "bracelet",
      "rings"
    ]
  },
  "composition": {
    "layout": "four-image collage",
    "framing": [
      "three-quarter body shot",
      "full-body shot",
      "seated portrait",
      "standing portrait"
    ],
    "camera_angle": "eye level to slightly above",
    "focus": "sharp subject, neutral background",
    "aesthetic": "luxury fashion editorial, Instagram-ready"
  },
  "camera": {
    "lens": "35mm",
    "aperture": "f/2.8",
    "iso": 400,
    "shutter_speed": "1/60",
    "flash": "on-camera flash"
  },
  "style_keywords": [
    "modern luxury",
    "evening fashion",
    "editorial photoshoot",
    "minimal interior",
    "high-end lifestyle"
  ]
}
```

## Ultra-Realistic Winter Fashion Portrait in Norway

> Fotogerçekçi, sinematik moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "Ultra-realistic outdoor winter fashion portrait of a young woman crouching in fresh snow. She is wearing a fitted short red latex long-sleeve mini dress with V deep neckline paired with fur snow brown boots. Her makeup is soft and natural. She has long, wavy blonde hair flowing naturally and wear glasses. One finger is gently touching her lips, giving a playful yet thoughtful expression. The background features snow-covered pine trees with a foggy winter atmosphere and a enchanting cabin. Overcast natural lighting creates soft shadows. Shallow depth of field isolates the subject with a cinematic composition. High detail, sharp focus, Instagram aesthetic, 85mm lens look, soft contrast, and cold color tones dominate the scene.",
  
  "style": "ultra-realistic, cinematic, winter fashion",
  "environment": "outdoor, snowy forest, foggy winter atmosphere",
  "lighting": "overcast natural light, soft shadows",
  "camera": {
    "lens": "85mm",
    "depth_of_field": "shallow",
    "focus": "sharp"
  },
  "color_palette": "cold tones, soft contrast",
  "quality": "high detail, ultra realistic, instagram aesthetic",
  "aspect_ratio": "4:5"
}
```

## Consistent Product Photography for Dog Chews (3 Scenes)

> Ürün fotoğrafı üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
<prompt_1>
Close-up lifestyle photography, human hand offering golden brown dog chew to eager dog, white supplement jar with orange label softly blurred in background. Warm indoor setting, natural window light creating soft glow. Intimate bonding moment, shallow depth of field on treat and dog's face, warm orange and cream tones.
</prompt_1>

<prompt_2>
Lifestyle pet photography, happy dog sitting in sunny backyard grass, white supplement jar with orange label placed beside orange bowl filled with golden chews. Golden hour sunlight, warm natural tones. Healthy active lifestyle feel, shallow depth of field, authentic outdoor moment.
</prompt_2>

<prompt_3>
Lifestyle photography, hands unboxing delivery package revealing white supplement jar with orange label, excited dog sniffing curiously nearby. Kitchen counter setting, natural daylight. Authentic unboxing moment, warm tones, shallow depth of field on product reveal.
</prompt_3>
```

## Kyaraben (Character Bento Box) Generation Prompt

> Karakter görseli üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
[Character Setting Part]
(Please rewrite this part for the character you want to draw.)
{argument name="character setting" default="Brown hair, short twin tails, red eyes, slightly pointed teeth (giza teeth)."}

[Fixed Part]
High-quality food photograph of Japanese "Kyaraben" (Character Bento Box).
Vertical aspect ratio.

Composition:
A cute bento box is placed on a tablecloth, photographed from directly above in a flat lay composition.

Main Character Representation:
The face of the character described in the [Character Setting Part] above is placed to occupy the front half of the bento box.
The character must be represented using real "bento ingredients," not food samples or illustrations.
The skin texture should resemble rice or thin omelet, the lines should resemble nori (seaweed), and decorations should have the texture of ingredients like cheese or ham.

Side Dish Arrangement:
Typical and colorful bento side dishes are packed tightly around the character's head and in the back space.

Glossy meatballs or hamburger patties

Vibrant green broccoli or edamame

Red octopus-shaped wieners

Boiled eggs or tamagoyaki (rolled omelet)

Decorative picks (leaf or flower shapes)

Environment and Lighting:
The background is a bright tablecloth in pastel colors like light blue or pink, with polka dots or checks.
Natural light shines in, giving the food a delicious sheen and soft shadows.
Overall, the saturation is high, creating an appetizing, cute, and pop atmosphere.
```

## Biomorphic Art and Realism AI Woman Prompt

> Fotogerçekçi, sinematik kadın figürlü görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "style": "Biomorphic Art + Realism",
  "mood": "Confident, Empowered, Unique",
  "prompt": "/imagine prompt: A powerful and self-confident AI woman with a fierce direct gaze, wearing an avant-garde 2026 trend outfit featuring structural biomorphic silhouettes, sculptural liquid-chrome details, vibrant {argument name="color 1" default="solar-orange"} and deep {argument name="color 2" default="emerald teal"} fabrics, intricate organic textures, bold power-dressing pose, hyper-realistic skin with subtle pearlescent sheen, vivid saturated colors, minimalist futuristic marble hall background, 8k, photorealistic, masterpiece, sharp focus, cinematic studio lighting, shot on 85mm lens, --ar 4:5 --v 6.0 --stylize 300"
}
```

## Candid Golden Hour Coffee Shop Portrait

> Sinematik, fütüristik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A high-quality photo of {argument name="influencer name" default="Taylor"}, an influencer with vibrant ginger hair and heavy freckles, Sitting relaxed at a wooden table, holding a coffee cup with both hands, looking away candidly. Location: Cozy urban coffee shop, blurred background with neon sign. Lighting: Golden hour, soft warm sunlight coming from side. Shot: Eye-level, shallow depth of field (f/1.8), shot on film, kodak portra 400, soft lighting, depth of field. Style: cinematic, high-fashion, candid lifestyle, effortless chic, expensive, cozy, urban, morning routine, warm. Features: heavy natural freckles, high cheekbones, soft nose.
```

## Deep Focus Winter Lifestyle Photo in a Ski Gondola

> Minimal fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "meta": {
    "project": "Ski_Gondola_Egirl_Flux_V4.2",
    "target_engine": "Flux.1 [dev] / Nano Banana Pro",
    "version": "4.2.0 (Everything in Focus - f/11)",
    "created_at": "2025-12-18T15:35:00Z"
  },
  "engine_configuration": {
    "model": {
      "base": "flux1-dev.safetensors",
      "quantization": "fp8 / nf4",
      "vae": "ae.safetensors"
    },
    "lora_slots": [
      {
        "name": "Realism_LoRA_v2 (Optional)",
        "strength": 0.5,
        "note": "Enhances porcelain skin tone, nylon textures, and snow reflections."
      }
    ],
    "sampling": {
      "sampler_name": "euler",
      "scheduler": "simple",
      "steps": 28,
      "guidance_scale": 2.5,
      "shift": 1.0
    },
    "dimensions": {
      "width": 1024,
      "height": 1536,
      "aspect_ratio": "2:3",
      "megapixel_class": "1.5MP"
    }
  },
  "prompt_construction": {
    "narrative_layer": {
      "style": "Winter Lifestyle / Travel Photography",
      "instruction": "Capture a sharp, high-contrast shot inside a ski gondola, balancing the interior subject with the bright snowy mountain view outside.",
      "subject_flow": "A pale young woman with black wolf-cut hair wearing a white puffer jacket sitting in a cable car, touching her hair."
    },
    "texture_layer": {
      "skin_physics": "pale porcelain skin, glossy lips, dramatic e-girl eyeliner, smooth finish",
      "fabric_physics": "shiny nylon texture of white puffer jacket, technical matte fabric of black ski pants, reflective lens of ski goggles",
      "environment_physics": "SHARP DETAILS ON BACKGROUND: clear glass window, white snow texture on mountains, dark green pine trees, blue sky"
    },
    "camera_physics": {
      "lens_imperfections": "high contrast, sharp daylight, slight reflection on glass",
      "focus": "DEEP DEPTH OF FIELD (f/11) - NO BLUR. The woman, the gondola interior, and the distant snowy mountains are all sharp.",
      "settings": "Sony A7R V, 35mm Lens, 1/1000s, ISO 100 (Bright Snow Daylight)"
    },
    "color_grading": {
      "white_balance": "Cool Daylight (Blue Sky/White Snow dominance)",
      "shadows": "Deep, defined shadows inside the cabin",
      "highlights": "Bright, crisp highlights on snow and jacket"
    }
  },
  "final_prompt_string": "A candid raw lifestyle photograph shot on Sony A7R V 35mm f/11. Deep depth of field, everything in focus. A young woman (19-25) with pale porcelain skin and shoulder-length black hair with bangs (wolf cut) sitting inside a ski gondola. She wears a shiny white cropped puffer jacket, black ski pants, and black ski goggles on her head. She touches her hair behind her ear and looks at the camera with a calm expression. Dramatic e-girl makeup with winged eyeliner and glossy lips. Bright winter sunlight illuminates her face. Background is sharp and detailed: Through the large glass window, a panoramic view of snowy Alpine mountains, ski tracks, pine trees, and a clear blue sky is"
```

## Luxury Fashion Editorial Collage on Modern Staircase (Duplicate)

> Minimal, lüks moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "scene": {
    "location": "modern indoor staircase",
    "environment": "light marble steps, white walls, stainless steel handrails",
    "lighting": "direct on-camera flash with soft ambient fill, clean shadows",
    "time_of_day": "evening",
    "set_style": "minimal, upscale residential interior"
  },
  "subject": {
    "description": "fashion model posing on staircase",
    "hair": "long brown hair in loose waves, center part",
    "makeup": "glam evening makeup, bronzed complexion, defined eyes, glossy lips",
    "expression": "confident, composed, editorial gaze",
    "poses": [
      "seated on steps with legs crossed, chin resting on hand",
      "standing sideways on stairs looking back at camera",
      "seated upright with relaxed smile",
      "standing with one hand in hair, body angled"
    ]
  },
  "wardrobe_and_accessories": {
    "outfit": "fitted {argument name=\"dress color\" default=\"brown\"} mini dress",
    "shoes": "black open-toe heels",
    "bag": "black designer shoulder bag",
    "jewelry": [
      "gold wristwatch",
      "bracelet",
      "rings"
    ]
  },
  "composition": {
    "layout": "four-image collage",
    "framing": [
      "three-quarter body shot",
      "full-body shot",
      "seated portrait",
      "standing portrait"
    ],
    "camera_angle": "eye level to slightly above",
    "focus": "sharp subject, neutral background",
    "aesthetic": "luxury fashion editorial, Instagram-ready"
  },
  "camera": {
    "lens": "35mm",
    "aperture": "f/2.8",
    "iso": 400,
    "shutter_speed": "1/60",
    "flash": "on-camera flash"
  },
  "style_keywords": [
    "modern luxury",
    "evening fashion",
    "editorial photoshoot",
    "minimal interior",
    "high-end lifestyle"
  ]
}
```

## Minimalist Studio Portrait with High Contrast

> Sinematik, minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A minimalist studio portrait of a man standing front-facing against a solid vibrant yellow background. He is wearing a black beanie, matte black sunglasses, and a black face mask covering his nose and mouth, creating a mysterious anonymous look. He has on a black padded winter jacket zipped up fully. The lighting is dramatic and directional, with strong contrast and soft shadows, emphasizing texture in the jacket and clean facial contours. Ultra-sharp focus, high contrast, modern fashion editorial style, cinematic lighting, symmetrical composition, professional studio photography, 4K realism.
```

## Luxury Furniture Product Photography

> Minimal, lüks ürün fotoğrafı üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{argument name="furniture piece" default="[FURNITURE PIECE]"} {argument name="color or feature" default="[Color / Feature]"} in minimalist room, late afternoon sun streaming through large windows, long shadows across floor, warm and cool tone interplay, architectural photography, serene atmosphere, lived-in luxury.
```

## Candid Celebrity Snapshot Portrait at a Gala

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_configuration": {
    "type": "photorealistic_portrait",
    "quality_tier": "8k_ultra_hd",
    "aspect_ratio": "9:16",
    "style_intent": "candid celebrity snapshot"
  },
  "subject_details": {
    "demographics": "Young woman, early 20s, Caucasian",
    "physique": "Slim, elegant posture",
    "hair": {
      "color": "Dark ash brown",
      "style": "Long, voluminous blowout, loose layers falling over shoulders",
      "texture": "Silky, high sheen, wind-swept movement"
    },
    "face": {
      "expression": "Candid, looking away to the side, slightly parted lips, unaware of the camera",
      "features": "Soft jawline, straight nose, rosy cheeks, natural glam makeup",
      "eyes": "Looking off-camera to the left, caught in the moment"
    }
  },
  "wardrobe_schema": {
    "garment": {
      "type": "Cowl-neck slip dress",
      "color": "Soft white / Ivory",
      "fabric": "Silk or satin, smooth drape",
      "fit": "Relaxed but form-fitting upper body"
    },
    "key_details": {
      "straps": "Thick braided gold chain shoulder straps",
      "accessories": "Minimal, focus on the dress hardware"
    }
  },
  "environment_context": {
    "setting": "Crowded high-end event or gala",
    "background": "Blurred figures of other people, indistinct faces, soft neutral bokeh",
    "depth": "Shallow depth of field, sharp focus on subject only"
  },
  "lighting_parameters": {
    "type": "Soft diffused event lighting",
    "direction": "Front-left illumination",
    "mood": "Cinematic, soft contrast, natural skin tones",
    "shadows": "Gentle soft shadows defining the collarbone and neck"
  },
  "technical_specifications": {
    "camera": "Sony A7R IV or similar full-frame mirrorless",
    "lens": "85mm f/1.4 portrait lens",
    "resolution": "Highest, vertically oriented",
    "rendering": "Unreal Engine 5 level realism, ray tracing, textural clarity"
  }
}
```

## Fujifilm Editorial Portrait Grid with Strict Identity Lock

> Fotogerçekçi portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "generation_request": {
    "meta_data": {
      "tool": "NanoBanana Pro",
      "task_type": "photoreal_editorial_movement_grid_fujifilm_identity_lock",
      "version": "v1.1_FUJI_EDITORIAL_3X3_GRID_IDENTITY_1TO1_EN",
      "priority": "highest"
    },
    "references": {
      "reference_image_1": {
        "source": "UPLOAD_REFERENCE_IMAGE (REQUIRED)",
        "purpose": "MAIN_SUBJECT_IDENTITY_LOCK_PLUS_STYLE",
        "strict_lock": true,
        "preserve_face_identity": true,
        "preserve_facial_proportions": true,
        "preserve_eye_shape_nose_lips_jawline": true,
        "preserve_skin_tone": true,
        "no_beautify_no_face_morph": true,
        "no_age_shift": true
      }
    },
    "identity_rules": {
      "preserve_identity": true,
      "identity_lock_strength": 0.995,
      "face_similarity_priority": "MAX",
      "no_identity_blending": true,
      "no_face_swap_artifacts": true,
      "keep_same_subject_across_all_frames": true,
      "same_face_every_frame": true
    },
    "output_settings": {
      "aspect_ratio": "1:1",
      "resolution_target": "ultra_high_res",
      "render_style": "ultra_photoreal_editorial_fashion",
      "sharpness": "soft_but_detailed",
      "film_grain": "natural_fine_film_grain",
      "color_grade": "fujifilm_classic_neg_warm",
      "dynamic_range": "medium_high",
      "skin_tone": "warm_natural"
    },
    "camera": {
      "camera_brand": "Fujifilm",
      "camera_model": "Fujifilm X-T5",
      "lens": "Fujinon XF 35mm f/1.4",
      "aperture": "f/2.0",
      "shutter_speed": "1/500",
      "iso": 500,
      "white_balance": "daylight_warm",
      "film_simulation": "Classic Negative",
      "focus_mode": "continuous_af",
      "focus_priority": "eyes",
      "note": "prioritize face sharpness while keeping a gentle editorial softness"
    },
    "global_scene": {
      "setting": "minimal warm studio with beige / sand backdrop",
      "lighting": {
        "key_light": "large soft window light from one side",
        "fill_light": "very subtle ambient fill",
        "shadow_style": "soft but defined shadows, visible depth on collarbones and jawline",
        "contrast": "gentle cinematic contrast",
        "highlights": "controlled, no clipping"
      },
      "mood": "sensual, free, editorial, intimate, movement-focused"
    },
    "subject": {
      "type": "human",
      "description": "use the exact same person as the reference image; face must match 1:1 with maximum similarity",
      "wardrobe": {
        "top": "white ribbed tank or crop top, slightly worn texture",
        "bottom": "loose light-wash denim jeans, relaxed fit",
        "styling_rules": "no logos, minimal accessories, timeless clean styling"
      },
      "hair": "keep hair length and overall vibe consistent with reference; allow natural motion",
      "makeup": "natural clean makeup, no glam transformation",
      "hands_and_nails": "natural nails only, no polish"
    },
    "grid_co
```

## Recontextualized Glass Espresso Machine Product Shot

> Minimal, lüks ürün fotoğrafı üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
BAGEL LABS.
Act as a creative director curating a wide-ranging, eclectic collection of “recontextualized everyday objects.”

DIVERSE OBJECT SELECTION (MANDATORY VARIETY):
Randomly select ONE object from these distinct categories to ensure diversity:
Analog Office & Desk:
Sport & Leisure:
Barware & Kitchen:
Utility & Tools:
Grooming:
Travel:

SELECTED CATEGORY:
Barware & Kitchen

CHOSEN OBJECT:
A coffee machine and coffee cup — instantly recognizable, reimagined as a luxury technological artifact.

THE CONCEPT:
Recontextualize the everyday coffee machine as a transparent, high-precision object of engineered beauty.  
A fully glass espresso machine reveals its internal systems: hot water circulation, pressure chambers, coffee bean hopper, grinding mechanism, and extraction pathway. Integrated computer circuitry runs through the machine like a nervous system, visually linking ritual, data, and energy.

Fresh coffee is actively pouring from the machine into a matching glass cup, captured mid-flow. The moment feels frozen, precise, and intentional—ritual meets technology.

MATERIALS & FINISH:
- COFFEE MACHINE BODY:
  Precision-molded optical glass with subtle green-tinted transparency. Internal structure is fully visible and meticulously organized.
- INTERNAL COMPONENTS:
  - Hot water tubes and pressure lines clearly visible, rendered in brushed titanium and warm grey.
  - Coffee bean chamber visible at the top with realistic roasted beans.
  - Grinding and extraction mechanisms exposed, engineered and clean.
- CIRCUITRY:
  Integrated PC-style circuitry embedded within the machine’s internal architecture.
  - Circuit paths in muted industrial orange.
  - Supporting components in graphite and titanium tones.
  Circuits are physical and structural, not glowing or decorative.
- COFFEE CUP:
  Matching optical glass cup with weighted base and refined silhouette.
  Subtle BAGEL LABS logomark engraved near the base.
- BRAND INTEGRATION:
  BAGEL LABS logomark engraved into the glass body of the machine (side or rear plane), and subtly etched on the cup.
  No stickers. No printed logos.

ACTION / MOMENT:
Coffee is visibly flowing from the machine into the glass cup.
Liquid motion is realistic and smooth.
Crema and color gradient are visible through the glass, emphasizing transparency and material depth.

PRESENTATION (NO BOXES):
The coffee machine and cup stand fully exposed on a minimal pedestal or surface.
No packaging, no housing, no covers.
All components are visible by design.

PHOTOGRAPHY & LIGHTING:
Style: High-end product editorial (Wallpaper* / Dezeen).
Lighting: Soft, studio high-key lighting with carefully controlled reflections to highlight glass thickness, liquid motion, and internal depth. No harsh shadows.
Background: Clean, seamless light grey or white cyclorama.

COLOR & GRADING:
Primary tones: transparent glass with subtle green tint, warm greys, titanium neutrals.
Accent: restrained
```

## Cinematic Lifestyle Portrait in a Luxury Car

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "structured_prompt": {
    "medium": "Ultra-realistic cinematic lifestyle portrait, editorial photography, 8k resolution.",
    "subject_identity": "Adult woman (21+), 1:1 identity preservation, natural facial structure, realistic skin texture with visible pores, micro-texture, tiny capillaries, and natural unevenness. No smoothing.",
    "hair": "Long hair, precise center part, voluminous roots, glossy healthy texture, soft movement.",
    "makeup": "Bright editorial baby-face aesthetic, straight defined brows, light brown eyeshadow, clean lifted winged eyeliner, long separated lashes, soft pink blush high on cheeks and across nose, subtle wet highlight, glossy rose-pink gradient lips (softly overlined).",
    "outfit": "Tailored outfit based on reference, tasteful neckline emphasis, no jewelry.",
    "pose_and_action": "Seated in back seat of car, body angled open to camera, relaxed confident posture. One hand lifting a single pale pink rose to face, flower touching nose/lips. Head tilted back, soft teasing smile, intimate direct eye contact.",
    "environment": "Luxury car interior, black leather seats with visible stitching, dark window background indicating evening/night.",
    "lighting": "Soft warm flash mixed with subtle ambient car lighting, gentle highlights on collarbones/lips/nose tip, minimal shadows, seductive nighttime mood.",
    "camera_settings": "Close-up to medium shot, slight low angle, shallow depth of field, sharp focus on eyes/face."
  },
  "combined_prompt_string": "Ultra-realistic cinematic lifestyle portrait of an adult woman seated in a luxury car back seat, nighttime. 1:1 identity preservation, realistic skin texture with visible pores. Hair is long with a precise center part and glossy volume. Makeup features winged eyeliner, high pink blush, and glossy gradient rose-pink lips. Pose: body angled towards camera, confident and relaxed, holding a single pale pink rose to her nose and lips, head tilted back with a teasing smile and intimate eye contact. Outfit: tailored and elegant. Lighting: soft warm flash, ambient low-light, highlights on collarbones and face. Background: Black leather interior, dark window. Shot from a low angle, shallow depth of field, 8k, editorial style.",
  "negative_prompt": "Face changes, different identity, symmetry correction, beauty filters, over-retouching, plastic skin, CGI, 3D render, doll face, anime style, explicit nudity, exaggerated glam, harsh contouring, heavy eyeliner, jewelry, earrings, necklace, extra flowers, messy hair, daylight exterior, bright sun, wide angle, distorted hands."
}
```

## Pixar-Level Commercial Scene: Teddy Bear in a Soda Can

> Sinematik, fütüristik hayvan görseli üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A cute, cinematic brand fantasy scene featuring a fluffy white teddy bear mascot emerging from a chilled soda Coca-Cola can, holding a colorful striped straw.

The can is placed inside a glowing refrigerator filled with neatly stacked glass soda bottles. Soft neon lighting, pastel reflections, condensation droplets on metal, playful yet premium advertising style. Shallow depth of field, ultra-detailed fur texture, glossy highlights, vibrant red-and-white color pal-ette, whimsical mood, Pixar-level realism, stu-dio-quality lighting, high contrast, square composi-tion, 1080×1080, ultra-HD, commercial brand photog-raphy.
```

## Cinematic Street Photo in Neon Rain

> Sinematik, fütüristik şehir ve sokak sahnesi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "Objective": "Create a cinematic candid street photograph capturing a quiet, emotional moment in a neon-lit city at night",
  "PersonaDetails": {
    "Subject": {
      "Type": "Young woman",
      "Pose": "Standing in a crowded street, turning her head over her shoulder",
      "Gaze": "Looking directly at the camera",
      "Expression": "Calm, introspective, slightly melancholic",
      "Hair": "Long dark hair, gently damp from rain",
      "Wardrobe": {
        "Outerwear": "Soft beige coat"
      }
    }
  },
  "SceneDescription": {
    "Location": "Crowded neon-lit city street at night",
    "Weather": "Light rain",
    "BackgroundElements": [
      "Blurred pedestrians in motion",
      "Glowing neon signs",
      "Colorful city lights",
      "Wet streets with reflective bokeh highlights"
    ],
    "Atmosphere": "Moody, reflective, urban night energy"
  },
  "Composition": {
    "Framing": "Waist-up candid framing",
    "Moment": "Unposed, mid-turn capture",
    "DepthOfField": "Shallow depth of field",
    "Focus": "Sharp subject with soft foreground and background blur"
  },
  "LightingAndColor": {
    "Lighting": "Low-light ambient city illumination",
    "NeonInfluence": "Soft neon spill lighting on subject",
    "ColorGrading": "Teal and orange cinematic grading",
    "SkinTones": "Natural and realistic"
  },
  "EnvironmentalEffects": {
    "Rain": "Visible rain streaks and droplets",
    "Reflections": "Bokeh reflections on wet pavement",
    "Glow": "Subtle neon glow and light bloom"
  },
  "PhotographyStyle": {
    "Genre": "Cinematic street photography",
    "Aesthetic": "Film still realism",
    "LensLook": "85mm lens perspective",
    "CameraConditions": "Low-light night photography",
    "DetailLevel": "Ultra-detailed, photorealistic"
  },
  "Mood": {
    "Tone": "Quiet, emotional, melancholic",
    "Energy": "Dreamy yet grounded urban realism"
  },
  "NegativePrompt": [
    "daylight",
    "posed portrait",
    "studio lighting",
    "overexposed highlights",
    "oversaturated neon",
    "cartoon",
    "anime",
    "blurry subject"
  ],
  "ResponseFormat": {
    "Type": "Single image",
    "Orientation": "Portrait",
    "AspectRatio": "2:3"
  }
}
```

## Surrealist Diptych of Sesame and Almond Oil Landscapes

> Lüks manzara üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "composition": {
    "layout": "Dual-panel vertical diptych",
    "symmetry": "Mirror-image structural composition with contrasting color palettes",
    "perspective": "High-angle, whimsical landscape with a central focal bottle",
    "central_focal_point": "An oversized, elegant glass bottle positioned in the upper center of each panel"
  },
  "left_panel": {
    "theme": "Warmth, Harvest, Golden Sesame",
    "title_text": "SESAME SILK",
    "color_palette": ["Amber", "Golden Brown", "Bronze", "Deep Ochre", "Sunset Orange"],
    "elements": {
      "liquid_source": "A crown of golden sesame seeds pouring thick, amber-colored oil into the bottle",
      "landscape": "Rolling hills of toasted grains and autumn-toned foliage",
      "river": "A winding river of viscous, golden oil flowing from the base of the bottle",
      "flora_and_fauna": ["Sliced avocados", "Whole coconuts", "Scattered sesame seeds", "Small blue wildflowers for accent"],
      "human_activity": "Tiny stylized figures in traditional garments harvesting, boating on the oil river, and interacting with giant seeds"
    }
  },
  "right_panel": {
    "theme": "Freshness, Vitality, Almond Ambrosia",
    "title_text": "ALMOND AMBROSIA",
    "color_palette": ["Emerald Green", "Sky Blue", "Pale Gold", "Deep Purple", "Teal"],
    "elements": {
      "liquid_source": "A crown of purple grapes and almonds pouring creamy white almond milk into the bottle",
      "landscape": "Lush, vibrant tropical forest with dense green canopy and flowering vines",
      "river": "A winding, sparkling blue water river flowing from the base of the bottle",
      "flora_and_fauna": ["Clusters of purple grapes", "Sliced avocados", "Coconuts", "Lush green leaves", "Blue forget-me-not flowers"],
      "human_activity": "Tiny figures rowing wooden boats, swimming, and gathering fruit along the riverbanks"
    }
  },
  "artistic_style": {
    "genre": "Surrealist Illustration / Storybook Fantasy",
    "technique": "Detailed digital painting with soft, atmospheric lighting and glowing highlights",
    "influences": ["Maxfield Parrish for lighting", "Folk art for character design", "Commercial beverage advertisement art"],
    "details": "Intricate textures on seeds and leaves, soft volumetric glow behind the bottles, and a sense of scale-distortion (miniature people vs. giant fruit)"
  }
}
```

## Ultra-Realistic Cinematic Portrait with Identity Lock

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt": {
    "reference_image": "uploaded face reference",
    "style": "Ultra-realistic cinematic lifestyle portrait",
    "subject": {
      "identity": {
        "description": "Adult woman (21+), strict 1:1 identity preservation from reference image.",
        "details": "Exact facial structure, proportions, eye shape and color, lips, nose, natural asymmetry, skin tone, and moles. No face morphing, beautification, or AI changes."
      },
      "pose": "Seated in the back seat, body turned openly toward the camera, shoulders angled, posture relaxed and confident. Head slightly tilted back. One hand gently lifts a single pale pink rose, softly touching nose and lips.",
      "expression": "Soft teasing smile, subtly flirtatious but elegant. Eyes look directly into the camera with an intimate, self-assured presence."
    },
    "outfit": {
      "source": "Strictly from the reference image.",
      "styling": "Tasteful emphasis on the neckline through pose and lighting only. No explicit nudity."
    },
    "hair": {
      "style": "Long hair with a precise center part.",
      "texture": "Noticeably fuller volume, soft lift at the roots. Smooth, glossy, healthy with gentle movement and visible individual strands."
    },
    "makeup": {
      "style": "Bright editorial baby-face aesthetic with high-fashion polish. Fresh, youthful, luminous, not heavy glam.",
      "details": {
        "brows": "Softly straight, clearly defined.",
        "eyes": "Light brown/taupe eyeshadow base, clean lifted eyeliner with an elegant visible wing, long separated upper lashes.",
        "blush": "Soft pink placed high on the cheeks and lightly across the nose bridge.",
        "highlight": "Subtle wet highlight on cheekbones, nose tip, cupid’s bow, and inner eye corners.",
        "lips": "Glossy rose-pink gradient, softly overlined in the center, full and juicy."
      }
    },
    "skin": "Ultra-realistic human skin with visible pores, micro-texture, tiny capillaries, and natural unevenness. Soft healthy sheen only. No blur, smoothing, plastic effect, or beauty filters.",
    "accessories": {
      "items": ["One long-stem pale pink rose with green leaves"],
      "excluded": ["No jewelry"]
    },
    "environment": {
      "location": "Luxury car interior.",
      "details": "Black leather seats, visible headrest stitching. Dark window background suggesting evening or nighttime."
    },
    "lighting": "Soft warm flash combined with subtle ambient car lighting. Gentle highlights on collarbones, upper chest, and lips. Minimal shadows. Cozy, seductive nighttime mood without harsh contrast.",
    "camera": {
      "shot_type": "Close-up to medium portrait.",
      "angle": "Slightly lower camera angle.",
      "focus": "Shallow depth of field, sharp focus on the face.",
      "quality": "Natural proportions, ultra-realistic photography, cinematic editorial luxury lifestyle feel. No filters, no AI-art look.",
      "aspect_r"
    }
  }
```

## Hyper-Realistic Wet Look Close-Up Portrait

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "structured_prompt": {
    "shot_style": "Ultra-photorealistic close-up portrait, Hyper-realistic editorial photography, raw style, ultra-detailed, 8k resolution, Vogue/Harper’s Bazaar professional aesthetic, perfectly balanced composition.",
    "subject": "A world-class supermodel-level young woman.",
    "facial_structure": "Perfectly symmetrical facial structure, high cheekbones, sharp jawline, elegant straight nose, full natural lips.",
    "eyes": "Mesmerizing green-hazel eyes with deep clarity, realistic reflections, and captivating gaze.",
    "hair": "Dark blonde wet hair naturally clinging to face and neck.",
    "skin_and_texture": "Flawless skin with visible pores and subtle texture. Tiny, delicate water droplets evenly scattered across the face, glistening naturally and attractively, adding high-fashion wet beauty effect. Subtle sheen of sweat enhances realism. Soft, moist lips with natural texture.",
    "lighting": "Soft cinematic lighting, cool-toned cinematic lighting, soft shadows.",
    "background": "Light grey and white bokeh background."
  },
  "negative_prompt": {
    "anatomy": "average face, asymmetrical features, flat or round face, bad anatomy, distorted eyes",
    "texture": "plastic/fake skin, heavy makeup, large or messy water droplets, artificial beauty",
    "quality": "low quality, blurry, pixelated, overexposed, harsh shadows, dull or lifeless eyes",
    "style": "cartoon, anime, illustration, 3d render, painting"
  },
  "parameters": {
    "aspect_ratio": "9:16",
    "steps": 50,
    "cfg_scale": 9.5,
    "style": "Photorealistic"
  }
}
```

## High-End Fashion Campaign with Strict Garment Preservation

> Sinematik, lüks moda çekimi üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "task_configuration": {
    "type": "GENERATE",
    "sub_type": "commercial_lifestyle_photograph",
    "reference_logic": "STRICT_GARMENT_PRESERVATION",
    "aesthetic": "high_end_fashion_campaign",
    "output_format": "high_resolution_photograph"
  },
  "subject_definition": {
    "identity": {
      "demographic": "white American female model",
      "physique": "fit",
      "appearance": "beautiful, realistic"
    },
    "skin_and_features": {
      "texture": "realistic human skin, visible pores, light blemishes",
      "details": ["soft expression lines", "light freckles", "natural skin highlights"],
      "makeup": "natural or bare skin look",
      "avoid": ["smoothing", "artificial appearance"]
    },
    "attire_constraints": {
      "source": "input_reference_image_clothing",
      "preservation_rules": [
        "exact color match",
        "exact fabric texture",
        "exact stitching details",
        "exact fit and silhouette"
      ],
      "modification_permission": "NONE"
    },
    "pose": {
      "stance": "standing naturally, full body visible",
      "orientation": "facing camera or slight angle",
      "intent": "showcase clothing fit and style"
    }
  },
  "environment_definition": {
    "location": "{argument name=\"location\" default=\"cinematic outdoor setting\"}",
    "contextual_logic": "complementary to clothing style (e.g., upscale urban street, stylish park, coastal path)",
    "atmosphere": "natural, elevated, real world",
    "elements": ["clean architecture", "natural foliage", "textured ground"]
  },
  "composition_and_layout": {
    "framing_principles": [
      "commercial fashion photography standards",
      "grid alignment",
      "golden ratio composition",
      "product-centered focus"
    ],
    "shot_scale": "full body photograph",
    "margins": {
      "top": "generous margin above head for cropping/text",
      "sides": "clear margin",
      "bottom": "clear margin below feet"
    }
  },
  "lighting_and_optics": {
    "source": "natural daylight",
    "quality": "soft, diffused sunlight or light shade",
    "characteristics": ["clean shadows", "warm undertones", "realistic facial contouring"],
    "focus": "sharp focus on model and garment",
    "depth_of_field": "shallow to medium, slightly blurred background"
  },
  "material_and_texture": {
    "skin_rendering": "photorealistic, raw texture",
    "garment_rendering": "high fidelity to reference material properties",
    "environment_rendering": "realistic outdoor textures"
  }
}
```

## High-Fashion Fantasy Editorial with Floating Petals

> Fotogerçekçi, sinematik moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "render_goal": "High-fashion fantasy editorial",
  "subject": {
    "pose": "female gracefully reaching toward floating rose petals",
    "expression": "serene, enchanting, otherworldly"
  },
  "wardrobe": "translucent silk gown with delicate rose petals growing along the hem and sleeves",
  "environment": {
    "location": "{argument name=\"location\" default=\"grand candlelit hall\"} with dark romantic tones",
    "props": "floating rose petals, soft golden and red light accents, faint magical glow"
  },
  "composition": "centered with cinematic depth, dreamy bokeh, ethereal elegance",
  "style": "ultra-realistic, editorial, 4K quality, high contrast, soft cinematic lighting"
}
```

## Sharing Reference Models and Outfit Prompts

> Görsel üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Model: Model-02
Outfit Prompt: 004
```

## Miniature Diorama of Confused Alien in a Suburban Backyard

> Minimal 3B sahne üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Professional photography, medium-wide shot. A massive, realistic diorama world filling the entire workspace horizon, depicting a cross-section of a suburban backyard where a confused alien is hilariously misusing everyday Earth objects. The structure features a typical wooden fence and garden shed merged with a UFO partially hidden behind bushes (with soft LED underglow). Intricate details include a miniature green alien figurine wearing a flower pot as a hat, attempting to "walk" a vacuum cleaner on a leash like a dog, using a garden hose as a telephone, sitting in a birdbath fully clothed reading a pizza menu upside-down, and trying to plant TV remote controls in soil like seeds. A confused golden retriever figurine watches with head tilted. On the patio, miniature human figures peek through window curtains looking shocked and bewildered. The lawn features misplaced items: umbrella stuck in ground upside-down filled with cereal, lawn chair hanging from tree branch, sprinkler shooting water straight up. The background consists entirely of physical 3D forms, featuring sculpted foam neighboring houses with lights on, clay trees, and a painted evening sky with tiny stars, with absolutely no flat backdrops. A realistic human artisan is positioned in the back-right background, actively working on the scene, using fine tweezers to adjust the tiny vacuum cleaner "leash," grinning widely at the absurdity. Dual-layer workspace lighting combines with warm evening suburban lighting plus soft UFO glow (blue-green LED) to highlight the contrast between normal suburban textures and surreal alien confusion. Compose the scene for a 9:16 vertical aspect ratio with balanced framing and no cropped elements. Ensure all primary subjects, key actions, and facial features remain within a central safe zone, avoiding edge cropping across the selected aspect ratio. If a human creator or artisan is present in the scene, render the person as a realistic individual. Use the uploaded image reference as the exact facial identity of the creator. Maintain consistent facial structure, proportions, and likeness. Do not reinterpret, stylize, or substitute the face.
```

## Wildlife Photographer Mood Board in African Savanna

> Minimal, lüks hayvan görseli üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A design inspiration mood board showcasing the beauty of a wildlife photographer in the African savanna, capturing the majesty of zebras against the sunrise.

FRAME 1 (top-left, large, photo): Korean wildlife photographer in stylish safari outfit, focused on viewfinder, open-top vehicle, zebras in distance. Shot on Sony Alpha 1, long telephoto lens.
FRAME 2 (top-center, color palette): Color swatches: Crimson (#DC143C), Coral (#FF7F50), Gold (#FFD700), Ochre (#C04000), Tan (#F0E68C), Safari beige (#FAF0E6), Olive green (#556B2F).
FRAME 3 (top-right, texture samples): Safari beige linen fabric swatch, weathered acacia bark texture, zebras fur close-up.
FRAME 4 (center-left, font pairing): "Savanna Whispers" in Playfair Display (serif, elegant), subtext in Montserrat (sans-serif, clean).
FRAME 5 (center, zebra silhouette): Striking silhouette of zebras silhouetted against the intense sunrise in pure black (#000000).
FRAME 6 (center-right, acacia tree): Lone acacia tree against the golden sky using rule of thirds.
FRAME 7 (bottom-left, landscape vista): The vast expanse of Masai Mara, ochre (#C04000) to light tan (#F0E68C) grass, weathered rock formations dot the landscape.
FRAME 8 (bottom-center, wildlife): Cheetah perched on a mound, secretary bird, distant gazelles grazing.
FRAME 9 (bottom-right, safari vehicle detail): Close up of rugged Land Cruiser with stylish handwritten signature "Elle" elegantly placed at the bottom right corner in warm savanna gold (#D2691E).
COMPOSITION: Each frame with a tilted photo, tape, and a marker text.
ATMOSPHERE: Magic of the African dawn.

STYLE: Design inspiration board, aesthetic collage, visual reference board, professional photography, high quality, detailed, sharp focus, cinematic, editorial, commercial, well-lit, proper exposure, balanced lighting.. A stylish handwritten signature Willy is elegantly and small letters placed at the Bottom Right corner.
```

## Hyper-Detailed Origami Portrait Sculpture

> Fotogerçekçi, minimal portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Create a hyper-detailed origami-style sculpture of a person, folded entirely from high-quality paper with crisp, precise edges and realistic paper fiber texture.

The origami folds are intricate and geometric, carefully structured to capture the subject’s recognizable facial features, proportions, and expression while remaining true to authentic paper-folding logic.

Use exactly the same color palette as the reference photo — no black tones, no color substitutions.

The figure is placed on a clean studio surface, with soft, natural shadows that ground the sculpture and enhance depth.

Minimalist collectible art aesthetic, premium design object feel.

Ultra-photorealistic rendering, sharp focus, high material realism, subtle highlights on paper creases, no illustration or cartoon style.
Square composition, 1080 × 1080 resolution.
```

## Cityscape Morphology from Material Concepts

> Şehir ve sokak sahnesi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
(Paris, PC) Anchor: [{argument name="location" default="Location"}] :: [{argument name="material concept" default="Material Concept"}]::4
Morphology: Miniature architectural cityscape of [Location], entire skyline constructed via the assemblage of [Material Concept] components, skyscrapers and structures formed from the constituent parts of [Material Concept], thematic structural engineering, hyper-detailed diorama::3
Material Physics: Physical properties of [Material Concept] applied to architecture, [Material Concept] textures replacing concrete and glass, innate material logic of [Material Concept], high-fidelity surface details::3
Illumination: Lighting exhibiting the surface properties of [Material Concept], ambient occlusion, volumetric atmosphere matching the material theme::2
Render Stack: Tilt-shift photography, macro lens, f/2.8, 8k, scale model aesthetic, detailed texture mapping, Unreal Engine 5 render::1
Negative: [Human presence, massive scale, blurry, low resolution, bad geometry, distortions, flat 2D, text, watermark]:: -1
```

## Omikuji (Fortune Slip) Generation Prompt with Character Integration

> Karakter görseli üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
A realistic snapshot photograph of a person's hand holding a single Omikuji (fortune slip) that has just emerged from an "Omikuji Vending Machine" installed on the grounds of a Japanese shrine.

Composition:
- A natural snapshot composition taken from a slightly high angle.
- The Omikuji is prominently displayed in the foreground, with the Omikuji machine itself visible in the background.
- The Omikuji machine has a poster displaying the reference character.
- The background features a shrine atmosphere suitable for Hatsumode (first shrine visit of the New Year) (Torii gate, wood, Shimenawa rope, New Year decorations), slightly arranged to match the world view of the reference image. People in New Year's attire are also visible.
- The character used for the Omikuji machine poster and the illustrations on the Omikuji slip must perfectly mimic the reference image.

◆ Character Name
- If not specified, read the appearance, atmosphere, color, and personality of the reference image and automatically generate a Japanese-style character name with strong humor.

◆ Omikuji Paper (Texture)
- Has a fibrous, Washi paper-like texture, with clear creases from being folded.
- Slightly wrinkled, giving an authentic feel.
- Each area is sectioned off by a Japanese modern and stylish frame that reflects the characteristics of the reference character.
- Natural shadows of the fingers holding the paper are cast, and the light source direction is clear.

◆ Omikuji Title (Generated from Reference Image)
- Generate a title based on the personality, color, and world view of the reference character.
- Printed largely at the top of the paper.
- The font is a Japanese logo style, but the color matches the tone of the reference image.

- Small illustrations or icons of the reference character are placed in 2-3 locations on the Omikuji paper.

◆ Omikuji Content (Standard Format)
- The fortune for the year (must be randomly selected from {argument name="fortune level en" default="Great Luck to Great Misfortune"}) + 5-6 items printed in Japanese, wildly arranged to suit the atmosphere of the reference image.
- Each item includes a fortune rating and a brief comment of about 30 characters.
- The text is in an authentic Omikuji style, humorously exaggerating the characteristics of the reference character.
- Item names are freely arranged based on the reference character's personality.
- Illustrations of the reference character in suitable situations are included for a few distinctive items.

◆ Omikuji Machine (Background)
- A large image is displayed on the machine. The image includes:
- The reference character arranged in New Year's attire.
- The Omikuji name displayed largely.
- Catchphrases, etc., that freely leap from the characteristics read from the reference image.
- Display rich text and characters. The font design matches the atmosphere of the reference image.
```

## Ultra-Photorealistic Flash Photography Portrait Prompt

> Fotogerçekçi portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_metadata": {
    "style": "Flash Photography / Lifestyle Portrait",
    "resolution": "8K",
    "aspect_ratio": "2:3",
    "quality": "Ultra-Photorealistic RAW"
  },
  "subject": {
    "demographics": "Sydney Sweeney, young actress with a fit physique",
    "hair": {
      "color": "Platinum blonde with natural dark root shadow",
      "style": "Long, voluminous loose waves, deep side part",
      "interaction": "Right hand running through hair near temple, lifting volume"
    },
    "face": {
      "skin_texture": "High fidelity, visible pores on cheeks, slight T-zone sheen",
      "expression": "Relaxed, confident smile, soft gaze directed at camera",
      "makeup": "Natural glam, defined eyebrows, mascara, rose-tinted blush, glossy nude-pink lip"
    },
    "body": {
      "pose": "Seated on sofa, leaning back into corner, legs crossed at the calves",
      "skin_details": "Smooth texture on legs, realistic skin tone with flash highlights on shin and thigh"
    }
  },
  "clothing": {
    "main_garment": {
      "type": "Long-sleeve romper / playsuit",
      "pattern": "Classic tartan plaid (red, navy blue, white lines)",
      "fabric": "Soft brushed cotton flannel",
      "details": "Button-down front placket, open collar, fitted cuffs"
    },
    "footwear": {
      "type": "Thick knit socks",
      "color": "Heather grey / marled grey",
      "texture": "Ribbed wool blend, slouchy fit around ankles"
    }
  },
  "environment": {
    "location": "Modern residential living room",
    "foreground_furniture": {
      "item": "White sectional sofa",
      "texture": "Woven fabric upholstery, plush cushions, slight creasing from weight"
    },
    "background_decor": {
      "left_side": "Floating wooden shelf, three white ceramic planters with green foliage (Snake plant, Pothos, Money tree)",
      "right_side": "Side table, ceramic table lamp with beige linen shade (illuminated)"
    },
    "walls": "Neutral cool grey matte paint"
  },
  "lighting": {
    "setup": "Direct on-camera flash mixed with warm ambient practical",
    "key_light": "Hard frontal flash, creating distinct drop shadow of subject against the white sofa",
    "ambient_light": "Warm tungsten glow (2700K) from the background lamp",
    "reflections": "Catchlights in eyes, specular highlight on lower leg"
  },
  "camera_gear": {
    "camera": "Sony A7R V",
    "lens": "35mm f/2.8 GM",
    "settings": {
      "aperture": "f/5.6 (deep depth of field)",
      "shutter": "1/60",
      "iso": "400"
    }
  },
  "technical_specs": [
    "RAW",
    "Uncompressed",
    "8k resolution",
    "Hyper-realistic textures",
    "Direct flash aesthetic",
    "Chromatic aberration free",
    "Sharp focus",
    "Subsurface scattering",
    "Global illumination"
  ],
  "negative_prompt": [
    "bokeh",
    "blur",
    "depth of field",
    "hazy",
    "painting",
    "illustration",
    "3d render",
    "cartoon",
    "smooth skin",
    "airbrushed",
]
```

## Cinematic Night Urban Portrait with Luxury SUV

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A cinematic night-time urban portrait of a confident, handsome man leaning against a black luxury SUV on a modern city highway. He is wearing a black blazer over a white unbuttoned dress shirt and light blue tailored trousers, one hand in his pocket, the other resting on the car. Clean haircut, light stubble, sharp masculine features. Skyscrapers with glowing windows in the background, streetlights creating bokeh, long light trails from passing traffic. Moody, high-contrast lighting, shallow depth of field, professional fashion photography, ultra-realistic, {argument name="lens" default="85mm"} lens, f/1.8, cinematic color grading, luxury lifestyle aesthetic.
```

## Life-Log Style Portrait with Warm Cinematic Lighting

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Masterpiece, best quality, 8k resolution, photorealistic. A cheerful young woman in uploaded image standing in the center of a bright, sunlit modern bakery. She is wearing a brown oversized knit cardigan with white Nordic reindeer patterns, a matching brown beanie, and creamy beige wide-leg trousers. She is holding a brown paper bag filled with fresh baguettes in one arm and a small brown teddy bear in her other hand. Warm morning sunlight streaming through large windows, soft cinematic lighting, warm color palette (brown, beige, white). Shallow depth of field, blurred background of bakery shelves filled with bread. Medium shot, symmetric composition, cozy and healing atmosphere. --ar 4:5 --v 6.0
```

## Luxury Yacht Lifestyle Photo Collage Prompt

> Minimal, lüks kolaj üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_type": "photo collage",
  "number_of_frames": 3,
  "overall_theme": "luxury summer lifestyle, yacht leisure, coastal glamour",
  "setting": {
    "location": "onboard a luxury yacht",
    "environment": {
      "water": "deep blue sea with visible wake and splashes",
      "background": "rocky coastal cliffs with greenery and a few distant white buildings",
      "weather": "clear, sunny day",
      "lighting": "natural bright sunlight, high contrast, sharp shadows"
    }
  },
  "subject": {
    "count": 1,
    "gender_presentation": "female",
    "approximate_age_range": "young adult",
    "appearance": {
      "skin_tone": "light to lightly tanned",
      "body_type": "slim, athletic, toned",
      "hair": {
        "color": "blonde",
        "length": "long",
        "style": "loose, slightly wavy"
      }
    },
    "clothing": {
      "outfit": "black bikini",
      "style": "minimal, modern",
      "fit": "form-fitting"
    },
    "accessories": "none visible",
    "footwear": "barefoot"
    }
  },
  "poses_by_frame": {
    "frame_1": {
      "pose": "reclining sideways",
      "details": "one arm bent behind the head, body stretched along the yacht cushion",
      "expression": "relaxed, eyes closed or softly focused",
      "camera_angle": "side view, slightly elevated"
    },
    "frame_2": {
      "pose": "lying on back",
      "details": "arms stretched overhead, legs bent slightly",
      "expression": "calm, eyes closed, serene",
      "camera_angle": "top-down to slightly angled"
    },
    "frame_3": {
      "pose": "lying on stomach",
      "details": "elbows resting on cushion, feet lifted and crossed",
      "expression": "smiling, playful, direct engagement with camera",
      "camera_angle": "rear three-quarter angle"
    }
  },
  "surface_and_objects": {
    "yacht_details": {
      "material": "white leather or vinyl cushions",
      "design": "clean, modern, luxury finish",
      "color_palette": "white upholstery contrasting with blue sea"
    }
  },
  "color_palette": {
    "dominant_colors": [
      "white",
      "deep blue",
      "black",
      "sand beige"
    ],
    "accent_colors": [
      "turquoise highlights in water",
      "green from coastal vegetation"
    ]
  },
  "mood_and_aesthetic": {
    "mood": "relaxed, confident, glamorous",
    "aesthetic": "luxury travel, summer sensuality, high-end lifestyle",
    "energy": "calm yet playful"
  },
  "composition": {
    "layout": "vertical collage with three horizontal frames",
    "focus": "subject centered in each frame",
    "depth": "foreground subject with scenic coastal background",
    "sharpness": "high clarity and detail"
  },
  "photography_style": {
    "style": "editorial lifestyle photography",
    "lighting_type": "natural daylight",
    "post_processing": "light color enhancement, crisp contrast, clean tones"
  },
  "intended_use": [
    "fashion or swimwear editorial",
    "luxury travel promotion",
    "so"
```

## Ultra-Realistic Winter Fashion Portrait

> Fotogerçekçi, sinematik moda çekimi üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "Ultra-realistic outdoor winter fashion portrait of a young Asian woman crouching in fresh snow. She is wearing a fitted  short black dress paired with fur-lined snow boots. Her makeup is soft and natural. She has long, wavy black hair flowing naturally. One finger is gently touching her lips, giving a playful yet thoughtful expression. The background features snow-covered pine trees with a foggy winter atmosphere. Overcast natural lighting creates soft shadows. Shallow depth of field isolates the subject with a cinematic composition. High detail, sharp focus, Instagram aesthetic, 85mm lens look, soft contrast, and cold color tones dominate the scene.",
  
  "style": "ultra-realistic, cinematic, winter fashion",
  "environment": "outdoor, snowy forest, foggy winter atmosphere",
  "lighting": "overcast natural light, soft shadows",
  "camera": {
    "lens": "85mm",
    "depth_of_field": "shallow",
    "focus": "sharp"
  },
  "color_palette": "cold tones, soft contrast",
  "quality": "high detail, ultra realistic, instagram aesthetic",
  "aspect_ratio": "4:5"
Use the face without any change.
}
```

## Cinematic Panning Studio Portrait with Motion Blur

> Sinematik, stüdyo ışıklı portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A panning studio portrait of a mysterious female figure captured in side profile, her head subtly turned forward as motion blur streaks softly through her hair and jawline. She wears a matte charcoal wool coat with softened edges, standing against a solid Pantone 137 C orange background that fills the frame entirely. The image features intentional horizontal motion blur from a slow shutter pan, preserving facial structure while allowing peripheral smearing. Soft studio lighting with diffused highlights, low contrast, and lifted blacks creates a faded analog film look with fine grain and muted saturation. Shot on a full-frame camera using a 50mm lens at f/2.8, ISO 200, shutter speed 1/15s, vertical orientation, tight portrait framing, shallow depth of field. The mood is cinematic, introspective, and modern editorial visual language aligned with 032c and A24 aesthetics.
```

## Realistic Lifestyle Portrait Prompt

> Fotogerçekçi portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "meta_data": {
   "intent": "Realistic outdoor portrait of a cheerful model."
  },
  "task_configuration": {
    "type": "GENERATE",
    "sub_type": "photograph",
    "aesthetic": "realistic_lifestyle"
  },
  "subject_definition": {
    "identity": {
      "type": "model",
      "age_appearance": "{argument name="age" default="25 years old"}",
      "gender": "female"
    },
    "appearance": {
      "hair": "{argument name="hair style" default="blonde wavy, shoulder-length"}",
      "expression": "cheerful, smiling wide"
    },
    "attire": {
      "top": "salmon-colored button-down shirt with subtle pattern, sleeves rolled",
      "bottom": "ripped blue denim jeans",
      "accessories": [
        "dark sunglasses worn on face",
        "layered gold necklaces",
        "gold hoop earrings",
        "gold bracelets"
      ]
    },
    "pose": {
      "stance": "standing full-body",
      "posture": "relaxed, confident"
    }
  },
  "environment_definition": {
    "location": "European-style cobblestone street",
    "background_elements": {
      "architecture": "old stone building with multiple arches",
      "decor": "large terracotta planters filled with colorful geraniums and ivy"
    },
    "atmosphere": "warm, sunny day"
  },
  "composition_and_layout": {
    "framing": "full_body photograph",
    "camera_angle": "eye-level",
    "depth": "shallow depth of field, background slightly blurred"
  },
  "lighting_and_optics": {
    "source": "natural daylight, late afternoon",
    "quality": "warm, golden, diffused",
    "shadows": "soft, long"
  },
  "material_and_texture": {
    "realism_level": "photorealistic",
    "textures": [
      "woven cotton shirt",
      "worn denim",
      "weathered cobblestone",
      "rough stone architecture"
    ]
  }
}
```

## High-Contrast Fashion Editorial Portrait of a Man

> Fotogerçekçi, sinematik moda çekimi üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt": "Ultra-realistic high-end fashion editorial portrait of an adult man, 100% using the uploaded reference image for exact face, identity, facial structure, and expression (no changes or stylization). The subject is leaning casually against a tall white rectangular pedestal in a minimal studio environment. Pose must match the reference exactly: body angled sideways, left hip resting on the pedestal, one hand casually placed inside the trouser pocket, the other relaxed by the thigh. One leg straight on the ground, the other slightly bent at the knee, feet crossed naturally at the ankles.\n\nHe is wearing a tailored light grey textured suit with slim-fit trousers and a matching blazer, paired with a white button-down shirt worn casually open at the collar (no tie). Black leather loafers with a visible ankle gap, clean and elegant styling.\n\nFacial details preserved from the reference: sharp masculine jawline, light stubble beard, defined cheekbones, neatly styled dark hair swept back. Expression is serious and calm, eyes looking slightly off-camera to the side.\n\nLighting is dramatic with hard side lighting from a single direction, creating strong, sharp shadows and a clear silhouette shadow of the subject projected onto the wall behind him. High-contrast light-and-shadow geometry enhances the cinematic editorial mood.\n\nBackground consists of a smooth dark grey studio wall and floor, minimalist and distraction-free, with no props other than the pedestal. Luxury fashion magazine aesthetic, ultra-sharp focus, realistic skin texture, fine fabric details, cinematic contrast. DSLR photography look with an 85mm lens, shallow depth of field, muted neutral color grading. Vertical composition, premium editorial quality, 8K photorealism.",
  "aspect_ratio": "4:5",
  "resolution": "8K",
  "camera_lens": "85mm",
  "style": "luxury fashion editorial, cinematic",
  "lighting": "dramatic hard side lighting, high contrast",
  "quality": "ultra-realistic, premium",
  "reference_image": "strictly use uploaded image only"
}
```

## Cinematic Studio Shot of a Soccer Commercial Set

> Fotogerçekçi, sinematik karakter görseli üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Wide cinematic shot of a soccer commercial professional film set inside The Volume: director confidently calling 'Cut!' as camera dollies back from a high-speed car chase scene, revealing massive curved LED walls displaying a dynamic soccer ambiance as if we were in the stadium, Arri Alexa on dolly track, crew standing by quietly, practical lights syncing with digital environment, volumetric god rays, anamorphic lens characteristics with subtle flares, photorealistic, subtle 35mm film grain, calm and controlled energy, high resolution
```

## Candid Street Photography with Documentary Realism

> Fotogerçekçi, sinematik şehir ve sokak sahnesi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "Objective": "Create a realistic candid street photograph with cinematic documentary realism",
  "PersonaDetails": {
    "Subject": {
      "Type": "Young woman",
      "Pose": "Standing at a city crosswalk, captured mid-turn",
      "Gaze": "Looking directly toward the camera",
      "Expression": "Calm, introspective, slightly distant",
      "Hair": "Loosely tied back with soft strands framing the face",
      "Wardrobe": {
        "Outerwear": "Beige trench coat",
        "Accessories": "Thin gold chain shoulder bag"
      }
    }
  },
  "SceneDescription": {
    "Location": "Busy urban crosswalk",
    "BackgroundElements": [
      "Pedestrians in motion",
      "Yellow taxis",
      "Tall city buildings"
    ],
    "Motion": "Subtle background movement suggesting city life"
  },
  "Composition": {
    "Framing": "Waist-up candid framing",
    "Moment": "Unposed, spontaneous mid-turn capture",
    "DepthOfField": "Shallow depth of field",
    "Focus": "Ultra-sharp subject with background motion blur"
  },
  "LightingAndColor": {
    "Lighting": "Natural overcast daylight",
    "ColorPalette": "Muted neutral tones",
    "Bokeh": "Soft cinematic bokeh"
  },
  "PhotographyStyle": {
    "Genre": "Street photography",
    "Aesthetic": "Documentary-style realism",
    "LensLook": "85mm lens perspective",
    "DetailLevel": "High detail, photorealistic textures"
  },
  "Mood": {
    "Tone": "Quiet, reflective, urban",
    "Atmosphere": "Authentic, lived-in city moment"
  },
  "ArtDirection": {
    "Style": "Photorealistic",
    "RealismLevel": "True-to-life, candid capture",
    "Processing": "Minimal, natural post-processing"
  },
  "NegativePrompt": [
    "posed look",
    "fashion editorial",
    "studio lighting",
    "oversaturated colors",
    "heavy retouching",
    "cartoon",
    "anime",
    "blurry subject"
  ],
  "ResponseFormat": {
    "Type": "Single image",
    "Orientation": "Portrait",
    "AspectRatio": "2:3"
  }
}
```

## 2000s Compact Digital Camera Texture Prompt

> Sinematik, minimal fotoğraf üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Reproduce the unique texture of a 2000s-era compact digital camera (digicam) onto the uploaded photo. Maintain the original subject, pose, background, and composition exactly as they are. The overall atmosphere should be quiet, intimate, and cinematic. Merge soft melancholy with the natural beauty found in fashion magazines.

The lighting should be natural light from the Golden Hour. Apply strong directional light from the top-left to cast dramatic shadows on the face and chest. Enhance the contrast between bright areas and soft shadows to increase the dreamlike yet realistic texture. The lighting should emphasize a warm, bright skin tone with a healthy glow.

Add gentle film grain and render with minimal retouching. Suppress highlights and apply color grading based on warm whites with a slightly pastel tint. Skin should avoid overexposure, maintaining a natural, bright, gentle peach tone. The photo should retain the visual characteristics of a {argument name="camera model en" default="Canon EOS Kiss series"}, emphasizing sharp yet soft details, natural texture, and warm dynamic range. If the image is blurry, perform upscaling.

Strict adherence: The face and the "subject's hair."
```

## Minimalist Lifestyle Portrait with Cinematic Lighting

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Masterpiece, best quality, 8k resolution, highly detailed. A stunning woman in uploaded image with long flowing black hair, wearing a black silk camisole and matching wide-leg silk trousers, sitting gracefully on the edge of a pristine white bed. One knee raised, hand gently brushing through hair. Radiant genuine smile, sparkling eyes. Minimalist modern hotel room interior, beige walls, soft natural window lighting, cinematic lighting, soft shadows. A straw tote bag with an orange scarf beside her on the floor. Shot on 35mm lens, f/2.8, photorealistic, elegant aesthetic, effortless chic. --ar 3:4 --v 6.0
```

## High-Fashion Winter Balcony Portrait in White Fur

> Moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "subject_pose": "A young woman standing in a relaxed, confident pose, leaning her back against the wooden balcony railing. She has one leg straight and the other leg bent at the knee, resting her foot slightly behind her on the lower rail structure. Her body is angled slightly towards the camera, and one hand is holding a bag handle down by her side.",
  "outfit": "She is wearing a glamorous all-white winter set consisting of a soft, fluffy white fur crop top that reveals her midriff, and a matching white mini skirt with a thick, plush fur trim at the hem. She is also wearing a large, round white fur hat that covers her forehead.",
  "background": "The scene is set on a wooden balcony with a breathtaking winter view. Behind the woman, there are tall pine trees heavily covered in snow and a majestic, snow-capped mountain range stretching into the distance under a cold sky.",
  "lighting": "Soft, natural ambient light typical of a winter evening, creating a cool tone with no harsh shadows, highlighting the texture of the white fur.",
  "atmosphere": "Cold, luxurious, and cozy winter aesthetic with a high-fashion influencer vibe."
}
```

## Photorealistic cinematic image prompt for a woman enjoying an evening on a balcony

> Fotogerçekçi, sinematik kadın figürlü görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Ultra-high resolution, 8K image, Highly detailed, realistic, PNG format. A photorealistic medium shot of a beautiful young woman sitting on a balcony at night, wearing a {argument name="attire" default="champagne satin slip dress"}. She is holding a glass of {argument name="drink" default="red wine"}, smiling with her eyes closed in pure enjoyment. Warm paper lantern string lights glow in the background along with city bokeh. In the foreground, a wooden table holds a wine bottle and plates. Cinematic lighting, elegant atmosphere.
```

## Hyper-realistic cinematic close-up of a pepperoni pizza slice with dramatic cheese pull

> Fotogerçekçi, sinematik görsel üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A hyper-realistic, cinematic close-up of a freshly baked {argument name="pizza type" default="pepperoni"} pizza slice being lifted from the pie, with long, dramatic cheese pulls stretching down in silky strands.
Golden, slightly charred crust with visible texture, bubbling mozzarella, glossy {argument name="topping detail" default="pepperoni slices"}, fresh basil leaves on top, and juicy cherry tomatoes scattered across the pizza.
Soft steam rising from the hot slice, creating a warm, mouth-watering atmosphere.
Shot on a DSLR, 50mm lens, shallow depth of field, sharp focus on the cheese stretch, background softly blurred.
Warm studio lighting with natural highlights, rich colors, realistic shadows, premium food-advertisement look.
```

## Cinematic UGC Ad Generation for Beverages

> Fotogerçekçi, sinematik yemek görseli üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Cinematic lifestyle video shot on a city street with soft background blur. A stylish woman with natural curly hair, wearing a black turtleneck, holds a {argument name="beverage container" default="red soda can"} near her lips. She takes a confident sip, lowers the can slightly, smiles subtly, and looks directly into the camera. With a calm, stylish tone, she says: “{argument name="dialogue" default="Thunder in a drink — cheers."}”
Natural daylight, shallow depth of field, smooth handheld camera movement, realistic facial expressions, soft cinematic lighting, premium beverage commercial aesthetic. Clean audio, natural lip sync, subtle wind movement in hair, realistic hand motion. Shot in ultra-realistic quality, 4K, 24fps, cinematic color grading, modern urban vibe, 1:1 aspect ratio.
```

## Ultra-realistic high-fashion studio photography of a woman in black latex

> Fotogerçekçi, minimal moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Ultra-realistic high-fashion studio photography of a young adult woman standing in a full-body pose against a seamless pure white studio background. Her body proportions are natural and anatomically realistic, with subtle asymmetry and believable weight distribution. She stands confidently with hands resting on her hips, elbows slightly pulled back; one leg is gently bent at the knee, creating a natural hip curve and relaxed stance.
Her long straight black hair is smoothly slicked back,falling past the shoulders with a natural sheen. Facial features are well-defined yet realistic: pronounced cheekbones, full lips with a soft glossy finish, and balanced facial proportions. Makeup is clean and editorial—subtle skin correction, visible natural skin texture (pores, micro-imperfections), even tone without a plastic look, and a sharp black eyeliner accentuating the eyes.
She looks directly into the camera with calm, self-assured eye contact and a composed, slightly dominantexpression—confident but not exaggerated.
Outfit: A strapless black glossy latex or PVC crop top, tightly fitted over the torso, realistically interacting with the body, showing natural tension, highlights, and light reflections. Matching high-waisted black glossy latex shorts, very short in length, hugging the hips and upper thighs with realistic material stretch and specular highlights. Thigh-high black glossy latex boots, reaching the upper thighs, form-fitting with smooth reflectivesurfaces and subtle material creases at natural bend points.
Lighting & Camera: Professional studio lighting with soft key light and controlled fill, designed to emphasize realistic specular highlights on the latex while preserving natural body contours and depth. No harsh shadows. Shot with a fashion photography mindset, 50–85mm lens look, shallow but realistic depth of field, high optical sharpness without over-processing.Overall mood: Futuristic, high-fashion, bold and confident editorial aesthetic. Fully human, photorealistic appearance. Clean white background with no distractions, no artificial glow, no CGI look, no exaggerated perfection.
```

## Paparazzi-Style Flash Portrait (Alexandra Daddario)

> Fotogerçekçi portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "subject": {
    "description": ‘’Alexandra Daddario, fit physique, looking back over left shoulder towards the camera.",
    "hair": "Long, dark brown, straight to slightly wavy hair, parted in the middle, falling over the back.",
    "face": "Light complexion with prominent natural freckles on cheeks and nose. Light hazel-green eyes with defined lashes. High-gloss, dewy skin finish (glass skin) with visible pores and texture. Glossy brownish-red lipstick. Sharp jawline.",
    "skin_texture": "Hyper-realistic skin texture, visible pores, natural skin imperfections, freckles on face and shoulder, high specular highlights from flash."
  },
  "clothing": {
    "outfit": "Black form-fitting dress, backless design with a single off-the-shoulder strap visible on the left arm. Sleek, matte fabric.",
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

## Luxury Modern Western Editorial

> Sinematik, lüks fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt": "A striking and standout woman with strong emphasis on the face, featuring long dark brown hair cascading over her shoulders. She carries a soft, seductive Western charm and wears a modern denim bikini with a structured top, a brown leather strap, and a matching high-waisted denim bikini bottom. The outfit is enhanced with an elegant belt, and a white-and-brown patterned scarf with tassels that cleverly drapes across her left hip, secured by the belt. She completes the look with a classic dark brown cowboy hat, playfully adjusting it with both hands. A delicate necklace with a small pendant rests around her neck.\n\nThe background is a lively outdoor setting beneath a clear blue sky with soft, fluffy white clouds and a vast open landscape. Green mountains or rolling hills appear in the distance, creating a rustic yet beautiful atmosphere with a rugged, open feel.\n\nBright natural sunlight creates striking highlights on her skin, the denim fabric, and the cowboy hat. The interplay of light and shadow enhances depth, dimension, and fine details of her accessories. The color palette blends earthy browns, cool denim blues, the blue sky, and vivid greens from the distant landscape, evoking a luxurious, modern Western aesthetic reminiscent of high-fashion {argument name="editorial style" default="Dior"} editorials. She stands out in a truly unique way.\n\nThe image should have exceptional sharpness and detail, capturing every strand of hair, delicate denim stitching, the texture of the cowboy hat, scarf patterns, and fine accessory details. No tattoos visible. The final image should resemble a high-end fashion magazine cover with pure clarity and beauty. She looks directly into the camera. Maintain facial features as accurately as possible.",
  "style": "luxury modern western, high-fashion editorial",
  "lighting": "bright natural sunlight, cinematic highlights and shadows",
  "camera": {
    "focus": "sharp focus on face",
    "quality": "ultra high resolution",
    "detail_level": "exceptional clarity"
  },
  "constraints": {
    "no_tattoos": true,
    "maintain_facial_features": true
  }
}
```

## Cinematic Balcony Ballgown Portrait at Golden Hour

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_generation_prompt": {
    "subject": {
      "description": "Young woman with a radiant and joyful smile",
      "hair": "Brown hair styled in an elegant formal updo",
      "accessories": "Dangling pearl or gold earrings, delicate necklace",
      "pose": "Sitting at a round balcony table, facing the camera, one hand resting gently near a teacup"
    },
    "apparel": {
      "item": "Ballgown",
      "material": "High-quality satin or silk",
      "color": "{argument name="dress color" default="Dusty pink or mauve"}",
      "details": "Fitted pleated bodice, voluminous skirt with heavy draping, sleeveless design"
    },
    "environment": {
      "location": "Luxury balcony overlooking the sea",
      "background_elements": "Vast ocean, distant coastline or islands similar to {argument name="location style" default="Santorini or Amalfi Coast"}, a sailboat drifting on the water",
      "furniture": "Black wrought iron chair, round table with white tablecloth",
      "table_setting": "Fine china teacup and saucer, glass of orange juice, pastries"
    },
    "lighting": {
      "type": "Golden hour sunset",
      "characteristics": "Warm backlighting, sun flare in the top left corner, soft haziness, shimmering reflection on the water"
    },
    "style": {
      "aesthetic": "Cinematic lifestyle photography",
      "quality": "Ultra-realistic, 8k, high resolution, sharp focus on subject, bokeh background, commercial photography style"
    }
  }
}
```

## Hyper-Detailed Hand Embroidery Portrait Prompt

> Fotogerçekçi, stüdyo ışıklı portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Use the uploaded image as the strict character reference.
Preserve the character’s facial structure, expression, skin tone, hairstyle, outfit, proportions, and pose exactly as shown.

Do not modify, beautify, stylize, or reinterpret the face in any way beyond embroidery translation.
Render the character as hyper-detailed hand embroidery artwork, using realistic satin stitches, long-and-short stitches, and dense fill stitches to create natural depth, fabric texture, and thread sheen.

Visible embroidery threads, precise stitch direction following facial contours, smooth gradients formed through thread layering, high stitch density, museum-quality textile craftsmanship.

{argument name="background" default="Neutral fabric background"}, soft studio lighting, ultra-sharp macro detail, photorealistic embroidery realism, no illustration or cartoon style.
```

## Gen-Z Fashion Editorial Studio Portrait

> Minimal, lüks moda çekimi üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "scene_description": "Modern studio photoshoot of a stylish young woman, identical to the reference, with a confident yet effortless Gen-Z fashion vibe. Her look feels polished, trend-forward, and naturally cool, the kind of style that stands out without looking overdone.",
  "subject_details": {
    "appearance": "Woman identical to the reference image, calm and confident expression with a subtle, relaxed Gen-Z attitude.",
    "clothing": "Chic, fashion-forward streetwear, tailored yet relaxed silhouette, layered pieces (like a cropped jacket or sleek blazer over a fitted top), high-waisted trousers or a stylish skirt, premium fabrics with subtle textures, overall elevated and trend-driven.",
    "accessories": "Statement yet minimal accessories, transparent or stylish modern glasses, subtle jewelry (like hoops or layered necklaces), and details that add sophistication without clutter.",
    "pose": "Natural editorial pose, weight shifted slightly to one side, relaxed posture, hands gently in pockets or resting casually, confident and candid fashion-magazine style."
  },
  "environment": {
    "background": "Minimal, seamless studio backdrop in {argument name="background color" default="soft grey or off-white"} to keep all attention on her and the outfit.",
    "lighting": "Soft diffused studio light with gentle falloff, subtle shadows, clean and slightly moody editorial lighting to highlight textures and styling."
  },
  "camera_settings": {
    "focus": "Crisp focus on the face and styling details, shallow depth of field for a fashion-forward portrait look.",
    "composition": "Mid-shot or slight three-quarter portrait, off-center framing for a modern editorial feel.",
    "quality": "Ultra-high resolution, refined tones, smooth textures, professional fashion magazine quality."
  },
  "mood": "Stylish, confident, modern Gen-Z fashion energy, minimal studio setup with a strong editorial edge."
}
```

## Black and White Intimate Sensual Lingerie Scene

> Sinematik, minimal sahne üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_type": "photograph",
  "style": {
    "genre": "intimate lifestyle / fine-art sensual",
    "color_palette": "black and white, high contrast",
    "mood": ["sensual", "intimate", "romantic", "cinematic"],
    "aesthetic": "moody, elegant, editorial"
  },
  "subjects": [
    {
      "type": "human",
      "count": 2,
      "gender_presentation": "feminine",
      "pose": "one subject seated on a sofa, the other straddling and leaning forward",
      "interaction": "close physical embrace, hands resting on waist and back",
      "expression_visibility": "faces partially obscured by hair and angle",
      "hair": "long, wavy, loose, flowing forward"
    }
  ],
  "clothing_and_accessories": {
    "upper_body": "minimal, form-fitting dark lingerie",
    "lower_body": "dark bodysuit and stockings",
    "footwear": "high-heeled shoes",
    "textures": ["smooth fabric", "sheer stockings"]
  },
  "body_language": {
    "posture": "leaning inward, curved spine, close proximity",
    "emotion_conveyed": ["desire", "intimacy", "confidence"],
    "hands": "one hand placed on thigh/hip, the other around the waist"
  },
  "environment": {
    "location": "indoor living room",
    "furniture": ["soft upholstered sofa"],
    "background_elements": [
      "shelves with decorative objects",
      "multiple lit candles",
      "curtains"
    ],
    "setting_feel": "warm, private, softly styled"
  },
  "lighting": {
    "type": "low-key ambient lighting",
    "source": ["candles", "soft interior light"],
    "shadows": "soft but deep, emphasizing contours",
    "highlighting": "subtle highlights on skin and fabric"
  },
  "composition": {
    "framing": "medium shot",
    "angle": "slightly elevated, side perspective",
    "focus": "subjects in foreground",
    "depth_of_field": "shallow, softly blurred background"
  },
  "camera_details": {
    "lens_style": "portrait lens",
    "sharpness": "high subject clarity",
    "grain": "subtle film grain"
  },
  "overall_prompt_description": "A black-and-white intimate lifestyle photograph capturing two feminine-presenting subjects in a close, sensual embrace on a sofa. The scene is softly lit by candles, creating a cinematic, moody atmosphere. Elegant lingerie, flowing hair, and expressive body language emphasize intimacy, confidence, and romantic tension within a warm, private indoor setting."
```

## Magical Fairytale Theme Park Selfie

> Fotogerçekçi, sinematik selfie fotoğrafı üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "Objective": "Create a joyful, cinematic fantasy photograph set in a magical fairytale theme park"
      "Type": "Young woman",
      "Pose": "Taking a selfie at arm’s length",
      "Expression": "Warm, joyful smile",
      "Clothing": "Light blue dress",
      "Action": "Holding a smartphone, facing the camera"
    },
    "SecondarySubject": {
      "Type": "Anthropomorphic fox mascot",
      "Appearance": "Cute, friendly fox character",
      "Clothing": "Red jacket",
      "Pose": "Standing beside the woman, giving a thumbs-up",
      "Emotion": "Playful and welcoming"
    }
  },
  "SceneDescription": {
    "Location": "Magical fairytale theme park",
    "Foreground": "Woman and fox mascot posing for a selfie",
    "Background": {
      "Landmark": "Grand fairytale castle at the end of the street",
      "Street": "Charming cobblestone road",
      "Architecture": "Classic European-style buildings",
      "LightingElements": "Glowing vintage street lamps"
    },
    "AtmosphericDetails": {
      "FloatingElements": "Soap bubbles drifting through the air",
      "MagicalAccents": "Some bubbles contain tiny whimsical silhouettes",
      "Mood": "Whimsical, joyful, storybook magic"
    }
  },
  "LightingAndMood": {
    "TimeOfDay": "Golden hour",
    "LightingStyle": "Warm highlights with gentle shadows",
    "Sky": "Soft pastel tones",
    "OverallMood": "Dreamy, uplifting, cinematic fantasy realism"
  },
  "PhotographyStyle": {
    "Genre": "Theme park photography",
    "Composition": "Cinematic framing with strong depth",
    "DepthOfField": "Shallow depth of field",
    "DetailLevel": "Ultra-detailed textures",
    "ColorGrading": "Vibrant yet soft, pastel-enhanced",
    "Resolution": "High resolution, sharp focus on subjects"
  },
  "ArtDirection": {
    "Style": "Dreamy fantasy realism",
    "VisualTone": "Joyful, magical, immersive",
    "RealismBalance": "Photorealistic with subtle fantasy elements"
  },
  "NegativePrompt": [
    "dark mood",
    "horror",
    "low resolution",
    "blurry faces",
    "harsh shadows",
    "oversaturated colors",
    "distorted anatomy",
    "uncanny characters"
  ],
  "ResponseFormat": {
    "Type": "Single image",
    "Orientation": "Portrait",
    "AspectRatio": "2:3"
  }
}
```

## Food Explosion Poster Generator

> Fotogerçekçi, minimal afiş üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
premium, studio food poster of {argument name="dish name" default="sushi"}, bursting style at the viewer, deep black backdrop, dramatic lighting, rich DOF, ultra-real textures, clean frame, ultra-realistic, photorealistic, 8k, high detail
```

## Photorealistic Poolside Bikini Pose with Technical Specs

> Fotogerçekçi kadın figürlü görsel üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "meta": {
    "target_tool": "Nano Banana Pro",
    "timestamp": "2026-01-05T10:02:32+05:30",
    "image_dna": {
      "type": "Photo",
      "sensor": "iPhone 15 Pro / Sony A7III",
      "lock": "Orientation preserved 1:1"
    }
  },
  "spatial": {
    "facing": "Front-facing",
    "body": "Torso/hips squared to camera, knees splayed (butterfly position)",
    "camera_rel": "Centered, slightly elevated above eye-level"
  },
  "optics": {
    "focal_len": "50mm (Portrait)",
    "aperture": "f/2.8",
    "character": "Modern Sharpness, slight bloom",
    "flaws": ["Highlight bloom on hair", "Minor chromatic aberration on water"]
  },
  "environment": {
    "lighting": {
      "source": "Hard Daylight/Sun (Top-Right)",
      "bounce": "CRITICAL: Blue water bounce on right leg, warm grey paver bounce on legs",
      "shadows": "Hard, cast Left"
    },
    "physics": {
      "weather": "Dry heat, static hair",
      "materials": "Nylon tension, wet reflective water"
    }
  },
  "subject": {
    "id": "MAIN_SUBJECT",
    "pose": {
      "rig": "Seated on pool edge. Legs loosely crossed. Right arm straight on coping. Left hand on thigh.",
      "gaze": "Eyes to lens, head tilted down",
      "physics": "Glute compression, hand weight bearing"
    },
    "visuals": {
      "skin": "Natural tone, specular highlights (forehead/nose/shoulder)",
      "clothing": "{argument name="bikini description" default="Brown Bikini, White Polka Dots, Pink Ruffled Trim"}. Straps digging slightly."
    },
    "placeholders": {
      "skin": "[[USE_REFERENCE_SKIN]]",
      "face": "[[USE_REFERENCE_FACE]]",
      "hair": "[[USE_REFERENCE_HAIR]]"
    }
  },
  "context": {
    "off_screen": "Refracted caustics in pool (left), implied patio cover (behind)"
  },
  "generation": {
    "ar": "5:6",
    "positive": "Photorealistic, seated pose, poolside, bright sunlight, brown polka dot bikini, tattoos, paved ground, blue water, 8k",
    "negative": "Wrong direction, mirrored, oversaturated, plastic skin, cartoon, dark lighting, winter"
  }
}
```

## Ultra-Luxury Fashion Editorial Portrait

> Sinematik, retro moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt": {
    "style": "ultra-luxury fashion editorial portrait",
    "shot_type": "full-body",
    "subject": {
      "gender": "female",
      "appearance": {
        "pose": "sitting confidently on a white marble fireplace mantel",
        "legs": "crossed elegantly",
        "expression": "powerful and confident",
        "hair": {
          "length": "long",
          "texture": "straight and silky",
          "color": "light brown",
          "part": "center",
          "styling": "perfectly styled"
        },
        "accessories": {
          "sunglasses": "oversized black sunglasses",
          "handbag": "small vintage-style designer monogram handbag"
        },
        "makeup": {
          "style": "bold nude makeup",
          "contour": "sharp contour",
          "lips": "glossy"
        }
      },
      "outfit": {
        "top": "black lace corset bodysuit with deep neckline",
        "tights": "sheer designer monogram tights",
        "shoes": "black pointed high heels",
        "outerwear": "{argument name="coat color" default="rich brown"} faux-fur coat draped loosely over shoulders"
      }
    },
    "environment": {
      "location": "elegant Parisian-style interior",
      "background_elements": [
        "classic white wall panels",
        "gold-framed mirror",
        "champagne bottles on the mantel"
      ],
      "vibe": "luxury and high fashion"
    },
    "photography": {
      "lighting": "cinematic soft lighting",
      "contrast": "high contrast",
      "focus": "sharp focus",
      "depth_of_field": "shallow",
      "quality": "fashion magazine quality",
      "style_reference": "Vogue editorial",
      "realism": "ultra-realistic",
      "resolution": "4K"
    },
    "aesthetic": [
      "premium luxury aesthetic",
      "Instagram model photography",
      "clean composition"
    ],
    "constraints": {
      "text": "none",
      "watermark": "none"
    }
  }
}
```

## Inverted Cityscape Car Chase Prompt for Nano Banana Pro

> Sinematik araç görseli üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "subject": {
    "core": "{argument name="subject" default="bright orange low-profile streamlined sports car"}",
    "action_pose": "accelerating rapidly along a right-upward spiral arc, body slightly leaning forward, wheels showing motion blur"
  },
  "environment_set_design": {
    "overall_environment": "aerial spiral highway above New York City",
    "details_props": [
      {
        "object": "spiral asphalt suspended racetrack",
        "surface": "gray asphalt texture with white arrows and road markings",
        "position": "foreground extending diagonally to the right and upward"
      },
      {
        "object": "stationary skyscraper clusters",
        "arrangement": "vertically mirrored symmetrical layout along horizontal central axis, upper half inverted skyscrapers and blocks linked with lower half upright city buildings",
        "density": "dense geometric architectural blocks on both sides"
      }
    ]
  },
  "composition_camera": {
    "camera_angle": "high aerial top-down view",
    "composition_logic": "spiral highway and white guide lines form diagonal leading lines, main subject positioned at right golden ratio section",
    "shot_type_focal_length": "medium close-up, equivalent 35-50mm mid focal length",
    "focus_point": "front half of car body and front wheels, background buildings moderately blurred to emphasize subject"
  },
  "atmosphere_mood": {
    "overall_mood": "dynamic, tense, cinematic realism",
    "time_of_day": "morning",
    "weather_air": "clear sky, warm sunlight, no clouds"
  },
  "lighting_color": {
    "lighting_setup": "key light is direct sunlight from front-side, city buildings reflect natural fill light",
    "light_color": "natural daylight white with warm tint"
  },
  "photography_technical": {
    "aperture": "f/1.4",
    "camera": "ARRI ALEXA Plus",
    "lens": "Zeiss prime lens"
  },
  "art_style": {
    "reference": "{argument name="art style" default="Blade Runner 2049"}",
    "render_quality": "cinematic still frame archive style"
  },
  "color_grading": {
    "grading_strategy": "overall cool blue tone with warm golden highlights, shadows in charcoal gray to enhance contrast",
    "film_simulation_lut": "cinematic LUT with cool tones and neutral darks",
    "highlight_tone": "cool blue",
    "shadow_tone": "deep blue and charcoal gray",
    "saturation_contrast": "medium saturation overall, high contrast"
  },
  "negative_prompts": {
    "avoid": ["noise", "film grain", "clouds"]
  }
}
```

## Low-Angle Full-Body Portrait on Concrete Steps

> Portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Create a high-resolution low-angle, full-body shot of a beautiful woman (as attached image) with long brown hair and glossy pink lipstick sitting on outdoor concrete steps against a backdrop of a tall apartment building. She is wearing an oversized grey and brown plaid flannel shirt over a black top, dark trousers, and chunky white sneakers, accessorized with round sunglasses and a silver chain necklace. The lighting is soft and moody,
```

## Miniature Construction Site Ad for a Product

> Fotogerçekçi 3B sahne üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A miniature construction crew assembling {argument name="product" default="[PRODUCT]"} like a skyscraper. Cranes, scaffolding, sparks flying. Playful but hyper-real, brand-campaign ready.
```

## Ultra-Realistic Man Holding Cartoon Miniature of Self

> Fotogerçekçi, sinematik 3B sahne üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Create an image using the attached photo as the reference for the man’s face. Ultra-realistic portrait of a real-life person (face fully visible, natural skin texture, realistic hair, wearing a casual fashion tech-wear outfit), holding a tiny 3D cartoon version of himself by the back, looking at it with an amazed and slightly amused expression. The tiny cartoon version closely resembles the real person, with an exaggerated funny expression, oversized cartoon head, flailing arms and legs, smooth 3D stylized look (not doll-like), wearing a matching outfit. Dramatic deep background with cinematic lighting and depth, ultra-detailed textures for the real person, highly detailed 3D cartoon miniature but realistic in style, clean and natural comedic scene, 8K quality, fun and meme-worthy. 2:3 aspect ratio
```

## Cinematic Greenhouse Portrait at Golden Hour

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Cinematic photorealistic portrait of a stunning 20-year-old Scandinavian woman, long flowing golden blonde wavy hair cascading over shoulders, piercing ice-blue eyes, flawless porcelain skin with soft rosy cheeks, subtle natural makeup, gentle knowing smile, seated confidently at a white linen dining table in a luxurious greenhouse-style restaurant atrium, lush tropical plants like {argument name="tropical plant type" default="monstera deliciosa, strelitzia, ferns"} creating jungle backdrop, wearing elegant white cotton eyelet lace mini dress with short puffed sleeves, intricate cut-out embroidery, fitted bodice, arms resting crossed on table in relaxed pose, warm golden hour sunlight filtering through glass roof and leaves, soft volumetric god rays, subtle bokeh highlights, high contrast, rich greens contrasting white dress, hyper-detailed skin pores and hair strands, ultra-realistic, 50mm f/1.8 lens, ARRI Alexa style, cinematic lighting, masterpiece, best quality, 32k, sharp details, photorealistic textures, volumetric light, natural soft shadows
```

## Fashion Portrait in Burgundy and Camel

> Fotogerçekçi, sinematik moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_generation_prompt": {
    "subject": {
      "description": "A beautiful young woman walking confidently on a paved city sidewalk",
      "hair": "Long, straight, dark brown hair blowing slightly in the wind",
      "expression": "Soft smile, looking directly at the camera",
      "pose": "Full body shot, walking forward, one hand in coat pocket, other hand holding a bag"
    },
    "attire": {
      "inner_wear": "Fitted {argument name="inner wear color" default="burgundy red"} mini dress with a V-neckline",
      "outer_wear": "Long classic {argument name="outer wear color" default="camel-colored"} trench coat worn open",
      "footwear": "Dark brown suede knee-high boots with block heels",
      "accessories": "Small brown structured leather handbag, simple pendant necklace with amber stone"
    },
    "environment": {
      "setting": "Upscale urban street during the day",
      "background": "Grand classic stone building facade with large windows and columns",
      "details": "Green bushes with blooming pink roses lining the building base"
    },
    "technical_specifications": {
      "quality": "Ultra-high resolution, 8K image, Highly detailed, realistic",
      "format_instruction": "PNG format",
      "lighting": "Soft natural daylight, even illumination",
      "style": "Photorealistic, fashion photography, cinematic depth of field",
      "camera": "Eye-level angle, sharp focus on subject"
    }
  }
}
```

## Hyper-realistic New Chinese Style Portrait with Gobo Lighting

> Fotogerçekçi, lüks portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
1. Macro Style and Medium
- Core Medium: High-end Commercial Photography
- Aesthetic School: New Chinese Style, Festive Fashion Blockbuster

2. Subject and IP Identity
- Core Subject: Close-up profile of young East Asian woman
- IP/Celebrity Lock: Wearing a {argument name="attire" default="Red Cheongsam"}, adorned with a pearl necklace and red floral earrings

3. World Logic and Physics
- Physical Laws: Real optical projection, facial light and shadow conforming to facial contours
- Spatial Composition: Eye-level perspective, extremely close proximity

4. Data and Information Layer
- Text Extraction: No text
- Brand and Symbol: {argument name="foreground element" default="Red paper-cut art foreground"} - including crane, butterfly, and peony patterns

5. Material and Texture
- Core Material: Hyper-realistic skin texture, Matte cardstock, Warm, moist pearls
- Tactile Details: Visible vellus hair backlit, Subsurface scattering effect

6. Lighting and Atmosphere
- Lighting Model: Gobo lighting/Projected shadows - complex cutout patterns of light and shadow cast on the face
- Overall Atmosphere: Warm golden hour side backlight, high-saturation festive red tone, dreamy yet clear

7. Technical Parameters
- Lens and Rendering: 85mm-100mm Macro lens, Shallow depth of field, Bokeh foreground
- Composition Instruction: Framed composition, --ar 3:4
```

## 3x3 Editorial Grid with Pink Heart Balloon and Identity Lock

> Fotogerçekçi fotoğraf üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "request_metadata": {
    "model": "Nano Banana Pro",
    "content_type": "photoreal_editorial_pink_heart_balloon_3x3_grid",
    "quality_preset": "ultra",
    "format_aspect_ratio": "1:1",
    "output": "3x3_grid"
  },
  "references": {
    "reference_images": {
      "female_reference": "UPLOAD_FEMALE_REFERENCE_IMAGE (REQUIRED)"
    },
    "reference_rules": {
      "exactly_one_reference_only": true,
      "preserve_identity_female": true,
      "identity_lock_strength_female": 0.995,
      "face_similarity_priority": "MAX",
      "preserve_facial_proportions": true,
      "preserve_eye_shape_nose_lips_jawline": true,
      "no_identity_blending": true,
      "no_beautify_no_face_morph": true
    }
  },
  "layout": {
    "type": "3x3_grid",
    "description": "Same woman in all 9 frames. Same outfit, same background, same lighting, same lens/grade. Only pose, hand placement, and gaze change per frame.",
    "grid_style": {
      "borders": "thin white separators",
      "consistency_rule": "identical color grading and softness across all frames"
    },
    "frame_labels": [
      "1) Balloon hugged at chest, shy gaze",
      "2) Balloon angled near shoulder, soft smile",
      "3) Balloon raised overhead, playful look",
      "4) Balloon close to face, dreamy gaze",
      "5) Balloon centered at chest, classic editorial",
      "6) Balloon overhead, confident stance",
      "7) Balloon cradled low, eyes closed",
      "8) Balloon above head, hair touch",
      "9) Balloon overhead, profile glance"
    ]
  },
  "global_scene": {
    "environment": {
      "background": "plain warm off-white studio wall, smooth texture, no props, no text"
    },
    "lighting": {
      "type": "soft studio light",
      "setup": "large diffused key + gentle fill",
      "quality": "low contrast, flattering highlights, no harsh shadows"
    },
    "style": {
      "look": "clean editorial",
      "diffusion": "very subtle soft haze",
      "grain": "very subtle film grain",
      "retouching": "minimal; keep natural skin texture"
    },
    "camera": {
      "lens": "50mm editorial portrait feel",
      "aperture": "f/2.8 feel",
      "sharpness": "crisp subject with soft diffusion"
    },
    "consistency_locks": {
      "same_outfit": true,
      "same_background": true,
      "same_lighting": true,
      "same_color_grade": true
    }
  },
  "subject_profile": {
    "gender": "female",
    "age_group": "young_adult",
    "identity": "EXACT same face as the reference (no drift)",
    "hair": {
      "style": "long, soft waves",
      "color": "soft blonde / golden blonde, consistent across all frames (do not change face identity)"
    },
    "makeup": {
      "style": "soft glam",
      "skin": "natural texture",
      "lips": "soft rose-pink satin",
      "eyes": "defined but soft"
    },
    "wardrobe": {
      "dress": "{argument name="dress color" default="pink"} satin slip dress/top, elegant and fully opaque, thin straps, subtle sheen (satin refle"
    }
  }
}
```

## High-Fidelity Candid Café Portrait with Sharp Focus

> Fotogerçekçi, minimal portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
(Ratio 4:5). A raw, high-contrast candid photograph taken with an iPhone 17 Pro. The shot is captured by a third person at a medium distance in a luxury high-end café. NO ARTIFICIAL BOKEH. Everything is SHARP and in focus from the subject's skin to the espresso machine in the background. 
Subject & Identity Locking:
•Identity: Strictly preserve the exact face and unique features of the woman in Image 1 (Selfie).
•Bio-Fidelity: Render high-fidelity skin physics: visible micro-pores, natural "satin-finish" healthy hydration glow, and fine vellus hair catching the window light ONLY along the jawline.
•Expression: Looking directly at the photographer with a radiant, playful, and confident "Pinterest-style" smile. Her hair is voluminous and perfectly styled in chestnut waves.
•Silhouette Calibration: Amplify the dominant structural bust volume and the substantial, thick-toned leg presence. Focus on the aggressive hourglass structural tapering at the waist.
Outfit & Material Realism:
•Clothing: A skin-tight, {argument name="top color" default="Ivory"} Ribbed-Knit Long-Sleeved Top with a minimalist mock-neck, paired with a fitted dark-grey jersey micro-skirt.
•Tension: The ribbed fabric shows extreme elastic tension and textural expansion, highlighting the symmetrical anatomical depth of her fit silhouette. Realistic indentations are visible where the skirt's waistband meets her midriff.
Pose & Composition:
•Pose: She is seated at a round, white marble bistro table. She is leaning forward on her elbows, which are resting on the marble surface, creating a dynamic posture that accentuates her S-curve.
•Matter Physics: Realistic skin-to-surface compression (thigh squish) is visible against the woven rattan chair.
Environment & Lighting:
•Lighting: Hard Directional Sunlight streaming through a large café window. The light creates high-contrast highlights on her skin and the marble table, casting sharp, defined shadows that define her form.
•Background (SHARP): A detailed luxury café interior. On the table, an aesthetic cappuccino with latte art and a half-eaten croissant on a ceramic plate are visible. In the background, wooden shelves with coffee beans, a chrome espresso machine, and other diners are all perfectly IN FOCUS. No artificial blur.
Quality: Raw unedited "candid date" social-media dump aesthetic, high dynamic range, visible digital grain in the deep shadows, 8k resolution.
```

## Chinese Xianxia Fantasy Portrait with Cold Tones and Magic Effects

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Layer 1: Subject and Core Aesthetic
Masterpiece, ultra-realistic portrait of an unparalleled beauty with strong Oriental charm, slender and ethereal figure, embodiment of Chinese Xianxia (immortal hero) fantasy, high-fashion cinematic feel.

Layer 2: Facial Details and Expression
Delicate skin, naturally translucent with a rosy glow, vibrant healthy complexion, semi-transparent ceramic skin, deep and moving eye contact, breaking the fourth wall, gazing deeply directly into the lens.

Layer 3: Attire and Styling
Exquisite and flowing silk Hanfu robe, main tone is {argument name="attire main color" default="silver and light blue"}, but rich color layers show through the layered translucent fabric, exquisite multi-color embroidery details, traditional luxurious jade hair accessories, shimmering silk texture.

Layer 4: Scene and Atmosphere
Majestic misty mountain background, frost-covered peaks, cold and ethereal atmosphere, dense fog, visual cues of sub-zero temperature, grand cinematic proportions.

Layer 5: Interaction and Composition
Dynamic perspective, her bare hand elegantly reaches towards the camera, fingers almost touching the lens, deep depth of field, extreme foreground bokeh, intimate interactive feeling.

Layer 6: Magic Elements and Special Effects
Swarms of shimmering {argument name="magical creature" default="silver spirit butterflies"} (centers dotted with warm amber light), floating crystal petals with faintly warm centers, sparkling white particles mixed with dreamy golden sparks, magical glow, transcendent aura.

Layer 7: Lighting and Technical Specifications
Cinematic cool-tone lighting, overall cool-tone atmosphere, but accompanied by delicate warm-tone contrast accents, 8k resolution, ray tracing, Subsurface Scattering (SSS) effect for skin texture, sharp focus on the eyes, soft diffused moonlight, professional color grading.
```

## Sadie Sink Fitness Lifestyle Commercial

> Minimal fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "scene_type": "lifestyle_fitness",
  "setting": {
    "location": "modern home kitchen",
    "environment": "clean, minimal, bright",
    "lighting": "natural daylight from window"
  },
  "subject": {
    "type": "person",
"Identification": "{argument name=\"subject name\" default=\"Sadie Sink\"}" 
    "position": "leaning against kitchen island",
    "pose": "elbow resting on counter, head resting on hand, winking at camera",
    "expression": "playful and confident",
    "appearance": {
      "hair": {
        "color": "blonde",
        "length": "long",
        "style": "straight, loose"
      }
    },
    "clothing": {
      "top": "{argument name=\"top color\" default=\"Bright Red\"} glitter fitted crop top",
      "bottom": "Bright Red fitted athletic shorts"
    }
  },
  "objects": [
    {
      "type": "protein_powder_container",
      "brand_visible": "Top Secret",
      "label": "The Organic Whey",
      "color": "white container with black label",
      "placement": "on kitchen counter"
    },
    {
      "type": "beverage",
      "description": "orange-colored drink in glass",
      "placement": "on kitchen counter"
    }
  ],
  "camera": {
    "angle": "eye-level",
    "framing": "three-quarter body shot",
    "orientation": "portrait"
  },
  "activity": "posing with fitness supplement in a home setting",
  "mood": "energetic, playful, aspirational",
  "image_style": "fitness lifestyle photography",
  "color_palette": [
    "black",
    "white",
    "neutral kitchen tones",
    "orange accent"
  ]
} 3:4
```

## Ultra-Realistic Beach Portrait with Identity Lock

> Fotogerçekçi, minimal portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "type": "image_generation",
  "style": "ultra_realistic_lifestyle_travel_photography",
  "resolution": "8K",
  "aspect_ratio": "3:4",
  "identity_reference": {
    "use_uploaded_photo": true,
    "face_preservation": "strict",
    "no_facial_modification": true,
    "no_identity_change": true
  },
  "subject": {
    "gender": "young woman",
    "pose": "lying relaxed on the beach in a close, casual portrait, face resting gently on one hand",
    "expression": "serene, calm, vacation mood",
    "hair": {
      "color": "brown",
      "style": "short chanel bob with soft lighter highlights, loose and natural",
      "texture": "smooth and realistic"
    },
    "eyes": "brown",
    "skin": "naturally tanned with warm sunlit glow",
    "makeup": "minimal, natural look with light lip gloss"
  },
  "clothing_and_accessories": {
    "sunglasses": "round sunglasses with thin metallic frame and dark reflective lenses",
    "hat": "wide-brim straw hat decorated with {argument name="hat decoration" default="seashells and starfish"} on the side",
    "jewelry": [
      "gold bracelets with seashell details on the wrist",
      "ring with a bright reflective stone on the finger"
    ]
  },
  "environment": {
    "location": "sunny tropical beach",
    "background": "softly blurred blue ocean with gentle waves, a small boat visible in the distance",
    "ground": "fine sand, lightly covering the feet"
  },
  "pose_details": {
    "legs": "bent backward in a relaxed vacation pose",
    "body_language": "tranquil, relaxed, holiday atmosphere"
  },
  "lighting": {
    "type": "natural sunlight",
    "quality": "warm, soft, realistic",
    "effect": "gentle shadows from the hat, glowing highlights on skin"
  },
  "camera": {
    "shot_type": "close-up lifestyle portrait",
    "lens": "50mm DSLR",
    "focus": "sharp focus on face, sunglasses, jewelry, and skin texture",
    "depth_of-field": "soft background blur"
  },
  "color_palette": {
    "tones": "warm summer colors, natural skin tones, ocean blues, sandy neutrals"
  },
  "aesthetic": {
    "mood": "tropical, relaxed, vacation feeling",
    "style": "high-end travel lifestyle photography",
    "realism": "extreme photorealism with crisp skin, hair, sand, and reflections"
  },
  "constraints": {
    "no_artificial_stylization": true,
    "no_face_distortion": true,
    "no_expression_change": true
  }
}
```

## LINE Sticker Sheet Generation Prompt

> Hayvan görseli üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Using the cat character in this attached image, please create a list image depicting {argument name="Number of Stickers" default="12 types"} of LINE stickers. Please create {argument name="Number of Stickers" default="12 types"} of sticker illustrations, each set with text.
```

## Americana Dive Bar Editorial Scene

> Fotogerçekçi, sinematik fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "generation_request": {
    "meta_data": {
      "tool": "NanoBanana Pro",
      "task_type": "ultra_photoreal_cinematic_editorial_scene",
      "version": "v1.0_AMERICANA_POOL_BAR_EDITORIAL",
      "priority": "high"
    },
    "output_settings": {
      "aspect_ratio": "2:3",
      "orientation": "portrait",
      "resolution": "ultra_high_res",
      "render_style": "cinematic_photorealism",
      "sharpness": "natural",
      "film_grain": "subtle_analog",
      "color_grade": "warm_vintage_film",
      "retouch_level": "editorial_minimal",
      "noise_reduction": "low"
    },
    "hard_constraints": [
      "Exactly TWO human subjects (one male, one female).",
      "Photorealistic only.",
      "No text, no readable logos, no watermarks.",
      "Natural anatomy and proportions.",
      "Cinematic lighting with realistic shadows."
    ],
    "creative_prompt": {
      "scene_summary": "A cinematic, photorealistic scene set inside a vintage American dive bar. A man and a woman stand intimately close at a classic green-felt pool table. The atmosphere is warm, nostalgic, and slightly gritty, evoking Americana editorial photography.\n\nMale subject:\n- Slim build, rugged casual style.\n- Wearing a white tank top under an open, slightly worn denim jacket.\n- Light blue jeans.\n- Brown patterned bandana tied around his head.\n- Light stubble, relaxed but confident demeanor.\n- Holding a pool cue loosely in one hand.\n\nFemale subject:\n- Slim, elegant yet casual appearance.\n- Wearing a black sleeveless top tucked into high-waisted light denim jeans.\n- Wide brown leather belt.\n- White cowboy hat.\n- Patterned bandana scarf tied around her neck.\n- Natural makeup, soft confident expression.\n\nPose & interaction:\n- The man stands slightly behind and to the side of the woman.\n- One of his arms rests gently around her waist.\n- The woman leans lightly against the pool table, one hand resting on its edge.\n- They look into each other’s eyes with subtle intimacy and tension.\n\nEnvironment & props:\n- Green felt pool table in the foreground with a few billiard balls visible.\n- Wooden walls, cabinets, and vintage bar interior details.\n- Softly glowing neon beer signs in the background, out of focus.\n- Classic Americana dive-bar mood.\n\nLighting:\n- Low-key cinematic lighting.\n- Warm tungsten light from above and side.\n- Soft highlights on skin, deep shadows with smooth falloff.\n- Filmic contrast, no harsh specular highlights.\n\nCamera:\n- 35mm lens look.\n- Medium shot, waist-up framing.\n- Shallow depth of field with blurred background.\n- Natural perspective, no distortion."
    },
    "negative_prompt": [
      "cartoon",
      "illustration",
      "anime",
      "cgi",
      "plastic skin",
      "over-retouched faces",
      "distorted anatomy",
      "extra limbs",
      "extra fingers",
      "blurred faces",
      "harsh flash",
      "modern nightclub lighting",
      "text",
      "logo",
      "
    ]
  }
}
```

## Fitness Lifestyle Shot of Ana de Armas in Kitchen

> Minimal fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "scene_type": "lifestyle_fitness",
  "setting": {
    "location": "modern home kitchen",
    "environment": "clean, minimal, bright",
    "lighting": "natural daylight from window"
  },
  "subject": {
    "type": "person",
    "position": "leaning against kitchen island",
    "pose": "elbow resting on counter, head resting on hand, winking at camera",
    "expression": "playful and confident",
    "appearance": {
      "hair": {
        "color": "blonde",
        "length": "long",
        "style": "straight, loose"
      }
    },
    "clothing": {
      "top": "White fitted crop top",
      "bottom": "black loose athletic shorts"
    }
  },
  "objects": [
    {
      "type": "protein_powder_container",
      "brand_visible": "Top Secret",
      "label": "The Organic Whey",
      "color": "{argument name="container color" default="white"} container with black label",
      "placement": "on kitchen counter"
    },
    {
      "type": "beverage",
      "description": "orange-colored drink in glass",
      "placement": "on kitchen counter"
    }
  ],
  "camera": {
    "angle": "eye-level",
    "framing": "three-quarter body shot",
    "orientation": "portrait"
  },
  "activity": "posing with fitness supplement in a home setting",
  "mood": "energetic, playful, aspirational",
  "image_style": "fitness lifestyle photography",
  "color_palette": [
    "White",
    "Black",
    "neutral kitchen tones",
    "orange accent"
  ]
}
```

## Sadie Sink Fitness Lifestyle Photo JSON Prompt

> Minimal fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "scene_type": "lifestyle_fitness",
  "setting": {
    "location": "modern home kitchen",
    "environment": "clean, minimal, bright",
    "lighting": "natural daylight from window"
  },
  "subject": {
    "type": "person",
    "position": "leaning against kitchen island",
    "pose": "elbow resting on counter, head resting on hand, winking at camera",
    "expression": "playful and confident",
    "appearance": {
      "hair": {
        "color": "blonde",
        "length": "long",
        "style": "straight, loose"
      }
    },
    "clothing": {
      "top": "black fitted crop top",
      "bottom": "black fitted athletic shorts"
    }
  },
  "objects": [
    {
      "type": "protein_powder_container",
      "brand_visible": "Top Secret",
      "label": "The Organic Whey",
      "color": "white container with black label",
      "placement": "on kitchen counter"
    },
    {
      "type": "beverage",
      "description": "orange-colored drink in glass",
      "placement": "on kitchen counter"
    }
  ],
  "camera": {
    "angle": "eye-level",
    "framing": "three-quarter body shot",
    "orientation": "portrait"
  },
  "activity": "posing with fitness supplement in a home setting",
  "mood": "energetic, playful, aspirational",
  "image_style": "fitness lifestyle photography",
  "color_palette": [
    "black",
    "white",
    "neutral kitchen tones",
    "orange accent"
  ]
}
```

## Asymmetric Grid Editorial Portrait with Detail Shots

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
LAYOUT: 1+2 asymmetric grid **Hero Image:** Photorealistic portrait of an Eurasian woman with shoulder-length black wavy hair, wearing round brown sunglasses and a cream-colored faux fur coat over a black cashmere turtleneck, blurred urban street background, warm earth tones, cinematic split lighting, 8k, highly detailed texture --ar 9:16 **Detail 1:** Macro shot of the faux fur texture, soft golden light, extreme detail --ar 1:1 **Detail 2:** Close-up of the round sunglasses reflecting the blurred city lights, shallow depth of field --ar 1:1. A stylish handwritten signature {argument name="signature name" default="Willy"} is elegantly and small letters placed at the Bottom Right corner.
```

## New Chinese Style Portrait with Image Consistency Requirement

> Sinematik, minimal portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Ensure the person in the image maintains the facial features of the photo 

Subject:
Young East Asian woman, close-up portrait.
Expression: Gently smiling, face directly towards the camera
Features: Delicate and translucent skin texture, natural and clear makeup.

Hair, Makeup & Accessories:
Hair: Black hair combed back and pinned up.
Hair accessories: Hair is carefully decorated with traditional Chinese paper-cut artwork in {argument name="hair accessory color" default="red"}, with simple and elegant patterns.
Jewelry: Wearing a single strand pearl necklace, with small gold stud earrings on the earlobes.

Attire:
{argument name="attire style" default="Red silk Qipao"} (Qipao), with traditional mandarin collar and frog button details.

Lighting:
Warm side light (Golden Hour), light source entering from the left side of the frame.
Light casts soft, warm shadows on the face and neck, creating a sense of dimension and luminescence.
High contrast, warm, festive, and intimate atmosphere.

Composition & Environment:
Vertical orientation.
Foreground: The left side of the frame is surrounded by a defocused (Bokeh) frame of thicker red paper-cut art (floral branch pattern), adding depth.
Background: Deep red, pure, and blurred background. Also includes some light and shadow effects.
Shallow depth of field, focus sharply concentrated on the person's face and eyes.

Style & Medium:
High-quality commercial portrait photography, cinematic lighting effects.
New Chinese Style aesthetic, festive atmosphere (Chinese New Year).
8k resolution, ultra-high definition details.
```

## High-Fashion Winter Editorial on Ice Block

> Fotogerçekçi, sinematik moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
High-fashion winter editorial portrait of a young woman sitting on a sculpted block of ice in a vast snowy alpine landscape. She is wearing a {argument name="jacket color" default="black"} oversized puffer jacket, white wide-leg snow pants, white luxury winter boots with red laces, and a plush white fur hat covering her ears. Her pose is relaxed yet powerful, legs apart, with one gloved hand resting gently against her cheek. The environment features dramatic snow-covered alpine mountains in the distance, smooth rolling snowdrifts in the foreground, and an overcast sky providing soft, diffused natural light. Cool blue and white color palette, ultra-clean minimal composition, cinematic mood, premium luxury fashion editorial aesthetic, sharp focus, realistic fabric and ice textures, editorial photography style, 85mm lens look, shallow depth of field, ultra-high resolution, photorealistic.",
"style": "fashion editorial photography",
"lighting": "soft diffused natural light, overcast winter sky",
"camera": {
"lens": "85mm",
"depth_of_field": "shallow",
"focus": "sharp subject focus"
},
"color_palette": [
"cool blue",
"white",
"soft gray",
"deep black"
],
"quality": "ultra-high resolution",
"realism": "photorealistic",
"composition": "minimal, centered subject, cinematic framing.
```

## High-End Commercial Portrait with New Chinese Aesthetic

> Fotogerçekçi, lüks portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
1. Macro Style and Medium
- Core Medium: High-end Commercial Photography
- Aesthetic School: New Chinese Style, Festive Fashion Editorial

2. Subject and IP Identity
- Core Subject: Close-up profile of a young East Asian woman
- IP/Celebrity Lock: Wearing a {argument name="clothing color" default="red"} Cheongsam, adorned with a pearl necklace and red floral earrings

3. World Logic and Physics
- Physical Laws: Real optical projection, facial light and shadow conforming to facial contours
- Spatial Composition: Eye-level perspective, extremely close proximity

4. Data and Information Layer
- Text Extraction: No text
- Brand and Symbols: {argument name="foreground element" default="Red paper-cut art foreground"} - including crane, butterfly, and peony patterns

5. Material and Texture
- Core Materials: Hyper-realistic skin texture, matte cardstock, warm pearls
- Tactile Details: Visible vellus hair backlit, subsurface scattering effect

6. Light and Atmosphere
- Lighting Model: Gobo projection lighting (Projected shadows) - complex cutout patterns of light and shadow cast onto the person's face
- Overall Atmosphere: Warm golden hour side backlight, high-saturation festive red tones, dreamy yet clear

7. Technical Parameters
- Lens and Rendering: 85mm-100mm Macro lens, shallow depth of field, foreground bokeh
- Composition Instruction: Framed composition, --ar 3:4
```

## High-Angle Fashion Editorial on Skyscraper Rooftop Ledge

> Fotogerçekçi, sinematik moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "meta": {
    "aspect_ratio": "4:5",
    "quality": "ultra_photorealistic",
    "resolution": "8k",
    "camera": "DSLR camera",
    "lens": "24mm wide-angle",
    "style": "high-end editorial fashion photography, cinematic urban realism, natural daylight"
  },
  "scene": {
    "location": "skyscraper rooftop ledge",
    "environment": [
      "concrete building ledge with expansion joints",
      "glass facade of adjacent skyscraper reflecting city",
      "dizzying vertical drop to city street below",
      "traffic and cars visible on multi-lane road",
      "dense urban landscape with various buildings",
      "clear daylight sky"
    ],
    "time": "day",
    "atmosphere": "daring, stylish, vertiginous, high-altitude urban energy"
  },
  "lighting": {
    "type": "natural daylight",
    "key_light": "bright sun from upper left",
    "fill_light": "ambient light reflecting off buildings",
    "contrast": "high contrast between bright ledge and deep shadows of the street below",
    "effect": "sharp shadows, realistic highlights on leather and wool textures"
  },
  "camera_perspective": {
    "pov": "high-angle shot, looking down",
    "angle": "steep downward tilt",
    "framing": "full body of subject on ledge, expansive view of street below",
    "distance": "medium distance",
    "focus": "sharp focus on subject, deep depth of field showing city details"
  },
  "subject": {
    "gender": "female",
    "age": "late 20s / early 30s",
    "ethnicity": "mixed race / Black",
    "body": {
      "pose": "lying on back on narrow concrete ledge, head tilted back, one leg straight, one slightly bent",
      "posture": "relaxed yet controlled, confident",
      "expression": "calm, confident gaze upwards, protected by sunglasses"
    },
    "hair": {
      "color": "dark brown / black",
      "style": "voluminous curly high bun (pineapple updo)",
      "texture": "natural curls"
    },
    "face": {
      "accessories": {
        "sunglasses": "oversized tortoiseshell cat-eye sunglasses",
        "earrings": "small gold hoop earrings"
      }
    },
    "outfit": {
      "coat": {
        "type": "long oversized wool coat",
        "color": "{argument name="coat color" default="brown / taupe"}",
        "texture": "heavy wool fabric, realistic folds and drape"
      },
      "dress": {
        "type": "strapless midi dress",
        "color": "beige / nude",
        "material": "soft leather or faux leather",
        "fit": "fitted",
        "details": "visible seam lines, slight creases"
      },
      "gloves": {
        "type": "short leather gloves",
        "color": "black",
        "material": "smooth leather"
      },
      "boots": {
        "type": "heeled ankle boots",
        "color": "black",
        "material": "leather",
        "style": "pointed toe"
      },
      "bag": {
        "type": "quilted leather shoulder bag with chain strap (Chanel style)",
        "color": "black",
        "placement": "resting "
      }
    }
  }
}
```

## Rustic Luxury Fashion Shot with YSL Handbag

> Fotogerçekçi, sinematik moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_generation_prompt": {
    "subject": {
      "description": "Elegant young woman sitting relaxed in a wicker chair",
      "hair": "Long wavy honey blonde hair with highlights",
      "attire": "Black halter-neck bodysuit with keyhole cutout, floor-length flowing {argument name="skirt color" default="white"} satin skirt, black strappy high heels",
      "accessories": "Gold hoop earrings, rings"
    },
    "props": {
      "main_item": "Black quilted Saint Laurent (YSL) handbag with gold logo placed on the stone floor"
    },
    "environment": {
      "setting": "Rustic Mediterranean stone courtyard",
      "background": "Textured stone wall, wooden beam, potted lush green plants with purple flowers",
      "flooring": "Natural stone pavement"
    },
    "lighting": {
      "type": "Golden hour, warm natural sunlight",
      "shadows": "Soft sun-drenched shadows"
    },
    "technical_specs": {
      "resolution": "Ultra-high resolution, 12K image",
      "quality_tags": "Highly detailed, realistic, photorealistic, sharp focus, 8k textures",
      "file_type": "PNG format",
      "camera_style": "Editorial fashion photography, cinematic composition, depth of field"
    }
  }
}
```

## Sadie Sink Macro-Portrait in Snow JSON Prompt

> Portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "image_manifest": {
    "version": "4.0_Atomic",
    "global_config": {
      "aspect_ratio": "3:4",
      "compositional_style": "Macro-Portrait / Editorial",
      "output_fidelity": "Unprocessed RAW Photography"
    },
    "data_modules": {
      "subject_biometrics": {
        "identity_reference": "Sadie Sink ",
        "fidelity_rules": [
          "Preserve 1:1 facial geometry",
          "Maintain natural body mass index",
          "Strict identity consistency"
        ],
        "surface_anatomy": {
          "texture": "Non-idealized skin grain",
          "details": ["Pores", "Micro-veins", "Natural skin variations"],
          "post_processing": "Zero-smoothing / Zero-filter"
        },
        "kinesics": {
          "expression": "Genuine peak-joy smile",
          "eye_contact": "Direct to lens",
          "pose": "Recumbent snow-angel spread"
        }
      },
      "apparel_stack": {
        "base_layer": {
          "item": "Ribbed knit jumpsuit",
          "color": "Bright Red ",
          "physics": "Elastic tension following body contours"
        },
        "outer_shell": {
          "item": "Open Bright Red  fur coat",
          "features": ["Voluminous collar", "Fur cuffs"],
          "state": "Lightly dusted with snow"
        },
        "accessories": {
          "neck": "Fringed light scarf (spread on snow surface)",
          "lower_leg": "White scrunched knitted warmers",
          "feet": "Textured brown fur Ugg-style boots"
        }
      },
      "physics_engine": {
        "environment": "Deep, high-density fresh powder snow",
        "lighting_model": {
          "source": "Natural outdoor overcast/winter sun",
          "properties": ["Soft shadows", "High dynamic range", "Authentic cold-tone"]
        },
        "material_rendering": {
          "fabrics": "Defined weave patterns",
          "hair_fur": "Individual strand separation",
          "snow": "Crystalline structure with subsurface scattering"
        }
      },
      "optical_constraints": {
        "camera": {
          "focal_length": "85mm Prime",
          "aperture": "f/1.8 (Shallow Depth of Field)",
          "focus": "Pin-sharp on subject's irises"
        },
        "framing": {
          "type": "Close-up",
          "view": "Full-face visibility",
          "perspective": "Direct overhead look-down"
        }
      }
    },
    "exclusion_array": {
      "forbidden_styles": ["CGI", "Airbrushed", "Digital Painting", "Stylized Anime", "Exaggerated Beauty"],
      "forbidden_artifacts": ["Plastic skin", "Anatomical distortion", "Fabric blurring"]
    }
  }
}
```

## Fitness Product Showcase Card Grid Prompt

> Minimal, lüks kolaj üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Fitness product showcase, SNS feed, 4:5 ratio, 
LAYOUT: Card-based design, uniform cards (3x2 grid) with image and text.
CARD STRUCTURE:
- TOP (70%): Model image, fitness product in use.
- BOTTOM (30%): Product name, brief description, call to action button ("Shop Now").
PRODUCT & MODEL:
- Eastern European woman, early 20s, fit and toned, displaying a range of fitness products across 6 cards.
- Each card showcases a different product: resistance bands, yoga mat, protein shaker, wireless headphones, smart watch, athletic shoes.
- Model poses: dynamic, engaging, reflecting different workout activities.
BACKGROUND:
- Each card features a minimalist background, showcasing the product: clean studio, blurred gym setting, natural outdoor environment.
COLOR PALETTE:
- Dominant: #F8F8F8 (off-white), #20262E (dark teal)
- Accent: #74C69D (light cyan), #B0DAFF (light blue)

COMPOSITION & TONE:
- Consistent product focus across all cards.
- Dynamic angles, emphasizing the fitness lifestyle.
- Modern, bold, athletic glamour.

CAMERA: Canon EOS R5, 35mm f/1.4, shallow depth of field, soft studio lighting, beauty retouching.

STYLE: Fitness glamour, athletic sensuality, empowering confidence, viral-worthy allure. Each card has a stylish handwritten signature "Willy" elegantly placed in small letters at the bottom right corner.

Keywords: card grid, fitness product, athletic wear, athletic glamour, tonal color palette, portrait photography.. A stylish handwritten signature Willy is elegantly and small letters placed at the Bottom Right corner
```

## Paparazzi Flash Photography Portrait with Masquerade Mask

> Fotogerçekçi portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "prompt_structure": {
    "subject_description": {
      "demographics": "Young woman, approximately early 20s, Caucasian.",
      "hair": "Long, voluminous dark brown hair, loose blowout style with a deep side part, cascading over the left shoulder.",
      "face": "Symmetrical features, soft glamour makeup, defined eyebrows, mascara, rosy cheeks, glossy nude-pink lips, calm and confident expression.",
      "pose": "Standing three-quarter view, leaning slightly against a stone railing, right hand raised holding a mask near the face, left arm relaxed by her side."
    },
    "attire_and_accessories": {
      "outfit": "Form-fitting {argument name="dress material" default="silver sequin"} midi dress, spaghetti straps, glittering texture reflecting light.",
      "accessories": [
        "Holding a silver and black filigree Venetian masquerade mask in right hand.",
        "Thin silver diamond tennis necklace.",
        "Thin silver bangle bracelet on left wrist."
      ]
    },
    "environment_and_atmosphere": {
      "setting": "Outdoor balcony or terrace at night, stone railing visible in foreground.",
      "background": "Dark night sky, vague architectural silhouettes in the distance, low-light urban ambience.",
      "lighting": "Direct camera flash photography, hard lighting on the subject, strong contrast with the dark background, realistic shadow cast behind the subject."
    },
    "technical_specifications": {
      "image_quality": "4k, 8k, UHD, photorealistic, hyper-detailed, raw photo.",
      "camera_style": "Shot on 35mm film, Fujifilm styling, paparazzi aesthetic, flash photography.",
      "focus": "Sharp focus on the face and eyes, slight depth of field blurring the dark background.",
      "texture": "High fidelity textures on the sequins, skin pores visible, realistic hair strands."
    }
  }
}
```

## Surreal Skincare Before/After Editorial with Miniature Figures

> Fotogerçekçi, sinematik 3B sahne üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Before and after comparison, side-by-side split layout, surreal editorial fashion.

LAYOUT: Side-by-side split (50/50) showcasing skincare transformation.

LEFT PANEL (Before): Extreme close-up of a woman's face, light warm beige skin tone, natural pores visible, slight imperfections, relaxed gaze. Muted rose lips, soft brown hair framing the face. Miniature figures in white lab coats with pink gloves are "working" on her skin: one figure with a magnifying glass inspecting pores, another with a small brush applying product.

RIGHT PANEL (After): Same woman, same pose, skin now flawlessly smooth, radiant with a healthy glow. Imperfections vanished, makeup perfectly applied by the miniature figures, who now pose proudly with miniature awards. Eyes are more captivating, lips glossier.

COLOR PALETTE:

*   Skin Tones: Light warm beige, enhanced luminosity in "After" panel.
*   Accents: Soft pink gloves, light blue surgical masks (both panels), miniature gold awards in the "After" panel.
*   Background: Neutral beige, slightly brighter in the "After" panel.

STYLE: High-fashion beauty editorial with conceptual surrealism, before-and-after skincare transformation, ultra-realistic, photorealistic, cinematic lighting, 8K resolution, hyper-detailed texture, sharp focus, sensual and seductive.

Keywords: skincare editorial, before and after, surreal beauty, miniature figures, flawless skin, radiant glow, light warm beige, soft pink, comparison layout.. A stylish handwritten signature {argument name="signature name" default="Willy"} is elegantly and small letters placed at the Bottom Right corner
```

## Animal Texture Product Marketing Shot Generator

> Fotogerçekçi, minimal hayvan görseli üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A high-quality studio photograph of a {argument name="brand name" default="[BRAND]"} fully covered in ultra-realistic {argument name="animal texture" default="[ANIMAL]"} texture (e.g., fur, feathers, skin, or scales), placed against a soft neutral background. The object’s original shape, key design elements, and brand identity remain clearly visible beneath the animal’s organic surface. Integrate the official logo of the brand prominently into the composition. Automatically generate a compelling and brand-appropriate slogan that draws symbolic inspiration from the animal’s qualities and matches the tone of a premium advertising campaign. The image must feature clean composition, soft shadows, minimalist styling, professional lighting, and highly detailed textures—each hair, scale, or wrinkle should be visible in sharp detail. Format 1:1.
```

## Luxury 3D Chocolate Diorama Advertisement

> Lüks, stüdyo ışıklı 3B sahne üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Exquisite chocolatier presenting a luxurious 3D miniature chocolate diorama display, wearing a velvet gown and gemstone jewelry. Her radiant smile catches studio lighting as she unveils a vertical chocolate visualization featuring seven miniature scenes - cocoa bean plantations under sunny skies, chocolate waterfalls, decadent truffle assortments, chocolate sculpting studios, and molten lava cake explosions. Each diorama level displays cocoa percentage readings in elegant typography, tasting notes designed like delicate jewelry pieces, and origin indicators. The backdrop features ambient LED lighting creating a gourmet, high-tech studio atmosphere. Shot with Canon EOS R5, 85mm f/1.2, shallow depth of field creating creamy bokeh. The composition includes chocolate pairing suggestions floating as holographic elements - {argument name="pairing 1" default="red wine for dark chocolate"}, {argument name="pairing 2" default="hazelnut liqueur for milk chocolate"}. Color palette transitions from warm golden browns for caramel scenes to rich dark hues for dark chocolate. The entire setup resembles a luxury food tech display, perfect for social media sharing, combining culinary precision with sensual sophistication and cutting-edge aesthetic appeal. Color palette: (Section 10) - Warm golden browns (#A67B5B, #8B5A2B, #654321) to rich dark hues (#3D2B1F, #2A1A0A, #100804). Style keywords: gourmet advertising, chocolate photography, food tech display, sensual dessert, culinary artistry.. A stylish handwritten signature {argument name="signature name" default="Willy"} is elegantly and small letters placed at the Bottom Right corner
```

## Paparazzi Aesthetic Night Portrait with Flash

> Fotogerçekçi portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
"subject_description": {
      "demographics": "Young woman, approximately early 20s, Caucasian.",
      "hair": "Long, voluminous dark brown hair, loose blowout style with a deep side part, cascading over the left shoulder.",
      "face": "Symmetrical features, soft glamour makeup, defined eyebrows, mascara, rosy cheeks, glossy nude-pink lips, calm and confident expression.",
      "pose": "Standing three-quarter view, leaning slightly against a stone railing, right hand raised holding a {argument name=\"mask type\" default=\"Venetian masquerade mask\"} near the face, left arm relaxed by her side."
    },
    "attire_and_accessories": {
      "outfit": "Form-fitting {argument name=\"dress color\" default=\"silver\"} sequin midi dress, spaghetti straps, glittering texture reflecting light.",
      "accessories": [
        "Holding a silver and black filigree Venetian masquerade mask in right hand.",
        "Thin silver diamond tennis necklace.",
        "Thin silver bangle bracelet on left wrist."
      ]
    },
    "environment_and_atmosphere": {
      "setting": "Outdoor balcony or terrace at night, stone railing visible in foreground.",
      "background": "Dark night sky, vague architectural silhouettes in the distance, low-light urban ambience.",
      "lighting": "Direct camera flash photography, hard lighting on the subject, strong contrast with the dark background, realistic shadow cast behind the subject."
    },
    "technical_specifications": {
      "image_quality": "4k, 8k, UHD, photorealistic, hyper-detailed, raw photo.",
      "camera_style": "Shot on 35mm film, Fujifilm styling, paparazzi aesthetic, flash photography.",
      "focus": "Sharp focus on the face and eyes, slight depth of field blurring the dark background.",
      "texture": "High fidelity textures on the sequins, skin pores visible, realistic hair strands."
    }
  }
```

## Avant-garde Conceptual Photography: Bio-Digital Kintsugi Portrait

> Lüks portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
"technical_parameters": {
"aspect_ratio": "4:5",
"camera": "Phase One XF, 80mm prime lens, ultra-sharp detail, analog film grain.",
"style": "Avant-garde conceptual photography. High-end editorial, NO kitsch."
},
"artistic_vision": {
"concept": "The Stillness of the Void. A sovereign woman becoming one with bio-digital architecture.",
"palette": "Midnight indigo, slate grey, oxidised silver, and deep charcoal. The ONLY warmth is the 24k gold leaf.",
"mood": "Silent, monumental, intensely meaningful. A soul-portrait of survival."
},
"the_subject": {
"presence": "An exceptionally beautiful woman (early 30s) with sharp, aristocratic features. No generic model face.",
"pose": "PROFILE SHOT. She is looking away, chin slightly raised, gaze fixed on the infinite. This eliminates the 'staring at camera' effect.",
"kintsugi": "Physical, jagged fissures in the skin filled with real, crusty gold leaf. It looks like a repaired ancient statue coming to life."
},
"the_integrated_architecture": {
"iris_van_herpen_lattice": "Complex 3D bio-digital mesh in translucent indigo and slate. It flows around her body like frozen dark energy.",
"mechanical_baroque": "Subtle, dark-silver filigree. Fine mechanical lace that follows the curve of the jaw and spine. Zero steampunk gears—only high-jewelry baroque elegance."
},
"lighting_chiaroscuro": {
"execution": "Extreme contrast. Hard light from a single side. The gold cracks do NOT glow like lamps; they only catch the external light with a rich, metallic shimmer."
},
"negative_prompt": "smiling, bald, looking at camera, neon glow, plastic textures, steampunk gears, cheap fantasy, purple bucket-fill, blurry, generic, cow-like stare."
}
```

## Modern Luxury Lifestyle Portrait of a Man in a Garden

> Lüks portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Concept & Mood
Modern luxury lifestyle portrait with calm masculine confidence. The atmosphere feels refined, relaxed, and affluent, capturing a peaceful moment of leisure in a private villa garden. The mood is composed, confident, and aspirational — elegant without being flashy.
Subject
Adult man (late 20s to mid-30s) with a well-groomed masculine appearance. He has thick, styled {argument name="hair color" default="dark brown"} hair swept back with natural volume, and a neatly trimmed {argument name="beard type" default="full beard"}.
```

## Dynamic Hyper-Realistic Biryani Hero Shot (JSON)

> Fotogerçekçi, sinematik fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "food_photography_series": {
    "subject":  (biryani)",
    "technical_specs": {
      "style": "Hyper-realistic hero shot",
      "aspect_ratio": "3:4",
      "lighting": "Cinematic / Studio"
    },
    "variations": [
      {
        "theme": "Spicy chicken biryani",
        "sauce": "Spicy green chili and curd  ",
        "accents": ["chili threads", "Sichuan pepper flakes"],
        "background": "Dark smoky red",
        "prompt": "Hyper-realistic hero shot of spicy fusion chicken leg peice hovering mid-air, with biryani rice erupting in dynamic splashes around firm chicken peice  dry fruits and greens are enveloped in fiery motion, accented by chili threads and Sichuan pepper flakes. Dramatic high-contrast lighting and a dark smoky red background create a bold, modern, high-impact biryani commercial visual"
      }
    ]
  }
}
```

## Tropical Beach Editorial Portrait in Floral Bikini

> Minimal portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "scene_overview": {
    "setting": "Tropical beach during daytime",
    "environment": "White sandy shoreline with turquoise ocean water and gentle waves",
    "background_elements": [
      "Clear blue sky with no visible clouds",
      "Two small rocky islands visible on the horizon",
      "Several beachgoers walking and swimming in the distance"
    ],
    "atmosphere": "Relaxed, summery, vacation-like, serene"
  },
  "primary_subject": {
    "type": "Human",
    "gender_presentation": "Female",
    "age_range": "Young adult",
    "pose": "Seated on the sand with legs bent to the side, one hand resting behind for support, the other touching the neck",
    "expression": "Calm, neutral, slightly contemplative",
    "gaze_direction": "Looking slightly off-camera toward the horizon"
  },
  "appearance_details": {
    "skin_tone": "Light, sun-kissed",
    "body_type": "Slim, athletic, toned",
    "hair": {
      "color": "Blonde",
      "length": "Long",
      "style": "Loose, natural, slightly windswept",
      "accessory": "White tropical flower tucked behind one ear"
    },
    "facial_features": {
      "makeup": "Minimal or natural",
      "expression_details": "Relaxed facial muscles, soft eyes"
    }
  },
  "clothing_and_accessories": {
    "outfit": {
      "type": "Bikini",
      "style": "Triangle top with tie-side bottoms",
      "pattern": "{argument name="bikini pattern" default="Floral"}",
      "colors": ["Blue", "Yellow", "White"],
      "material_appearance": "Smooth, lightweight swim fabric"
    },
    "jewelry": "None visible",
    "footwear": "Barefoot"
  },
  "lighting_and_color": {
    "lighting_type": "Natural sunlight",
    "light_direction": "Overhead and slightly angled, casting soft shadows",
    "color_palette": [
      "Bright blue",
      "Turquoise",
      "White",
      "Warm sand beige",
      "Yellow accents"
    ],
    "contrast": "High clarity with vibrant, saturated colors"
  },
  "camera_and_composition": {
    "camera_angle": "Slightly low to eye-level",
    "framing": "Medium-full body shot",
    "depth_of_field": "Moderate; subject in sharp focus, background slightly softened",
    "orientation": "Vertical",
    "composition_style": "Rule of thirds with subject placed prominently in the foreground"
  },
  "mood_and_aesthetic": {
    "mood": "Peaceful, confident, carefree",
    "aesthetic_style": "Travel photography, lifestyle, tropical editorial",
    "emotion_evoked": "Freedom, relaxation, summer joy"
  },
  "image_quality": {
    "sharpness": "High",
    "resolution_appearance": "Clear and detailed",
    "noise": "Minimal to none",
    "overall_quality": "Professional, social-media-ready"
  },
  "usage_prompt_tags": [
    "tropical beach",
    "summer lifestyle",
    "natural light photography",
    "floral bikini",
    "travel aesthetic",
    "relaxed pose",
    "coastal scenery"
  ]
}
```

## Stylish Man on European Cobblestone Street Prompt

> Sinematik, minimal şehir ve sokak sahnesi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A stylish handsome man sitting on a vintage bench on a European cobblestone street during evening, wearing a brown tailored coat over a navy blue high-neck sweater, brown trousers, and clean white sneakers. Warm street lamps glowing, soft bokeh lights in the background, people walking casually behind him, elegant old European architecture, shallow depth of field, cinematic lighting, realistic photography, sharp focus on subject, aesthetic urban mood, 35mm lens, ultra-detailed, natural skin tones.
```

## Luxury Mediterranean Balcony Lifestyle Photo

> Fotogerçekçi, lüks fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "type": "image_generation_prompt",
  "output_settings": {
    "resolution": "8K resolution",
    "quality": "ultra-high resolution",
    "detail_level": "highly detailed, realistic",
    "format": "PNG format (if supported)"
  },
  "style": "photorealistic luxury lifestyle photography",
  "subject": {
    "gender": "female",
    "age_range": "mid-20s to early-30s",
    "pose": "standing relaxed, weight on one leg",
    "expression": "soft natural smile",
    "gaze": "looking toward camera",
    "hair": {
      "color": "warm blonde",
      "length": "long",
      "style": "loose waves, center-parted"
    },
    "skin_tone": "light to lightly tanned, even complexion",
    "clothing": {
      "dress": {
        "color": "ivory / off-white",
        "type": "form-fitting midi dress",
        "details": [
          "structured bodice",
          "wide straps",
          "corset-inspired seams",
          "thigh-high slit on one side"
        ]
      },
      "shoes": {
        "type": "high-heeled sandals",
        "color": "bright {argument name="shoe color" default="orange"}",
        "heel": "stiletto"
      },
      "accessories": [
        "champagne flute with rosé wine"
      ]
    }
  },
  "environment": {
    "location_type": "luxury terrace or balcony",
    "setting": "coastal Mediterranean city",
    "background_elements": [
      "marina filled with yachts",
      "turquoise-blue sea",
      "hillside city with pastel buildings",
      "green mountains in the distance"
    ],
    "foreground_elements": [
      "modern beige outdoor sofa",
      "glass balcony railing",
      "wooden deck flooring"
    ]
  },
  "lighting": {
    "type": "natural daylight",
    "time_of-day": "late morning or early afternoon",
    "quality": "bright, soft, evenly diffused",
    "shadows": "minimal, natural"
  },
  "camera": {
    "shot_type": "full-body portrait",
    "angle": "eye-level",
    "lens": "35mm–50mm equivalent",
    "depth_of_field": "moderate, subject sharp with softly detailed background",
    "capture_quality": [
      "8K resolution",
      "ultra-high resolution",
      "high dynamic range"
    ]
  },
  "color_palette": {
    "primary_colors": [
      "ivory white",
      "soft beige",
      "Mediterranean blue"
    ],
    "accent_colors": [
      "coral orange",
      "rosé pink",
      "terracotta rooftops"
    ]
  },
  "mood": [
    "elegant",
    "luxurious",
    "relaxed",
    "vacation lifestyle"
  ],
  "quality_tags": [
    "8K resolution",
    "ultra-high resolution",
    "highly detailed",
    "ultra realistic",
    "sharp focus",
    "professional photography",
    "editorial fashion style"
  ],
  "negative_prompt": [
    "cartoon",
    "illustration",
    "anime",
    "low resolution",
    "pixelated",
    "blurry",
    "overexposed",
    "distorted anatomy",
    "extra limbs",
    "unnatural skin texture",
    "harsh shadows"
  ]
}
```

## Luxury Boat Alpine Lake Editorial Photo Prompt

> Fotogerçekçi, sinematik fotoğraf üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Create a hyper-realistic editorial photo using my uploaded image for the man's face, hair, and appearance. An elegant man relaxing on a luxury wooden boat on a calm alpine lake, surrounded by mountains, European lakeside villages, and lush greenery. Golden afternoon sunlight, warm tones reflecting on crystal-clear blue water. He wears a light beige suit with an open shirt (no tie), dark sunglasses, and a luxury watch, confident and sophisticated. High-fashion magazine style, natural lighting, cinematic realism, premium photography quality.
```

## Realistic Macro Photograph of an Ear with Earring

> Fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A realistic macro photograph of a woman’s ear wearing a circular metallic earring. Captured with a 90 mm macro lens at f/4, 1:2 magnification, in soft diffused daylight from a nearby window. The earring’s reflective surface shows natural specular highlights and faint fingerprints. Skin texture, fine pores, and peach fuzz are visible on the earlobe, with shallow depth of field causing smooth bokeh in background hair. Lighting from top-left creates natural highlight rolloff, with subtle shadow under the ring and neutral daylight color balance around 5400 K.
```

## Streetwear Photography in Urban Alleyway

> Sinematik, minimal moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A full-body shot of a stylish young Asian man standing in a colorful urban alleyway. He is wearing an oversized {argument name="hoodie color" default="lavender"} zip-up hoodie over a light grey t-shirt, paired with bright mustard yellow cargo jogger pants and clean white sneakers. He has wavy black hair, wearing dark round sunglasses, and posing with hands in his pockets. The background features vibrant multi-colored walls in shades of orange, blue, and yellow. High-resolution streetwear photography, cinematic lighting, 8k, sharp focus
```

## Candid Parisian Café Portrait with Silver Hair

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A candid lifestyle portrait of a young woman with short {argument name="hair color" default="silver-gray"} hair sitting at a classic Parisian café by a large window. She is wearing a soft {argument name="blouse color" default="cream"} blouse with a delicate bow-tie neckline and high-waisted beige trousers, with a light trench coat draped casually over the back of her chair. She holds a white ceramic coffee cup with both hands, gazing thoughtfully out the window with a calm, elegant expression.
The setting features a cobblestone Paris street outside, Haussmann-style buildings with wrought-iron balconies, and subtle city details softly blurred in the background. Natural daylight streams through the window, creating gentle highlights and soft shadows on her face. Warm neutral color palette, minimalist composition, cozy European café atmosphere, shallow depth of field, realistic skin tones and fabric textures, cinematic lifestyle photography, editorial aesthetic, 50mm lens look, ultra-high resolution, photorealistic.
```

## Black and White Male Editorial Portrait Collage JSON Prompt

> Minimal kolaj üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
"image_type": "studio portrait collage",
"layout": {
"structure": "3x3 grid",
"aspect ratio": "2:3",
"orientation": "vertical",
"spacing": "even margins between frames",
"consistency": "same subject and styling across all frames"
},
"subject": {
"count": 1,
"gender_presentation": "male",
"age_range": "late 20s to early 30s",
"ethnicity": "unclear / ambiguous",
"build": "athletic, lean",
"hair": {
"color": "dark brown",
"style": "short sides with voluminous swept-back top",
"texture": "smooth with natural wave"
},
"facial_hair": {
"type": "light stubble",
"density": "low to medium"
},
"wardrobe": {
"top": "long-sleeve knit sweater",
"color": "black",
"fit": "slim fit",
"texture": "fine ribbed or waffle knit"
}
},
"expressions_and_poses": [
"smirking with hand on chin",
"pulling sweater collar to mouth",
"thoughtful side gaze with hand near lips",
"animated mid-gesture with expressive hands",
"boxing/fist-forward dynamic pose",
"finger-to-lips 'shh' gesture",
"direct gaze with pointing finger",
"mock pain or exaggerated discomfort expression",
"head resting on hand, fatigued or bored"
],
"composition": {
"framing": "medium close-up to medium shot",
"camera_angle": "eye-level",
"cropping": "consistent head-and-torso framing",
"negative_space": "minimal, subject-centered"
},
"lighting": {
"style": "studio",
"setup": "single key light with soft fill",
"direction": "front-left dominant",
"contrast": "medium to high",
"shadow_quality": "soft-edged shadows with sculpted facial definition"
},
"color_and_tone": {
"palette": "monochrome",
"treatment": "black and white",
"contrast": "high contrast",
"midtones": "well-preserved skin detail",
"highlights": "controlled, non-blown"
},
"background": {
"type": "seamless studio backdrop",
"color": "dark gray to near-black",
"texture": "smooth, matte",
"distractions": "none"
},
"technical_details": {
"lens_equivalent": "50mm–85mm portrait range",
"depth_of_field": "moderate, subject fully in focus",
"sharpness": "high",
"grain": "minimal to none",
"resolution": "high-resolution editorial quality"
},
"artistic_style": {
"genre": "fashion/editorial portraiture",
"mood": "confident, playful, expressive",
"influences": "modern menswear editorial, actor portfolio photography",
"storytelling": "personality exploration through varied expressions"
},
"post_processing": {
"skin_retouching": "natural, minimal",
"contrast_curve": "strong S-curve",
"clarity": "moderate",
"vignette": "subtle or none"
},
"typography": {
"present": false
},
"overall_aesthetic": "clean, masculine, contemporary studio portrait series optimized for branding, modeling, or editorial use"
}
```

## Cinematic Portrait in Rainy Paris

> Fotogerçekçi, sinematik portre üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
A hyper-realistic, cinematic full-body portrait of a person, 100% using the uploaded reference image for face, identity, and facial features (do not alter facial structure or expression). Captured with an 85mm lens at f/2.0 for shallow depth of field. The scene takes place on a moody, overcast day in Paris. The subject stands casually, leaning against a massive vertical riveted grey steel industrial column positioned on the right side of the frame. Hands tucked into pockets, one leg crossed over the other in a relaxed, confident stance. The subject wears a sophisticated monochromatic all-black outfit: a long structured wool overcoat, fitted black turtleneck, belted black trousers, and sturdy black leather boots. Lighting is soft, diffused, and shadowless, typical of a rainy afternoon, creating a somber, elegant atmosphere. In the background, the Eiffel Tower appears softly in the distance with heavy bokeh and atmospheric mist, partially obscured by a horizontal metal railing and blurred autumn trees. The ground is wet slick asphalt with high-fidelity reflective surfaces, showing subtle reflections of the subject and sky. The steel column displays detailed weathering, rivets, and texture. Desaturated cinematic color palette with muted greys, browns, and deep blacks. Ultra-detailed textures, professional photography realism, 8K resolution, cinematic quality.
```

## Miniature Construction Site Product Ad

> Fotogerçekçi 3B sahne üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
A miniature construction crew assembling {argument name="product name" default="[PRODUCT]"} like a skyscraper. Cranes, scaffolding, sparks flying. Playful but hyper-real, brand-campaign ready.
```

## Luxury Korean Skincare Advertisement Prompt

> Lüks fotoğraf üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Luxury Korean skincare advertisement, SNS feed, 4:5 ratio.

LAYOUT: Centered (main product as hero) + Orbital (supporting elements surrounding)
DIRECTION: Radial arrangement - complementary products orbiting the hero product at varying distances

BACKGROUND: Dark marble surface with veining, black lacquer tray, traditional Korean silk fabric accent, subtle silver leaf scattered

PRODUCT:
- Overhead shot
- Sleek glass containers
- Silver applicator

DYNAMIC: Vapor rising from the main product (subtle), silver sparkle accents
TONE: Luxury dark - black/charcoal base with cool silver and traditional white porcelain contrast
STYLE: Luxury + Modern hybrid, traditional Korean beauty

TEXTURE DETAILS:
- Visible marble veins
- Smooth lacquer patina
- Glass reflection variations
- Woven silk texture

TYPOGRAPHY: Brand name in elegant calligraphy style, silver foil effect, Korean + English

CAMERA: Hasselblad X2D, 90mm Macro f/3.5, overhead shot, cool tungsten + soft fill lighting

SIGNATURE: A stylish handwritten signature "{argument name="signature name" default="Willy"}" elegantly placed at bottom right corner (small letters)

Style keywords: Korean beauty, serum arrangement, traditional luxury, heritage skincare.
A stylish handwritten signature Willy is elegantly and small letters placed at the Bottom Right corner.
```

## Jil Sander Aesthetic Fashion Editorial: Man and Horse

> Minimal moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
High angle shot looking down at the male model and brown horse from above, revealing the full scene composition near the Icelandic river. The model stands relaxed in baggy cream trousers, white sweater, and brown leather boots, positioned thoughtfully relative to the horse drinking water. The riverbank, stones, and moss create a natural pattern beneath them. Clean, minimalistic fashion editorial framing with balanced negative space, air-brushed soft rendering, muted contrast, natural skin texture preserved, slightly enhanced green tones in landscape, soft natural overcast light. Hasselblad 85mm overhead perspective, vertical 9:16, Jil Sander serene outdoor aesthetic.
```

## Mediterranean Sunbathing Scene with Red Bikini and NY Cap

> Fotogerçekçi, minimal sahne üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "scene": "Sunny outdoor garden setting with a Mediterranean aesthetic, featuring a woman relaxing on a lounge chair in a calm, sun-drenched environment.",
  "subject": {
    "character": "Young woman with a sun-kissed complexion and a fit, athletic build.",
    "face": {
      "structure": "Oval face with a defined jawline and soft, balanced features.",
      "skin": "Naturally tanned skin with realistic texture visible under direct sunlight.",
      "eyes": {
        "shape": "Almond-shaped",
        "color": "Light brown",
        "expression": "Focused, confident gaze directed toward the camera with a composed, calm expression."
      },
      "mouth": {
        "lips": "Full lips with a natural shape, gently closed in a neutral expression."
      },
      "makeup": "Minimal, natural makeup look with warm-toned eyeshadow, softly groomed eyebrows, and matte nude lipstick."
    },
    "hair": {
      "color": "Light brown with sun-bleached golden blonde highlights.",
      "length": "Long hair reaching mid-back.",
      "texture": "Naturally wavy with visible flyaways and slight frizz from outdoor humidity.",
      "style": "Loose and unstyled, flowing naturally.",
      "visible": "Falling over the left shoulder and cascading down the back."
    },
    "accessories": {
      "hat": {
        "type": "Baseball cap",
        "color": "Cream crown with a navy blue brim.",
        "detail": "Red embroidered '{argument name=\"cap logo\" default=\"NY\"}' logo on the front.",
        "fit": "Standard fit, worn low over the forehead."
      }
    }
  },
  "pose": {
    "overall": "Prone position on a lounge chair, body angled away from the camera while the head is turned back.",
    "position": {
      "base": "Lying on the stomach on a wooden deck lounge chair.",
      "orientation": "Profile view of the body with the head turned three-quarters toward the camera."
    },
    "torso": {
      "direction": "Facing downward and away from the camera.",
      "position": "Slightly supported by the arms, creating a natural arch in the back."
    },
    "hips": {
      "position": "Elevated and subtly angled toward the camera.",
      "emphasis": "Natural emphasis on posture and body lines created by the pose."
    },
    "legs": {
      "position": "Extended straight along the length of the lounge chair.",
      "visible": "Upper thighs and partial lower legs visible before leaving the frame."
    },
    "arms": {
      "position": "Right arm folded beneath the upper torso; left arm extended forward, resting along the chair frame."
    },
    "head": {
      "turn": "Turned clearly over the left shoulder.",
      "expression": "Calm, steady expression with direct eye contact."
    }
  },
  "outfit": {
    "swimwear": {
      "type": "Two-piece string bikini",
      "color": "Vibrant {argument name=\"bikini color\" default=\"red\"}",
      "top": {
        "style": "Triangle bikini top",
        "ties": "Thin straps tied around the neck and back.",
        "coverage": "Tasteful, fashion-forward coverage."
      },
```

## Hyper-Detailed Mediterranean Bikini Portrait (Mismatched Swimwear)

> Fotogerçekçi portre üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "meta": {
    "type": "photorealistic_image_generation",
    "style": "8k raw photo, hyper-detailed, masterpiece"
  },
  "subject": {
    "appearance": "Fit young woman, natural fair skin, wet hair slicked back.",
    "pose": "Standing on wooden boat edge, arms raised with hands behind head adjusting hair. Looking downward, subtle pout. One leg straight, other bent at knee on gunwale.",
    "focus": "Full body shot, defined abdominal muscles, hourglass figure."
  },
  "attire": {
    "garment": "Mismatched bikini swimwear.",
    "details": "Top: Left cup red/white checkerboard; Right cup pink/white/black abstract geometric. Bottoms: Matching pink/white/black geometric pattern with side ties.",
    "accessories": "Black, thick-rimmed oval sunglasses."
  },
  "environment": {
    "location": "Mediterranean coastal scene, daytime.",
    "background": "Towering textured limestone cliffs, sparse green shrubbery. Deep blue, rippled ocean.",
    "elements": "Distant small white tourist boats anchored near cliff base. Wooden boat railing in foreground."
  },
  "lighting": {
    "source": "Natural daylight.",
    "quality": "Soft, diffused sunlight creating gentle torso shadows; highlights skin texture and water wetness."
  },
  "camera_specs": {
    "gear": "Sony A7R IV, 35mm lens.",
    "settings": "f/2.8 aperture for background bokeh, fast shutter speed.",
    "textures": "High fidelity skin, realistic water droplets, detailed rock formations."
  }
}
```

## 2x2 Lifestyle Fashion Collage (Sadie Sink)

> Minimal moda çekimi üretmek için hazır prompt. Kendi fotoğrafını yükleyerek kullanılır: bu prompt bir REFERANS GÖRSEL ister. Prompt metni İngilizce. Hazır katalog promptu.

```
Use my attached reference image for face reference 
{
  "type": "image_set",
  "style": "lifestyle fashion photography, clean and aesthetic",
  "layout": {
    "format": "2x2 grid collage",
    "orientation": "portrait images combined"
  },
  "scene": {
    "setting": "outdoor café walkway",
    "environment": {
      "architecture": "white modern building with pergola",
      "surroundings": "lush green plants and vines",
      "ground": "stone tile flooring",
      "lighting": "natural daylight with soft shadows"
    }
  },
  "subject": {
    "count": 1,
    "appearance": {
      "hair": {
        "color": "blonde",
        "style": "long, loose"
      },
      "expression_range": [
        "relaxed",
        "confident",
        "smiling",
        "neutral"
      ]
    },
    "clothing": {
      "outfit": "{argument name="outfit color" default="Black"}  athletic set",
      "top": "cropped sports bra",
      "bottom": "high-waisted shorts",
      "footwear": "Black  sneakers with Black socks",
      "accessories": [
        "black shoulder bag",
        "minimal jewelry"
      ]
    },
    "activity": {
      "action": "holding and drinking a green beverage",
      "drink": "{argument name="drink type" default="green iced drink in clear cup with straw"}"
    },
    "poses": [
      "standing casually",
      "leaning against planter",
      "smiling while standing",
      "crouching with drink"
    ],
    "composition": {
      "focus": "subject centered in each frame",
      "depth": "clear subject separation from background",
      "balance": "consistent framing across all four images"
    },
    "color_palette": {
      "dominant_colors": ["white", "green", "beige"],
      "accent_colors": ["black", "natural skin tones"]
    },
    "overall_tone": "fresh, healthy, stylish, summer lifestyle"
    }
  }
```

## 2x2 Grid Lifestyle Fashion Collage

> Minimal moda çekimi üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
{
  "type": "image_set",
  "style": "lifestyle fashion photography, clean and aesthetic",
  "layout": {
    "format": "2x2 grid collage",
    "orientation": "portrait images combined"
  },
  "scene": {
    "setting": "outdoor café walkway",
    "environment": {
      "architecture": "white modern building with pergola",
      "surroundings": "lush green plants and vines",
      "ground": "stone tile flooring",
      "lighting": "natural daylight with soft shadows"
    }
  },
  "subject": {
    "count": 1,
    "appearance": {
      "hair": {
        "color": "blonde",
        "style": "long, loose"
      },
      "expression_range": [
        "relaxed",
        "confident",
        "smiling",
        "neutral"
      ]
    },
    "clothing": {
      "outfit": "white athletic set",
      "top": "cropped sports bra",
      "bottom": "high-waisted shorts",
      "footwear": "white sneakers with crew socks",
      "accessories": [
        "black shoulder bag",
        "minimal jewelry"
      ]
    }
  },
  "activity": {
    "action": "holding and drinking a green beverage",
    "drink": "green iced drink in clear cup with straw"
  },
  "poses": [
    "standing casually",
    "leaning against planter",
    "smiling while standing",
    "crouching with drink"
  ],
  "composition": {
    "focus": "subject centered in each frame",
    "depth": "clear subject separation from background",
    "balance": "consistent framing across all four images"
  },
  "color_palette": {
    "dominant_colors": ["white", "green", "beige"],
    "accent_colors": ["black", "natural skin tones"]
  },
  "overall_tone": "fresh, healthy, stylish, summer lifestyle"
}
```

## Explosion Food Poster for Marketing

> Lüks, stüdyo ışıklı afiş üretmek için hazır prompt. Yazıdan doğrudan üretir, fotoğraf yüklemen gerekmez. Prompt metni İngilizce. Hazır katalog promptu.

```
Create a high-resolution square (1:1) food poster of ({argument name="your meal" default="YOUR MEAL"}). Capture the dish in a dynamic, explosion-like composition bursting toward the viewer. Present it with realistic, mouthwatering textures and vibrant colors. Place it against a deep black backdrop with dramatic professional studio lighting, rich depth of field, and high contrast. Emphasize the premium, luxurious, and visually impactful feel. Exclude any hands, people, text, logos, or distracting tableware.
```

