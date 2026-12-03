# How to update news and events

You need the login for the hosting **File Manager**. No other software. Allow 10 minutes.

## Add a news story

**1. Prepare the photo (optional).**
- Use a JPG. On an iPhone, choose Settings > Camera > Formats > Most Compatible.
- Check that the parents have agreed, and that no child's name can be read on a uniform.
- Give it a simple name with no spaces and no child's name, such as `sports-day-2027.jpg`.

**2. Upload the photo.** Open `hillprep`, then `photos`, and press **Upload**. The website makes the small sizes and removes location details by itself.

**3. Open the news file.** Go to `hillprep/data`. First right-click `news.json` and **Copy** it to `news-backup.json`. Then right-click `news.json` and choose **Edit**.

**4. Paste your story at the top,** straight after the first `[`:

```json
  {
    "title": "Sports Day 2027",
    "date": "2027-03-12",
    "category": "Sports",
    "image": "sports-day-2027.jpg",
    "imageAlt": "Pupils run a relay race on the school field",
    "caption": "The relay race.",
    "summary": "One or two sentences that make people want to read more.",
    "body": [
      "First paragraph.",
      "Second paragraph, with **bold words**.",
      "## A small heading",
      "Last paragraph."
    ]
  },
```

**5. Check these before you save.**
- The date is year-month-day: `2027-03-12`.
- The category is exactly one of: `School life`, `Sports`, `Inclusion`, `Events`, `Notices`.
- `imageAlt` says what is happening in the photo. Never name a child.
- No photo? Write `"image": ""`.
- Every line ends with a comma, except the last line inside `{ }` and inside `[ ]`.
- Inside your text, use 'single' quotation marks.

**6. Press Save.** The story appears within 10 minutes.

## Add an event or term dates

Edit `hillprep/data/events.json` in the same way:

```json
  { "title": "Term One 2027", "date": "2027-02-01", "endDate": "2027-04-30", "time": "", "place": "Hill Preparatory School", "type": "Term dates" },
```

(The dates above are only an example.)

- `type` can be `Term dates`, `Open day`, `Sports day` or `Event`. `Term dates` also show on the Admissions page.
- Past events disappear by themselves.

## Nothing changed?

Open `hillprep/storage/build-log.txt`. It tells you what is wrong, for example *"Check for a missing comma"*. The website stays as it was until you fix it.
Stuck? Delete `news.json`, rename `news-backup.json` to `news.json`, and start again.

## Change or remove a story

Edit the words and save. To remove a story, delete everything from its `{` to its `},`.

## Change a phone number, the address or opening hours

Edit `hillprep/data/site.json`. Every page updates.

## Add a photo to the gallery

Upload it to `photos`, then add a line to `hillprep/data/photos.json`:

```json
  "sports-day-2027": {"alt": "Pupils run a relay race on the school field", "gallery": ["Sports"]},
```

Gallery groups: `Classroom`, `Special Needs Centre`, `Sports`, `Swimming`, `Music & Drama`, `Events`, `Campus`.
To take a photo down, change its groups to `"gallery": []`, and check whether a news story uses it.
