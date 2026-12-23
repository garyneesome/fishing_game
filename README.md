# First Cast · Brackley Angling Club

First Cast is a junior angling game set at an illustrated St James’ Lake. Its six-mission Adventure teaches players to read the water, choose tackle and bait, cast into the wind, land fish gently, and identify six species. It also includes Practice, a Junior Cup against computer rivals, and a fish passport.

## Install on WordPress

1. Download [bac-lake-game-14.40.0.zip](release/bac-lake-game-14.40.0.zip?raw=true). Use this file, not GitHub’s **Download ZIP** for the entire repository.
2. In WordPress, open **Plugins → Add New Plugin → Upload Plugin**. Upload the file and activate **BAC Junior Angling – First Cast**. If updating an existing install, choose to replace it.
3. Add `[bac_first_cast]` to a Shortcode block on your game page, or leave it in place if the game is already embedded. In Elementor, use the Shortcode widget.

The game does not require a separate account or an API key. Saved Adventures and passport records stay in the current browser. The in-game weather is simulated, not a live forecast. Lake animations follow your device by default; open **Lake animations** on the start screen or under **Game settings** to change them just for First Cast.

The first time someone starts playing, they can choose **Go fullscreen** or **Stay on this page**. The choice dismisses the prompt for that browser; fullscreen remains available from the game menu or the Full screen button. On desktop fullscreen and landscape phones, the lake spans the screen behind a small floating action card rather than ending at a bottom strip or right-hand pane. Use the **Choose a fishing spot** tray to pick a numbered spot on the lake map, then tackle and bait. During full-screen or mobile play, open **Menu** to show game modes, progress, sound, the catch book, settings and the full-screen controls. When browser fullscreen is unavailable, First Cast expands within the page instead.

After the bait lands, desktop fullscreen and sideways phones switch to an underwater view. The surface returns when you lift the rod or end the cast. To stay above water, turn off **Underwater view** in **Game settings**.

When ducks or swans cross the cast, tap the gold rings to use a clear patch, or watch the family pass. The wildlife encounter teaches players to keep line and bait away from birds.

A no-bite result can suggest one change and open that setup control directly. Your other choices stay put on the retry.

## Aim across the water

Drag on the lake or use the four arrow keys. Up casts further and down casts closer. Allow for wind, then lock your aim and time the release. Guided shows gold rings, Explorer shows species-specific feeding signs and Expert removes the projected line. A bullseye earns 5, 10 or 15 extra points respectively on a landed catch.

## Lake Legends

From **Other ways to play → Lake Legends**, choose a fictional fish trail in Practice. Read its clue, cast to the right spot, and return the fish safely to earn its stamp in the passport. There are five trails, including Percy the Pirate and Golden Gilbert. Sir Nibbles steals the maggot if you lift during a nibble. Bertha needs a clean retrieve. Standard Practice secrets, Adventure and Junior Cup keep their own progression.

## Junior Fishing Academy

Open **Other ways to play → Junior Fishing Academy** to see your next skill. Ten ranks use evidence from actual casts, Beat the Bite, Lake Detectives, safe fish releases and Adventure. Existing fish cards, clean retrieves and Adventure completion count towards the relevant ranks. Earn all ten to print an optional in-game nickname certificate. Academy records stay with the local passport.

## Explore the Lake

Visit Lily Pad Bay, Open Water and Willow Bank under **Other ways to play → Explore the lake**. Each stop has two fish signs to identify and save in your field notes. Start a Practice cast for an observed fish at that spot; you still choose tackle and bait. The tour has no timer or score and does not change Adventure progress. Switch to **Wildlife watch** to discover six illustrated animals and save separate wildlife sightings. Frogs and herons also appear around the playable lake. These are game illustrations, not a record of real sightings.

## Changing conditions

In ordinary **Practice**, open **Lake conditions** in the setup controls. Standard preserves your usual season; the three optional scenarios change wind drift, feeding depth and the pace of the bite. Guided tackle adapts. With manual tackle, check the selected depth before casting. Presets are simulated, last for the trip, and do not change Adventure, Junior Cup, Lake Legends or your saved Christmas preference.

## Personal Tackle Box

In ordinary **Practice**, open **Personal Tackle Box** below the setup controls. Name and save up to three combinations, including bait, hook, float and depth. Loading a setup leaves the target, location and lake conditions alone. Rod’s three recipes unlock after safe releases and explain where the equipment helps. The cosmetic shop is separate.

## Daily challenge

From **Other ways to play → Daily challenge**, try a rotating task for the local calendar date. A completed goal awards one passport stamp after the fish is safely returned. There is no streak, deadline for a challenge already started, or timer by default. Daily stamps are local to your browser and do not alter Adventure progress.

## Angler wardrobe

Use **Customise angler** on the start screen or in **Game settings** between casts. Choose from five anglers, free hairstyles, jacket colours and accessories with a live preview. Saving does not restart a trip or spend coins. Choose the shop jacket option to show a previously equipped jacket again.

## Family Challenge and certificates

Choose **Other ways to play → Family Challenge**. Two players share one device and alternate three casts each. Both get the same three fish, locations and conditions, with no timer. Score for safely returning fish, with small aiming, release and retrieve bonuses. Nicknames and scores are session-only and don’t alter solo progress. Print a joint keepsake after the match.

The passport’s **Achievement certificates** section also lets you choose a personalised Adventure, Academy or Lake Legends award. Names are used for printing only.

## Run the source locally

Serve the repository folder with `python3 -m http.server 8000` and open `http://localhost:8000/bac-lake-game/game.html`. The PHP wrapper is only needed for the WordPress shortcode.

- `bac-lake-game/`: WordPress wrapper, game source, and lake artwork.
- `release/`: installable WordPress ZIP.

Version 14.10.0 passed a complete six-mission run at phone width in Chromium, including resuming after closing the page, collecting all six trophies, and reopening the certificate. This was not a live WordPress or physical-phone test.

## Feeding the swim

Before aiming, open Feed the swim to experiment with loose feed or groundbait. A small helping suited to the target earns five points if landed. A big helping slows the bite. This is a game model. Always check local bait rules.

## Watch the fish

Six different approaches show how fish might investigate bait. Wait for the bite signal before lifting. Switch fish chat off to see observation tips instead of jokes during a nibble.

## Secret catches

Open the passport for three new Practice clues. Collect stamps by releasing special fish. Game weights are simulated. Junior Cup and Adventure are unchanged.

## Tackle shop

Cosmetic items cost only in-game coins. Each released fish earns 5, a clean retrieve earns another 2 and correct quiz answers earn 3. Existing passport totals count. All anglers share one local collection.

## Beat the Bite

Choose Other ways to play → Beat the Bite for five shuffled float-reading scenarios with feedback. No timer or changes to saved progress.

Guided describes each movement. Solo offers optional descriptions and shows them automatically with reduced motion. Retry missed movements separately or take a fresh five-round Solo challenge.

## Lake Detectives

Under Other ways to play, solve three clues for a fish. Try this cast carries the chosen spot, tackle and bait into Practice. Next fish rotates through all six species.

Show feeding depth, bait rejection and loose feed reactions underwater. Prefer complete tackle matches outside Adventure.

Score the actual landing, animate rod flex and wind drift, and add direct power selection and fine adjustments in relaxed casting.

## Landing a fish

Slide the gold joystick towards the dashed hoop, tap the highlighted arrow or use the left and right arrow keys. The net settles into place when close. Let the fish glide in head first, then press **Lift net gently**. There is no lift deadline.
