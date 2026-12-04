# Fonts

Self-hosted WOFF2 files, loaded through `theme.json` (`fontFace`). The site makes no requests to Google Fonts.

| File | Source | What it holds |
| --- | --- | --- |
| `saira-extra-condensed-900.woff2` | google/fonts `ofl/sairaextracondensed/SairaExtraCondensed-Black.ttf` | Static, weight 900 |
| `inter-variable.woff2` | google/fonts `ofl/inter/Inter[opsz,wght].ttf` (Inter 4.001) | Variable, `wght` 400 to 500, `opsz` fixed at 14 |
| `inter-italic.woff2` | google/fonts `ofl/inter/Inter-Italic[opsz,wght].ttf` (Inter 4.001) | Static italic, weight 400, `opsz` 14 |

All three are subset to the Latin range below, which covers the macron vowels in Māori names and the accented letters in Spanish names.

## Rebuild

Needs `fonttools` with WOFF2 support (`pip install 'fonttools[woff]'`).

```sh
UNICODES="U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+2074,U+20AC,U+2122,U+2190-2193,U+2212,U+2215,U+FEFF,U+FFFD,U+0100-0101,U+0112-0113,U+012A-012B,U+014C-014D,U+016A-016B"

fonttools varLib.instancer "Inter[opsz,wght].ttf" opsz=14 wght=400:500 -o inter-roman.ttf
fonttools varLib.instancer "Inter-Italic[opsz,wght].ttf" opsz=14 wght=400 -o inter-italic.ttf

fonttools subset SairaExtraCondensed-Black.ttf --unicodes="$UNICODES" --flavor=woff2 --output-file=saira-extra-condensed-900.woff2
fonttools subset inter-roman.ttf --unicodes="$UNICODES" --flavor=woff2 --output-file=inter-variable.woff2
fonttools subset inter-italic.ttf --unicodes="$UNICODES" --flavor=woff2 --output-file=inter-italic.woff2
```

The range is the Google Fonts "latin" subset plus the five macron vowel pairs (Ā ā Ē ē Ī ī Ō ō Ū ū) and the arrows U+2190–2193.

## Licence

Both families are under the SIL Open Font License 1.1. See `OFL-saira-extra-condensed.txt` and `OFL-inter.txt`.
