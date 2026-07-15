import React from "react"
import { useStaticQuery, graphql } from "gatsby"
import Img from "gatsby-image"

/*
 * This component is built using `gatsby-image` to automatically serve optimized
 * images with lazy loading and reduced file sizes. The image is loaded using a
 * `useStaticQuery`, which allows us to load the image from directly within this
 * component, rather than having to pass the image data down from pages.
 *
 * For more information, see the docs:
 * - `gatsby-image`: https://gatsby.dev/gatsby-image
 * - `useStaticQuery`: https://www.gatsbyjs.org/docs/use-static-query/
 */

const Image = ({imageName, className, alt = 'image', ...props}) => {
    const data = useStaticQuery(graphql`
    query HomePageQuery {
        allFile(filter: {relativePath: {}, relativeDirectory: {eq: "home-page"}}) {
          edges {
            node {
              base
              childImageSharp {
                fluid {
                  aspectRatio
                  base64
                  src
                  srcSet
                  ...GatsbyImageSharpFluid_withWebp
                }
              }
            }
          }
        }
      }
  `)

    /*let data;
    fetch('/your-graphql-endpoint', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            query: `
      query {
        allFile(
          filter: { relativePath: {}, relativeDirectory: { eq: "project_images_map" } }
        ) {
          edges {
            node {
              base
              childImageSharp {
                fluid {
                  aspectRatio
                  base64
                  src
                  srcSet
                }
              }
            }
          }
        }
      }
    `
        })
    })
        .then(response => response.json())
        .then(data => {
            // Process the retrieved data here
            console.log(data);
        })
        .catch(error => {
            // Handle any errors that occur during the request
            console.error(error);
        });*/

    /*let data; // Declare the data variable outside the function

    fetch('/your-graphql-endpoint', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            query: `
      query {
        allFile(
          filter: { relativePath: {}, relativeDirectory: { eq: "project_images_map" } }
        ) {
          edges {
            node {
              base
              childImageSharp {
                fluid {
                  aspectRatio
                  base64
                  src
                  srcSet
                }
              }
            }
          }
        }
      }
    `
        })
    })
        .then(response => response.json())
        .then(responseData => {
            // Assign the fetched data to the outer data variable
            data = responseData.data;
        })
        .catch(error => {
            // Handle any errors that occur during the request
            console.error(error);
        });

// You can access the value of data outside the fetch function
    console.log(data);*/

    /*const data = {
        "data": {
            "allFile": {
                "edges": [
                    {
                        "node": {
                            "base": "map_placeholder1.png",
                            "childImageSharp": {
                                "fluid": {
                                    "aspectRatio": 1.5,
                                    "base64": "data:image/jpeg;base64,/9j/4AAQSkZJRgAB...",
                                    "src": "/static/images/image1.jpg",
                                    "srcSet": "/static/images/image1.jpg 1x, /static/images/image1@2x.jpg 2x"
                                }
                            }
                        }
                    },
                    {
                        "node": {
                            "base": "image2.jpg",
                            "childImageSharp": {
                                "fluid": {
                                    "aspectRatio": 1.8,
                                    "base64": "data:image/jpeg;base64,/9j/4AAQSkZJRgAB...",
                                    "src": "/static/images/image2.jpg",
                                    "srcSet": "/static/images/image2.jpg 1x, /static/images/image2@2x.jpg 2x"
                                }
                            }
                        }
                    }
                ]
            }
        }
    };*/

    return (
        <>
            {data.data.allFile.edges.map(({node}, idx) => (
                node.base === imageName &&
                <Img key={idx} fluid={node.childImageSharp.fluid} className={className} alt={alt} style={props.style}/>
            ) )}
        </>
    )
}

export default Image
