# docs/generate_pdf.py
# Converts report.md into a professional academic PDF document using markdown-it-py and pymupdf

import os
import pymupdf
from markdown_it import MarkdownIt

def build_pdf():
    md_path = os.path.join(os.path.dirname(__file__), 'report.md')
    pdf_path = os.path.join(os.path.dirname(__file__), 'report.pdf')
    html_doc_path = os.path.join(os.path.dirname(__file__), 'report.html')

    with open(md_path, 'r', encoding='utf-8') as f:
        md_text = f.read()

    # Convert markdown to HTML
    md = MarkdownIt('commonmark').enable('table')
    body_html = md.render(md_text)

    # Wrap in clean, print-friendly academic styling
    styled_html = f"""<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Academic Project Report - Agricultural Marketplace</title>
    <style>
        @page {{
            size: A4;
            margin: 20mm;
        }}
        body {{
            font-family: Helvetica, Arial, sans-serif;
            color: #2b2d42;
            line-height: 1.5;
            font-size: 10.5pt;
        }}
        h1 {{
            color: #1b4332;
            font-size: 22pt;
            border-bottom: 2pt solid #2d6a4f;
            padding-bottom: 6px;
            margin-top: 15px;
            margin-bottom: 8px;
        }}
        h2 {{
            color: #2d6a4f;
            font-size: 15pt;
            border-bottom: 1pt solid #74c69d;
            padding-bottom: 4px;
            margin-top: 20px;
            margin-bottom: 8px;
        }}
        h3 {{
            color: #1b263b;
            font-size: 12pt;
            margin-top: 14px;
            margin-bottom: 6px;
        }}
        h4, h5, h6 {{
            color: #333333;
            font-size: 11pt;
            margin-top: 10px;
            margin-bottom: 4px;
        }}
        p {{
            margin-bottom: 8px;
            text-align: justify;
        }}
        ul, ol {{
            margin-top: 4px;
            margin-bottom: 8px;
            padding-left: 20px;
        }}
        li {{
            margin-bottom: 3px;
        }}
        table {{
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            margin-bottom: 14px;
            font-size: 9pt;
        }}
        th, td {{
            border: 1px solid #c2c9d1;
            padding: 5px 8px;
            text-align: left;
        }}
        th {{
            background-color: #e9f5ed;
            color: #1b4332;
            font-weight: bold;
        }}
        tr:nth-child(even) {{
            background-color: #f8faf9;
        }}
        code {{
            background-color: #f1f3f5;
            color: #d63384;
            padding: 1px 4px;
            border-radius: 3px;
            font-family: Courier, monospace;
            font-size: 9pt;
        }}
        pre {{
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-left: 4px solid #2d6a4f;
            padding: 8px;
            font-family: Courier, monospace;
            font-size: 8.5pt;
            overflow-x: hidden;
            margin-bottom: 10px;
        }}
        blockquote {{
            border-left: 4px solid #74c69d;
            padding-left: 10px;
            color: #495057;
            margin-left: 0;
            font-style: italic;
        }}
        hr {{
            border: none;
            border-top: 1px solid #ced4da;
            margin: 15px 0;
        }}
    </style>
</head>
<body>
    {body_html}
</body>
</html>
"""

    with open(html_doc_path, 'w', encoding='utf-8') as f:
        f.write(styled_html)

    # Generate PDF using PyMuPDF Story
    story = pymupdf.Story(html=styled_html)
    writer = pymupdf.DocumentWriter(pdf_path)
    
    page_rect = pymupdf.paper_rect('a4')
    margin = 48  # 48 pt margin (~17mm)
    content_rect = pymupdf.Rect(margin, margin, page_rect.width - margin, page_rect.height - margin)

    page_count = 0
    more = 1
    while more:
        device = writer.begin_page(page_rect)
        more, _ = story.place(content_rect)
        story.draw(device)
        writer.end_page()
        page_count += 1

    writer.close()
    print(f"Report PDF successfully generated: {pdf_path} ({page_count} pages)")
    print(f"Report HTML preserved: {html_doc_path}")

if __name__ == '__main__':
    build_pdf()
