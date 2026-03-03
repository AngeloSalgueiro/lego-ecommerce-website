#!/bin/bash
pandoc -f markdown-implicit_figures -t latex -o Dev_Efficace_Rendu_eq_3_05_gally-chianti_methion-andy_moriceau-moinard-pacome_racape-matys_salgueiro-fremont-angelo.pdf Rendu.md \
  -V geometry:a4paper \
  -V geometry:margin=1.5cm \
  -V lang=fr \
  --pdf-engine=xelatex
