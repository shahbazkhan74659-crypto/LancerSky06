// Invented works for the Library screen until it has a backend. The artworks are drawn for this
// project; no real client, brand or person is shown.
import colourGrading from '@/assets/library/colour-grading.svg'
import copperKettle from '@/assets/library/copper-kettle.svg'
import deskSetup from '@/assets/library/desk-setup.svg'
import harborline from '@/assets/library/harborline.svg'
import kestrel from '@/assets/library/kestrel.svg'
import lantern from '@/assets/library/lantern.svg'
import mangoLeaf from '@/assets/library/mango-leaf.svg'
import monolith from '@/assets/library/monolith.svg'
import nightMarket from '@/assets/library/night-market.svg'
import orchard from '@/assets/library/orchard.svg'
import riverView from '@/assets/library/river-view.svg'
import solstice from '@/assets/library/solstice.svg'
import tenIdeas from '@/assets/library/ten-ideas.svg'
import tidepool from '@/assets/library/tidepool.svg'

export const WORK_SAMPLES = [
  { id: 1, type: 'thumbnail', title: 'Solstice Roast House key visual', tagline: 'Packaging that smells of fresh coffee', scope: 'client', date: '2026-11-28', image: solstice },
  { id: 2, type: 'thumbnail', title: 'Ten Ideas in Ten Minutes', tagline: 'One idea a minute, no filler', scope: 'client', date: '2026-11-20', image: tenIdeas },
  { id: 3, type: 'video', title: 'River View Homestay reel', tagline: 'A calm riverside stay in 40 seconds', scope: 'client', date: '2026-11-12', image: riverView, duration: '0:42' },
  { id: 4, type: 'logo', title: 'Mango Leaf Cafe logo', tagline: 'A leaf for a kitchen that cooks fresh', scope: 'client', date: '2026-10-30', image: mangoLeaf },
  { id: 5, type: 'thumbnail', title: 'Monolith print study 04', tagline: 'Blocks, weight and one quiet circle', scope: 'personal', date: '2026-10-18', image: monolith },
  { id: 6, type: 'logo', title: 'Kestrel Freight mark', tagline: 'Two wings in forward motion', scope: 'client', date: '2026-09-25', image: kestrel },
  { id: 7, type: 'thumbnail', title: 'Colour grading breakdown', tagline: 'Four grades of the same frame', scope: 'personal', date: '2026-09-10', image: colourGrading },
  { id: 8, type: 'video', title: 'Copper Kettle launch cut', tagline: 'The first pour, in just over a minute', scope: 'client', date: '2026-08-22', image: copperKettle, duration: '1:18' },
  { id: 9, type: 'thumbnail', title: 'Harborline Ferry wayfinding poster', tagline: 'Find your boat at a glance', scope: 'client', date: '2026-08-02', image: harborline },
  { id: 10, type: 'logo', title: 'Tidepool Press monogram', tagline: 'A press mark with a little tide in it', scope: 'personal', date: '2026-07-14', image: tidepool },
  { id: 11, type: 'thumbnail', title: 'Orchard walk thumbnail', tagline: 'Walk the rows before the harvest', scope: 'client', date: '2026-06-19', image: orchard },
  { id: 12, type: 'video', title: 'Night market highlights', tagline: 'Stalls, lamps and a long evening', scope: 'personal', date: '2026-05-30', image: nightMarket, duration: '0:58' },
  { id: 13, type: 'logo', title: 'Lantern House emblem', tagline: 'A light left on for late guests', scope: 'client', date: '2026-04-11', image: lantern },
  { id: 14, type: 'thumbnail', title: 'My desk setup thumbnail', tagline: 'Small desk, everything within reach', scope: 'personal', date: '2025-12-05', image: deskSetup },
]

/** The works marked as featured at the start; the first is shown large. */
export const FEATURED_SAMPLE_IDS = [1, 2, 3]

/** Invented likes and comments for the detail page, by work id. No real people. */
export const SAMPLE_REACTIONS = {
  1: { likes: 31, comments: [{ name: 'Nikhil Shah', daysAgo: 3, text: 'The yellow on the pack fronts would stand out well on a shelf.' }] },
  2: { likes: 18, comments: [] },
  3: {
    likes: 24,
    comments: [
      {
        name: 'Anita Rao',
        daysAgo: 2,
        text: 'The opening seconds set the mood right away. The river sound under the title works really well.',
        replies: [{ mine: true, daysAgo: 1, text: 'Thanks Anita. We recorded two extra morning takes to get that clean water sound.' }],
      },
      { name: 'Dev Mehta', daysAgo: 4, text: 'The colour grade is restrained and warm without pushing the highlights. Clean end card too.' },
      { name: 'Meera Nair', daysAgo: 7, text: 'I like how the type stays quiet over the veranda shot. It suits the homestay.' },
      { name: 'Farhan Ali', daysAgo: 9, text: 'Could the last frame hold a little longer? The address goes by quickly.' },
    ],
  },
  4: { likes: 27, comments: [{ name: 'Priya Iyer', daysAgo: 5, text: 'The leaf still reads at a very small size.' }] },
}
